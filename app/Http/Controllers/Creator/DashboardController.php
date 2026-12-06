<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Mail\PayoutRequestedMail;
use App\Mail\WorkSubmittedMail;
use App\Models\Application;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Milestone;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        Campaign::releaseExpiredClaims();

        $stats = [
            'total_kaam' => $user->kaam_count,
            'total_earnings' => Payment::where('creator_id', $user->id)->where('status', 'released')->sum('net'),
            'rating' => $user->rating,
            'level' => $user->level,
        ];

        $recentApplications = Application::where('creator_id', $user->id)
            ->with('campaign')
            ->latest()
            ->take(5)
            ->get();

            // Kaam the creator is actively delivering on — otherwise the milestones
        // page is the brand-only approval board and would 403 this creator.
        $activeCampaigns = $user->applications()
            ->where('status', 'accepted')
            ->whereHas('campaign', fn($q) => $q->whereNotNull('funded_at'))
            ->with('campaign')
            ->orderByDesc(
                DB::raw("COALESCE(
                    (SELECT MAX(m2.created_at) FROM milestones AS m2
                     WHERE m2.campaign_id = applications.campaign_id),
                    applications.created_at)")
            )
            ->limit(3)
            ->get()
            ->each(fn(Application $app) => $app->campaign->load([
                'milestones' => fn($q) => $q->withCount('deliveries'),
            ]));

        $msCountByCampaign = $activeCampaigns->mapWithKeys(fn(Application $app) => [
            $app->campaign->id => $app->campaign->milestones->sum(fn(Milestone $m) => $m->deliveries_count ?? 0),
        ]);
        $totalByCampaign = $activeCampaigns->mapWithKeys(fn(Application $app) => [
            $app->campaign->id => max(1, $app->campaign->milestones->sum(fn(Milestone $m) => 1)),
        ]);

        return view('pages.creator.dashboard', compact(
            'user', 'stats', 'recentApplications', 'activeCampaigns',
            'msCountByCampaign', 'totalByCampaign'
        ));
    }

    public function profile()
    {
        $user = Auth::user();

        Campaign::releaseExpiredClaims();

        $reviews = Review::where('creator_id', $user->id)
            ->with('brand', 'campaign')
            ->latest()
            ->get();

        $campaigns = Campaign::where('status', 'open')
            ->when($user->pincode, fn($q, $pincode) => $q->orderByRaw(
                'CASE WHEN (SELECT pincode FROM users WHERE users.id = campaigns.brand_id) = ? THEN 0 ELSE 1 END',
                [$pincode]
            ))
            ->take(3)->orderByDesc('created_at')->get();
        $categories = Category::active()->ordered()->get();

        return view('pages.creator.profile', compact('user', 'campaigns', 'reviews', 'categories'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'craft' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'pincode' => ['nullable', 'string', new \App\Rules\ValidPincode()],
            'phone' => ['nullable', 'string', 'regex:/^[6-9][0-9]{9}$/'],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'website' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'tiktok' => 'nullable|string|max:255',
            'behance' => 'nullable|string|max:255',
            'dribbble' => 'nullable|string|max:255',
            'github' => 'nullable|string|max:255',
            'social_links' => 'nullable|array',
            'social_links.*' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['name', 'craft', 'bio', 'location', 'pincode', 'phone']);
        $data['pincode'] = \App\Support\Pincode::normalise($request->pincode);
        $data = array_merge($data, $this->socialDataFromRequest($request));

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Social/profile links from the profile form.
     */
    private function socialDataFromRequest(\Illuminate\Http\Request $request): array
    {
        return \App\Models\User::socialDataFromInput($request->all());
    }

    /**
     * Creator wallet: released earnings, withdrawable balance and past
     * withdrawal requests.
     */
    public function payouts()
    {
        $user = Auth::user();

        if (! $user->isCreator()) {
            abort(403, 'Only creators can request payouts.');
        }

        $requests = PayoutRequest::where('user_id', $user->id)->latest()->get();
        $released = $user->releasedEarnings();
        $reserved = PayoutRequest::reservedFor($user->id);
        $balance = $user->availableBalance();
        $minimum = PayoutRequest::MIN_AMOUNT;
        $hasDetails = $user->hasPayoutDetails();
        $payoutSummary = $user->payoutSummary();
        // Only one withdrawal can be in flight at a time.
        $openRequest = $requests->first(fn (PayoutRequest $payout) => $payout->isOpen());

        return view('pages.creator.payouts', compact(
            'user', 'requests', 'released', 'reserved', 'balance', 'minimum',
            'hasDetails', 'payoutSummary', 'openRequest'
        ));
    }

    /**
     * Save where the platform should send this creator's money.
     */
    public function updatePayoutMethod(Request $request)
    {
        $user = Auth::user();

        if (! $user->isCreator()) {
            abort(403, 'Only creators can save payout details.');
        }

        $validated = $request->validate([
            'payout_method' => ['required', 'in:upi,bank'],
            'payout_upi' => ['nullable', 'required_if:payout_method,upi', 'string', 'max:120', 'regex:/^[\w.\-]{2,}@[a-zA-Z]{2,}$/'],
            'payout_account_name' => ['nullable', 'required_if:payout_method,bank', 'string', 'max:120'],
            'payout_account_number' => ['nullable', 'required_if:payout_method,bank', 'digits_between:9,18'],
            'payout_ifsc' => ['nullable', 'required_if:payout_method,bank', 'string', 'regex:/^[A-Za-z]{4}0[A-Za-z0-9]{6}$/'],
            'pan' => ['nullable', 'string', 'regex:/^[A-Za-z]{5}[0-9]{4}[A-Za-z]$/'],
        ], [
            'payout_upi.regex' => 'Enter a valid UPI ID, for example name@bank.',
            'payout_ifsc.regex' => 'Enter a valid 11-character IFSC code, for example HDFC0001234.',
            'payout_account_number.digits_between' => 'The account number should be 9 to 18 digits.',
            'pan.regex' => 'Enter a valid PAN, for example ABCDE1234F.',
        ]);

        $isUpi = $validated['payout_method'] === 'upi';
        $pan = filled($validated['pan'] ?? null) ? strtoupper($validated['pan']) : null;

        $details = [
            'payout_method' => $validated['payout_method'],
            'payout_upi' => $isUpi ? $validated['payout_upi'] : null,
            'payout_account_name' => $isUpi ? null : $validated['payout_account_name'],
            'payout_account_number' => $isUpi ? null : $validated['payout_account_number'],
            'payout_ifsc' => $isUpi ? null : strtoupper($validated['payout_ifsc']),
            'pan' => $pan,
        ];

        // Changing where the money goes invalidates the platform's earlier
        // check, so the new destination starts as submitted for review.
        $changed = $user->payout_method !== $details['payout_method']
            || $user->payout_upi !== $details['payout_upi']
            || $user->payout_account_name !== $details['payout_account_name']
            || (string) $user->payout_account_number !== (string) $details['payout_account_number']
            || strtoupper((string) $user->payout_ifsc) !== (string) $details['payout_ifsc']
            || $user->pan !== $pan;

        if ($changed) {
            $details = array_merge($details, [
                'payout_verified_at' => null,
                'payout_verified_by' => null,
                'kyc_status' => 'submitted',
                'kyc_note' => null,
            ]);
        }

        $user->update($details);

        return back()->with('success', $changed
            ? 'Payout details saved and sent to the platform for verification.'
            : 'Payout details saved. You can request a withdrawal now.');
    }

    /**
     * Withdraw a pending request before the platform acts on it. The money
     * returns to the creator's available balance immediately.
     */
    public function cancelPayout(PayoutRequest $payoutRequest)
    {
        $user = Auth::user();

        if ($payoutRequest->user_id !== $user->id) {
            abort(403, 'This withdrawal request is not yours.');
        }

        if ($payoutRequest->status !== 'pending') {
            return back()->withErrors([
                'amount' => 'Only a request that is still waiting for review can be cancelled.',
            ]);
        }

        $payoutRequest->update([
            'status' => 'rejected',
            'admin_note' => 'Cancelled by the creator.',
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Withdrawal cancelled. ₹' . number_format((float) $payoutRequest->amount) . ' is back in your available balance.');
    }

    /**
     * Ask the platform to withdraw released earnings. ₹1,000 is the floor,
     * so small balances stay in the wallet until more work is released.
     */
    public function requestPayout(Request $request)
    {
        $user = Auth::user();

        if (! $user->isCreator()) {
            abort(403, 'Only creators can request payouts.');
        }

        $minimum = PayoutRequest::MIN_AMOUNT;

        $request->validate([
            'amount' => ['required', 'numeric', 'min:' . $minimum],
            'note' => 'nullable|string|max:255',
        ], [
            'amount.min' => 'The minimum withdrawal is ₹' . number_format($minimum) . '.',
        ]);

        if (! $user->hasPayoutDetails()) {
            return back()->withErrors([
                'amount' => 'Add your UPI ID or bank account below before requesting a withdrawal.',
            ]);
        }

        $balance = $user->availableBalance();
        $amount = round((float) $request->amount, 2);

        if ($balance < $minimum) {
            return back()->withErrors([
                'amount' => 'You need at least ₹' . number_format($minimum) . ' in released earnings to withdraw. Your balance is ₹' . number_format($balance) . '.',
            ]);
        }

        if ($amount > $balance) {
            return back()->withErrors([
                'amount' => 'You can withdraw up to ₹' . number_format($balance) . '.',
            ]);
        }

        if (PayoutRequest::where('user_id', $user->id)->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->withErrors([
                'amount' => 'You already have a payout in progress. Wait for the platform to process it.',
            ]);
        }

        $payout = PayoutRequest::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'note' => $request->note,
            'payout_details' => $user->payoutSummary(),
            'status' => 'pending',
        ]);

        foreach (\App\Models\User::where('role', 'admin')->get() as $admin) {
            Notification::createFor(
                userId: $admin->id,
                type: 'payment',
                title: 'Payout request from ' . $user->name,
                body: '₹' . number_format($amount) . ' withdrawal waiting for review.',
                icon: '🏦',
                link: '/admin/payout-requests',
                fromUserId: $user->id
            );
        }

        \App\Support\Mailer::deliver($user, new PayoutRequestedMail($user->name, (float) $payout->amount));

        return back()->with('success', 'Payout request for ₹' . number_format($payout->amount) . ' submitted. The platform will process it shortly.');
    }

    public function applications()
    {
        $user = Auth::user();

        Campaign::releaseExpiredClaims();

        $applications = Application::where('creator_id', $user->id)
            ->with('campaign.brand')
            ->latest()
            ->get();

        return view('pages.creator.applications', compact('applications'));
    }

    public function projectTracker()
    {
        $user = Auth::user();

        Campaign::releaseExpiredClaims();

        // Get accepted applications = active projects
        $activeProjects = Application::where('creator_id', $user->id)
            ->where('status', 'accepted')
            ->with(['campaign' => function ($q) {
                $q->with('brand');
            }])
            ->latest()
            ->get();

        // Milestones belong to the campaign, so show every milestone of the
        // kaam this creator was hired for — even ones the brand created before
        // (or without) assigning a creator.
        $milestones = Milestone::whereIn('campaign_id', $activeProjects->pluck('campaign_id'))
            ->with('campaign')
            ->orderBy('order')
            ->get();

        // Group milestones by campaign_id
        $milestonesByCampaign = $milestones->groupBy('campaign_id');

        // Uploaded work per campaign
        $deliveriesByCampaign = \App\Models\Delivery::where('creator_id', $user->id)
            ->with('campaign')
            ->latest()
            ->get()
            ->groupBy('campaign_id');

        return view('pages.creator.projects', compact('activeProjects', 'milestonesByCampaign', 'deliveriesByCampaign'));
    }

    /**
     * Upload work (file delivery) for a campaign — lands in the
     * startup's dashboard with a notification.
     */
    public function uploadWork(Request $request, Campaign $campaign)
    {
        $user = Auth::user();

        // Only the creator hired for this campaign can upload here
        $hired = Application::where('campaign_id', $campaign->id)
            ->where('creator_id', $user->id)
            ->where('status', 'accepted')
            ->exists();

        if (!$hired) {
            abort(403, 'You are not the assigned creator for this kaam.');
        }

        $request->validate([
            'work_file' => 'required|file|max:20480|mimes:pdf,zip,rar,7z,psd,ai,eps,fig,png,jpg,jpeg,gif,webp,svg,mp4,mov,webm,mp3,wav,doc,docx,xls,xlsx,ppt,pptx,sketch,xd,txt', // up to 20MB
            'note' => 'nullable|string|max:1000',
        ]);

        $file = $request->file('work_file');

        \App\Models\Delivery::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $user->id,
            'file_path' => $file->store('deliveries', 'public'),
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'note' => $request->note,
        ]);

        // Tell the startup
        Notification::createFor(
            userId: $campaign->brand_id,
            type: 'delivery',
            title: 'uploaded work for ' . $campaign->title,
            body: $user->name . ' sent a file: ' . $file->getClientOriginalName(),
            icon: '📤',
            link: '/brand/campaign/' . $campaign->id . '/milestones',
            fromUserId: $user->id
        );

        if ($campaign->brand) {
            \App\Support\Mailer::deliver($campaign->brand, new WorkSubmittedMail($campaign->brand->name, $user->name, $campaign->title));
        }

        return back()->with('success', 'Work uploaded! The startup has been notified.');
    }

    /**
     * Delete an uploaded work file (creator only, own upload).
     */
    public function deleteDelivery(\App\Models\Delivery $delivery)
    {
        $user = Auth::user();

        if ($delivery->creator_id !== $user->id) {
            abort(403);
        }

        if ($delivery->file_path && Storage::disk('public')->exists($delivery->file_path)) {
            Storage::disk('public')->delete($delivery->file_path);
        }
        $delivery->delete();

        return back()->with('success', 'Upload removed.');
    }

    /**
     * Update milestone status (submit, start, etc.)
     */
    public function updateMilestone(Request $request, Milestone $milestone)
    {
        $user = Auth::user();

        // The hired creator owns the campaign's milestones, even if the brand
        // created them before a creator was assigned.
        $hiredForCampaign = Application::where('campaign_id', $milestone->campaign_id)
            ->where('creator_id', $user->id)
            ->where('status', 'accepted')
            ->exists();

        if ($milestone->creator_id !== $user->id && ! $hiredForCampaign) {
            abort(403);
        }

        if ($milestone->creator_id !== $user->id) {
            $milestone->update(['creator_id' => $user->id]);
        }

        $request->validate([
            'status' => 'required|in:in-progress,submitted,revision',
            'delivery_url' => 'nullable|url|max:500',
            'delivery_notes' => 'nullable|string|max:1000',
            'delivery_file' => 'nullable|file|max:10240|mimes:pdf,zip,psd,ai,fig,png,jpg,jpeg,gif,mp4,mov,doc,docx', // up to 10MB
        ]);

        $updateData = ['status' => $request->status];

        if ($request->status === 'submitted') {
            $updateData['delivery_url'] = $request->delivery_url;
            $updateData['delivery_notes'] = $request->delivery_notes;

            // Handle file upload
            if ($request->hasFile('delivery_file')) {
                // Delete old file if exists
                if ($milestone->delivery_file && Storage::disk('public')->exists($milestone->delivery_file)) {
                    Storage::disk('public')->delete($milestone->delivery_file);
                }
                $file = $request->file('delivery_file');
                $updateData['delivery_file'] = $file->store('deliverables', 'public');
                $updateData['delivery_file_name'] = $file->getClientOriginalName();
            }
        }

        if ($request->status === 'revision') {
            $updateData['revision_notes'] = $request->delivery_notes;
        }

        $milestone->update($updateData);

        // Notify the brand
        $campaign = $milestone->campaign;
        if ($campaign && $campaign->brand_id !== $user->id) {
            $statusText = match($request->status) {
                'submitted' => 'submitted work for',
                'in-progress' => 'started working on',
                'revision' => 'requested revision for',
                default => 'updated status for',
            };

            Notification::createFor(
                userId: $campaign->brand_id,
                type: 'milestone',
                title: $statusText . ' ' . $milestone->title,
                body: $request->status === 'submitted'
                    ? 'Delivered: ' . Str::limit($request->delivery_notes ?? 'Work submitted', 80)
                    : $user->name . ' updated milestone status.',
                icon: $request->status === 'submitted' ? '📦' : '🔄',
                link: '/brand/dashboard',
                fromUserId: $user->id
            );

            if ($request->status === 'submitted' && $campaign->brand) {
                \App\Support\Mailer::deliver($campaign->brand, new WorkSubmittedMail($campaign->brand->name, $user->name, $campaign->title));
            }
        }

        return back()->with('success', 'Milestone updated!');
    }

}
