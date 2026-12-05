<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Campaign;
use App\Models\Delivery;
use App\Models\Milestone;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Manage users: search/role filters plus the admin team every page edit
     * in this file belongs to.
     */
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:80',
            'role' => 'nullable|in:creator,brand,admin',
            'status' => 'nullable|in:active,suspended',
        ]);

        $users = User::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . $request->q . '%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('company_name', 'like', $term);
                });
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->status === 'active'))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('pages.admin.manage-users', compact('users'));
    }

    /**
     * Full profile of one creator or brand: work, money and history.
     */
    public function show(User $user)
    {
        $user->loadCount(['createdCampaigns', 'applications', 'earnedPayments', 'reviewsReceived']);

        $campaigns = Campaign::where('brand_id', $user->id)
            ->withCount('applications')
            ->latest()
            ->get();

        $applications = Application::where('creator_id', $user->id)
            ->with('campaign.brand')
            ->latest()
            ->get();

        $payments = Payment::where('creator_id', $user->id)
            ->orWhere('brand_id', $user->id)
            ->with(['campaign', 'creator', 'brand', 'releasedBy'])
            ->latest()
            ->get();

        // Buttons split from the single table so the admin can read creator
        // earnings and brand spend in their own groups.
        $creatorPayments = $payments->where('creator_id', $user->id);
        $brandPayments = $payments->where('brand_id', $user->id);

        $milestones = Milestone::where('creator_id', $user->id)
            ->with('campaign')
            ->orderByDesc('created_at')
            ->get();

        $deliveries = Delivery::where('creator_id', $user->id)
            ->with('campaign')
            ->latest()
            ->get();

        $reviews = Review::where('creator_id', $user->id)->with(['brand', 'campaign'])->latest()->get();
        $reviewsWritten = Review::where('brand_id', $user->id)->with(['creator', 'campaign'])->latest()->get();

        $payoutRequests = PayoutRequest::where('user_id', $user->id)->latest()->get();

        $totals = [
            'earned_released' => (float) $creatorPayments->where('status', 'released')->sum('net'),
            'earned_escrow' => (float) $creatorPayments->where('status', 'escrow')->sum('net'),
            'spent' => (float) $brandPayments->whereIn('status', ['escrow', 'released'])->sum('amount'),
            'posted_budget' => (float) $campaigns->sum('budget'),
            'withdrawn' => (float) PayoutRequest::where('user_id', $user->id)->where('status', 'paid')->sum('amount'),
            'payout_pending' => (float) PayoutRequest::where('user_id', $user->id)->whereIn('status', ['pending', 'approved'])->sum('amount'),

            // Admin money-movement view for this user across both sides.
            'brand_funded_escrow' => (float) Payment::where('creator_id', $user->id)->where('status', 'escrow')->whereNotNull('creator_id')->sum('amount')
                + (float) Payment::where('brand_id', $user->id)->where('status', 'escrow')->whereNotNull('creator_id')->sum('amount'),
            'awaiting_release' => (float) Payment::where('creator_id', $user->id)->where('status', 'escrow')->whereNotNull('release_requested_at')->sum('amount')
                + (float) Payment::where('brand_id', $user->id)->where('status', 'escrow')->whereNotNull('release_requested_at')->sum('amount'),
            'hold_before_release' => (float) Payment::where('creator_id', $user->id)->where('status', 'escrow')->whereNull('release_requested_at')->sum('amount')
                + (float) Payment::where('brand_id', $user->id)->where('status', 'escrow')->whereNull('release_requested_at')->sum('amount'),
            'released_to_creator' => (float) Payment::where('creator_id', $user->id)->where('status', 'released')->sum('net')
                + (float) Payment::where('brand_id', $user->id)->where('status', 'released')->sum('net'),
            'released_fee' => (float) Payment::where('creator_id', $user->id)->where('status', 'released')->sum('fee')
                + (float) Payment::where('brand_id', $user->id)->where('status', 'released')->sum('fee'),
            'refunded' => (float) Payment::where('creator_id', $user->id)->where('status', 'refunded')->sum('amount')
                + (float) Payment::where('brand_id', $user->id)->where('status', 'refunded')->sum('amount'),
        ];

        return view('pages.admin.user-detail', compact(
            'user', 'campaigns', 'applications', 'payments', 'creatorPayments',
            'brandPayments', 'milestones', 'deliveries', 'reviews', 'reviewsWritten',
            'payoutRequests', 'totals'
        ));
    }

    /**
     * Super admin promotes a creator/brand into the admin team with a role.
     */
    public function promote(Request $request, User $user)
    {
        $this->ensureSuperAdmin();
        $this->ensureNotSelf($user, 'You cannot change your own admin role.');

        if ($user->isAdmin()) {
            return back()->withErrors(['admin_role' => 'This user is already an admin.']);
        }

        $request->validate([
            'admin_role' => ['required', 'in:' . implode(',', array_keys(User::ADMIN_ROLES))],
        ]);

        $user->update([
            'role' => 'admin',
            'admin_role' => $request->admin_role,
            'admin_permissions' => null,
        ]);

        // Land on the page-access screen so the super admin decides straight
        // away which pages this new admin can open.
        return redirect()
            ->route('admin.users.access', $user)
            ->with('success', "{$user->name} is now a " . User::ADMIN_ROLES[$request->admin_role] . '. Choose the pages they can open below.');
    }

    /**
     * Super admin demotes an admin back to a creator or brand.
     */
    public function demote(Request $request, User $user)
    {
        $this->ensureSuperAdmin();
        $this->ensureNotSelf($user, 'You cannot change your own role.');

        if (! $user->isAdmin()) {
            return back()->withErrors(['role' => 'This user is not an admin.']);
        }

        $request->validate([
            'role' => ['required', 'in:creator,brand'],
        ]);

        $user->update([
            'role' => $request->role,
            'admin_role' => null,
            'admin_permissions' => null,
        ]);

        return back()->with('success', "{$user->name} is now a " . ucfirst($request->role) . '.');
    }

    /**
     * Super admin changes which sections an existing admin can open.
     */
    public function updateAdminRole(Request $request, User $user)
    {
        $this->ensureSuperAdmin();
        $this->ensureNotSelf($user, 'You cannot change your own admin role.');

        if (! $user->isAdmin()) {
            return back()->withErrors(['admin_role' => 'This user is not an admin.']);
        }

        $request->validate([
            'admin_role' => ['required', 'in:' . implode(',', array_keys(User::ADMIN_ROLES))],
        ]);

        // Changing the role resets any hand-picked pages so the new role's
        // preset applies until the super admin customises them again.
        $user->update([
            'admin_role' => $request->admin_role,
            'admin_permissions' => null,
        ]);

        return back()->with('success', "{$user->name} is now a " . User::ADMIN_ROLES[$request->admin_role] . '. Their pages follow that role\'s preset.');
    }

    /**
     * Super admin picks exactly which admin pages one admin can open.
     */
    public function access(User $user)
    {
        $this->ensureSuperAdmin();

        if (! $user->isAdmin()) {
            abort(404);
        }

        $permissions = $user->adminPermissions();

        return view('pages.admin.admin-access', compact('user', 'permissions'));
    }

    /**
     * Save the role and the ticked pages for one admin.
     */
    public function updateAccess(Request $request, User $user)
    {
        $this->ensureSuperAdmin();
        $this->ensureNotSelf($user, 'You cannot change your own admin access.');

        if (! $user->isAdmin()) {
            return back()->withErrors(['admin_role' => 'This user is not an admin.']);
        }

        $request->validate([
            'admin_role' => ['required', 'in:' . implode(',', array_keys(User::ADMIN_ROLES))],
            'pages' => ['nullable', 'array'],
            'pages.*' => ['string', 'in:' . implode(',', array_keys(User::ADMIN_SECTIONS))],
        ]);

        $pages = array_values(array_unique(array_intersect(
            (array) $request->input('pages', []),
            array_keys(User::ADMIN_SECTIONS)
        )));

        // The dashboard is the admin landing page, so it always stays open.
        if (! in_array('dashboard', $pages, true)) {
            array_unshift($pages, 'dashboard');
        }

        // User profiles are opened from Manage Users, so the two travel together.
        if (in_array('users', $pages, true)) {
            if (! in_array('user-details', $pages, true)) {
                $pages[] = 'user-details';
            }
        } else {
            $pages = array_values(array_diff($pages, ['user-details']));
        }

        $isSuper = $request->admin_role === 'super_admin';

        $user->update([
            'admin_role' => $request->admin_role,
            // A super admin always sees every page, so no page list is stored.
            'admin_permissions' => $isSuper ? null : $pages,
        ]);

        return back()->with('success', "{$user->name}'s admin access has been updated.");
    }

    private function ensureSuperAdmin(): void
    {
        if (! Auth::user()->isSuperAdmin()) {
            abort(403, 'Only a super admin can manage admin roles.');
        }
    }

    private function ensureNotSelf(User $user, string $message): void
    {
        if ($user->id === Auth::id()) {
            abort(403, $message);
        }
    }
}
