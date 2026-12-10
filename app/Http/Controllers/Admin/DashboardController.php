<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PlatformMail;
use App\Models\Application;
use App\Models\Campaign;
use App\Models\Delivery;
use App\Models\Milestone;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_creators' => User::where('role', 'creator')->count(),
            'total_campaigns' => Campaign::count(),
            'total_revenue' => Payment::sum('fee'),
        ];

        $recentUsers = User::latest()->take(10)->get();
        $trends = $this->trends();

        return view('pages.admin.dashboard', compact('stats', 'recentUsers', 'trends'));
    }

    /**
     * Six-month counts for the dashboard sparklines, grouped in PHP so the same
     * code works on SQLite and MySQL.
     */
    private function trends(): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $from = $months->first();

        $byMonth = fn ($counts) => $months
            ->map(fn ($m) => (int) ($counts[$m->format('Y-m')] ?? 0))
            ->all();

        $signups = User::where('created_at', '>=', $from)
            ->get(['created_at'])
            ->groupBy(fn ($u) => $u->created_at->format('Y-m'))
            ->map->count();

        $posted = Campaign::where('created_at', '>=', $from)
            ->get(['created_at'])
            ->groupBy(fn ($c) => $c->created_at->format('Y-m'))
            ->map->count();

        $fees = Payment::whereNotNull('created_at')
            ->where('created_at', '>=', $from)
            ->get(['fee', 'created_at'])
            ->groupBy(fn ($p) => $p->created_at->format('Y-m'))
            ->map(fn ($rows) => round((float) $rows->sum('fee'), 2));

        return [
            'labels' => $months->map(fn ($m) => $m->format('M'))->all(),
            'users' => $byMonth($signups),
            'campaigns' => $byMonth($posted),
            'fees' => $byMonth($fees),
        ];
    }

    public function manageUsers(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
            'role' => 'nullable|in:creator,brand,admin',
            'status' => 'nullable|in:active,suspended',
        ]);

        $term = '%'.trim((string) $request->query('q')).'%';

        $users = User::query()
            ->when(filled($request->query('q')), function ($query) use ($term) {
                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('company_name', 'like', $term);
                });
            })
            ->when(filled($request->query('role')), fn ($query) => $query->where('role', $request->query('role')))
            ->when(filled($request->query('status')), fn ($query) => $query->where('is_active', $request->query('status') === 'active'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.manage-users', compact('users'));
    }

    public function toggleUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'You cannot suspend your own account.']);
        }

        if ($user->isSuperAdmin() && ! Auth::user()->isSuperAdmin()) {
            return back()->withErrors(['user' => 'Only a super admin can change another super admin.']);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', "User {$user->name} has been ".($user->is_active ? 'activated' : 'suspended').'.');
    }

    public function reports()
    {
        $releasedPayments = Payment::where('status', 'released')
            ->get(['fee', 'net', 'amount', 'creator_id', 'brand_id', 'created_at']);

        $fees = round((float) $releasedPayments->sum('fee'), 2);
        $released = round((float) $releasedPayments->sum('net'), 2);

        // Money already moved out of the creator wallet, in any state.
        $reserved = round((float) PayoutRequest::whereIn('status', ['pending', 'approved', 'paid'])->sum('amount'), 2);

        $stats = [
            'users' => User::count(),
            'creators' => User::where('role', 'creator')->count(),
            'brands' => User::where('role', 'brand')->count(),
            'admins' => User::where('role', 'admin')->count(),
            'campaigns' => Campaign::count(),
            'campaigns_funded' => Campaign::whereNotNull('funded_at')->count(),
            'campaigns_open' => Campaign::where('status', 'open')->count(),
            'campaigns_progress' => Campaign::where('status', 'in-progress')->count(),
            'campaigns_completed' => Campaign::where('status', 'completed')->count(),
            'campaigns_overdue' => Campaign::whereDate('deadline', '<', now()->toDateString())
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count(),
            'fees' => $fees,
            'released' => $released,
            'escrow' => round((float) Payment::where('status', 'escrow')->sum('amount'), 2),
            'awaiting_release' => round((float) Payment::where('status', 'escrow')->whereNotNull('release_requested_at')->sum('amount'), 2),
            'awaiting_release_count' => Payment::where('status', 'escrow')->whereNotNull('release_requested_at')->count(),
            'withdrawals_pending' => round((float) PayoutRequest::whereIn('status', ['pending', 'approved'])->sum('amount'), 2),
            'withdrawals_pending_count' => PayoutRequest::whereIn('status', ['pending', 'approved'])->count(),
            'withdrawals_paid' => round((float) PayoutRequest::where('status', 'paid')->sum('amount'), 2),
            'withdrawals_paid_count' => PayoutRequest::where('status', 'paid')->count(),
            'wallet_unclaimed' => max(0, round($released - $reserved, 2)),
        ];

        [$perUser, $perUserTotals] = $this->perUserBreakdown();

        return view('pages.admin.reports', compact('stats', 'perUser', 'perUserTotals'));
    }

    public function settings()
    {
        return view('pages.admin.settings', [
            'showPlatformFee' => Setting::platformFeeVisible(),
            'emailVerificationEnabled' => Setting::emailVerificationEnabled(),
            'emailVerificationLinkMinutes' => Setting::emailVerificationLinkMinutes(),
            'emailVerificationResendPerHour' => Setting::emailVerificationResendPerHour(),
            'mailMailer' => Setting::mailerName(),
            'mailHost' => Setting::mailHost(),
            'mailPort' => Setting::mailPort(),
            'mailEncryption' => Setting::mailEncryption(),
            'mailUsername' => Setting::mailUsername(),
            'mailPasswordSet' => Setting::mailPasswordSet(),
            'mailFromAddress' => Setting::mailFromAddress(),
            'mailFromName' => Setting::mailFromName(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        if ($request->input('section') === 'email_verification') {
            $validated = $request->validate([
                'email_verification_link_minutes' => 'required|integer|min:5|max:1440',
                'email_verification_resend_per_hour' => 'required|integer|min:1|max:60',
            ]);

            Setting::set('email_verification_enabled', $request->boolean('email_verification_enabled') ? '1' : '0');
            Setting::set('email_verification_link_minutes', (string) $validated['email_verification_link_minutes']);
            Setting::set('email_verification_resend_per_hour', (string) $validated['email_verification_resend_per_hour']);

            return back()->with('success', 'Email verification settings saved.');
        }

        if ($request->input('section') === 'mail') {
            $mailer = (string) $request->input('mail_mailer', 'smtp');

            $rules = [
                'mail_mailer' => 'required|in:smtp,log',
                'mail_from_address' => 'required|email|max:180',
                'mail_from_name' => 'required|string|max:100',
            ];

            if ($mailer === 'smtp') {
                $rules += [
                    'mail_host' => 'required|string|max:180',
                    'mail_port' => 'required|integer|between:1,65535',
                    'mail_encryption' => 'required|in:none,tls,ssl',
                    'mail_username' => 'nullable|string|max:180',
                    'mail_password' => 'nullable|string|max:1000',
                ];
            }

            $validated = $request->validate($rules);

            Setting::set('mail_mailer', $mailer);
            Setting::set('mail_from_address', $validated['mail_from_address']);
            Setting::set('mail_from_name', $validated['mail_from_name']);

            if ($mailer === 'smtp') {
                Setting::set('mail_host', $validated['mail_host']);
                Setting::set('mail_port', (string) $validated['mail_port']);
                Setting::set('mail_encryption', $validated['mail_encryption']);
                Setting::set('mail_username', filled($validated['mail_username'] ?? null) ? $validated['mail_username'] : null);

                // A blank password box keeps the saved one; removing it takes the checkbox.
                if ($request->boolean('mail_password_clear')) {
                    Setting::setMailPassword(null);
                } elseif (filled($validated['mail_password'] ?? null)) {
                    // Providers show app passwords with spaces; SMTP wants them without.
                    Setting::setMailPassword(preg_replace('/\s+/', '', $validated['mail_password']));
                }
            }

            return back()->with('success', 'Mail settings saved. Send a test email to confirm delivery works.');
        }

        Setting::set('show_platform_fee', $request->boolean('show_platform_fee') ? '1' : '0');

        return back()->with('success', 'Platform settings saved.');
    }

    /**
     * Send one message through the saved mail settings, so an admin can prove
     * the SMTP account works before verification or payout mail relies on it.
     */
    public function testMail(Request $request)
    {
        $validated = $request->validate([
            'test_email' => 'required|email|max:180',
        ]);

        if (Setting::mailerName() === 'log') {
            return back()->withErrors([
                'test_email' => 'The mailer is set to Log, so nothing is delivered. Choose SMTP, save, then test again.',
            ]);
        }

        try {
            Mail::to($validated['test_email'])->send(new PlatformMail(
                headline: 'KalakarBharat mail test',
                bodyText: 'This test message came from the platform settings page. If you can read it, mail delivery is working.',
                recipientName: Auth::user()?->name,
            ));
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['test_email' => 'Could not send: '.$e->getMessage()]);
        }

        return back()->with('success', 'Test email sent to '.$validated['test_email'].'. Check that inbox (and spam).');
    }

    /**
     * One row per person with the money and work totals that matter.
     *
     * @return array{0: Collection, 1: array}
     */
    private function perUserBreakdown()
    {
        $all = User::orderBy('name')->get();

        $totals = [
            'users' => $all->count(),
            'creators' => $all->where('role', 'creator')->count(),
            'brands' => $all->where('role', 'brand')->count(),
            'earningsReleased' => round((float) Payment::where('status', 'released')->sum('net'), 2),
            'escrow' => round((float) Payment::where('status', 'escrow')->sum('amount'), 2),
            'payoutPending' => round((float) PayoutRequest::whereIn('status', ['pending', 'approved'])->sum('amount'), 2),
        ];

        $users = $all->map(function (User $user) {
            $earned = Payment::where('creator_id', $user->id);
            $spent = Payment::where('brand_id', $user->id);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'craft' => $user->craft,
                'company' => $user->company_name,
                'avatar' => $user->avatar,
                'avatarColor1' => $user->avatar_color_1 ?: '#6c3ce9',
                'avatarColor2' => $user->avatar_color_2 ?: '#ec4899',
                'adminRole' => $user->isAdmin() ? $user->adminRoleLabel() : null,
                'joined' => $user->created_at?->format('M d, Y') ?? '—',
                'campaignsPosted' => $user->isBrand() ? $user->createdCampaigns()->count() : 0,
                'campaignsFunded' => $user->isBrand() ? $user->createdCampaigns()->whereNotNull('funded_at')->count() : 0,
                'secured' => $user->isCreator() ? $user->applications()->where('status', 'accepted')->count() : 0,
                'earnedReleased' => round((float) (clone $earned)->where('status', 'released')->sum('net'), 2),
                'earnedEscrow' => round((float) (clone $earned)->where('status', 'escrow')->sum('amount'), 2),
                'payoutPending' => round((float) $user->payoutRequests()->whereIn('status', ['pending', 'approved'])->sum('amount'), 2),
            ];
        });

        return [$users, $totals];
    }

    /**
     * Everything the platform knows about one person, in one page.
     */
    public function individualReport(User $user)
    {
        $isBrand = $user->isBrand();
        $isCreator = $user->isCreator();

        $earned = Payment::where('creator_id', $user->id);
        $spent = Payment::where('brand_id', $user->id);

        $campaigns = $isBrand
            ? $user->createdCampaigns()->withCount('applications')->latest()->get()
            : collect();
        $campaignIds = $campaigns->pluck('id');

        $applications = $isCreator
            ? $user->applications()->with('campaign.brand')->latest()->get()
            : collect();
        $milestones = $isCreator
            ? $user->milestones()->with('campaign')->latest()->get()
            : collect();
        $deliveries = Delivery::where('creator_id', $user->id)->with('campaign')->latest()->get();

        $creatorPayments = Payment::where('creator_id', $user->id)->with('campaign', 'brand', 'releasedBy')->latest()->get();
        $brandPayments = Payment::where('brand_id', $user->id)->with('campaign', 'creator')->latest()->get();

        $payoutRequests = $user->payoutRequests()->latest()->get();
        $reviews = $user->reviewsReceived()->with('brand', 'campaign')->latest()->get();
        $reviewsWritten = $user->reviewsWritten()->with('creator')->latest()->get();

        $awaitingRelease = $isBrand
            ? (clone $spent)->where('status', 'escrow')->whereNotNull('release_requested_at')->sum('amount')
            : (clone $earned)->where('status', 'escrow')->whereNotNull('release_requested_at')->sum('amount');

        $securedCount = $isCreator
            ? $applications->where('status', 'accepted')->count()
            : ($isBrand ? Application::whereIn('campaign_id', $campaignIds)->where('status', 'accepted')->count() : 0);

        $totals = [
            'released_to_creator' => round((float) (clone $earned)->where('status', 'released')->sum('net'), 2),
            'brand_funded_escrow' => round((float) (clone $spent)->where('status', 'escrow')->sum('amount'), 2),
            'awaiting_release' => round((float) $awaitingRelease, 2),
            'payout_pending' => round((float) $payoutRequests->whereIn('status', ['pending', 'approved'])->sum('amount'), 2),
            'spent' => round((float) (clone $spent)->sum('amount'), 2),
            'released_fee' => round((float) ($isBrand ? (clone $spent) : (clone $earned))->where('status', 'released')->sum('fee'), 2),
            'withdrawn' => round((float) $payoutRequests->where('status', 'paid')->sum('amount'), 2),
            'campaigns_count' => $isBrand ? $campaigns->count() : $securedCount,
            'applications_count' => $isCreator
                ? $applications->count()
                : ($isBrand ? Application::whereIn('campaign_id', $campaignIds)->count() : 0),
            'secured_count' => $securedCount,
            'milestones_count' => $isCreator
                ? $milestones->count()
                : ($isBrand ? Milestone::whereIn('campaign_id', $campaignIds)->count() : 0),
            'deliveries_count' => $deliveries->count(),
            'reviews_received_count' => $reviews->count(),
            'posted_budget' => round((float) $campaigns->sum('budget'), 2),
        ];

        return view('pages.admin.individual-report', compact(
            'user',
            'totals',
            'campaigns',
            'applications',
            'milestones',
            'deliveries',
            'creatorPayments',
            'brandPayments',
            'payoutRequests',
            'reviews',
            'reviewsWritten'
        ));
    }
}
