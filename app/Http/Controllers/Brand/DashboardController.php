<?php

namespace App\Http\Controllers\Brand;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Application;
use App\Models\Category;
use App\Models\Delivery;
use App\Models\Milestone;
use App\Models\Notification;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        Campaign::releaseExpiredClaims();

        $campaigns = Campaign::where('brand_id', $user->id)
            ->withCount('applications')
            ->with(['applications' => function($q) {
                $q->with('creator')->latest();
            }])
            ->latest()
            ->get();

        $stats = [
            'active_campaigns' => $campaigns->where('status', 'open')->whereNotNull('funded_at')->count(),
            'total_applicants' => $campaigns->sum('applications_count'),
            'in_progress' => $campaigns->where('status', 'in-progress')->count(),
            'awaiting_funding' => $campaigns->whereNull('funded_at')->count(),
        ];

        return view('pages.startup.dashboard', compact('user', 'campaigns', 'stats'));
    }

    /**
     * Brand (startup) profile edit page.
     */
    public function profile()
    {
        $user = Auth::user();

        return view('pages.startup.profile', compact('user'));
    }

    /**
     * Save brand profile details — company info, contact and photo.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'company_stage' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|digits:6',
            'phone' => ['nullable', 'string', 'regex:/^[6-9][0-9]{9}$/'],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'remove_avatar' => 'nullable|in:0,1',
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

        $data = $request->only([
            'name', 'company_name', 'company_stage', 'bio', 'location', 'pincode', 'phone',
        ]);
        $data = array_merge($data, $this->socialDataFromRequest($request));

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } elseif ($request->input('remove_avatar') === '1' && $user->avatar) {
            if (Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = null;
        }

        $user->update($data);

        return back()->with('success', 'Company profile updated successfully!');
    }

    /**
     * Push a project deadline out. The creator working on the kaam is told
     * about the new date.
     */
    public function extendDeadline(Request $request, Campaign $campaign)
    {
        $user = Auth::user();

        if ($campaign->brand_id !== $user->id) {
            abort(403, 'Only the campaign owner can change this deadline.');
        }

        $request->validate([
            'deadline' => 'required|date|after:today',
        ], [
            'deadline.after' => 'The new deadline must be in the future.',
        ]);

        $newDeadline = \Illuminate\Support\Carbon::parse($request->deadline)->startOfDay();

        if ($campaign->deadline && $newDeadline->lessThanOrEqualTo($campaign->deadline)) {
            return back()->withErrors(['deadline' => 'Pick a date after the current deadline (' . $campaign->deadline->format('M d, Y') . ').']);
        }

        $campaign->update(['deadline' => $newDeadline]);

        $creatorId = Application::where('campaign_id', $campaign->id)
            ->where('status', 'accepted')
            ->value('creator_id') ?? $campaign->claimed_by;

        if ($creatorId) {
            Notification::createFor(
                userId: $creatorId,
                type: 'milestone',
                title: 'Deadline updated for ' . $campaign->title,
                body: 'The new project deadline is ' . $newDeadline->format('M d, Y') . '.',
                icon: '🗓',
                link: '/creator/projects',
                fromUserId: $user->id
            );
        }

        return back()->with('success', 'Project deadline moved to ' . $newDeadline->format('M d, Y') . '.');
    }

    public function applicants()
    {
        $user = Auth::user();

        Campaign::releaseExpiredClaims();

        $applications = Application::whereHas('campaign', fn($q) => $q->where('brand_id', $user->id))
            ->with(['creator', 'campaign'])
            ->latest()
            ->get();

        return view('pages.startup.applicants', compact('user', 'applications'));
    }

    public function discover()
    {
        $user = Auth::user();

        // Same-pincode creators first, so brands see nearby talent on top.
        $creators = User::where('role', 'creator')->where('is_active', true)
            ->when($user->pincode, fn($q, $pincode) => $q->orderByRaw('CASE WHEN pincode = ? THEN 0 ELSE 1 END', [$pincode]))
            ->orderByDesc('rating')
            ->orderByDesc('kaam_count')
            ->orderBy('name')
            ->get();

        return view('pages.startup.discover', compact('creators', 'user'));
    }

    public function postCampaign()
    {
        $categories = Category::active()->ordered()->get();

        return view('pages.startup.post-campaign', compact('categories'));
    }

    public function storeCampaign(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'craft' => ['required', 'string', Rule::exists('categories', 'slug')->where('is_active', true)],
            'budget' => 'required|numeric|min:1000',
            'deadline' => 'required|date|after:today',
        ]);

        $tags = collect(explode(',', (string) $request->tags))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->values()
            ->all();

        $deliverables = collect(preg_split('/\r\n|\r|\n/', (string) $request->deliverables))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();

        Campaign::create([
            'brand_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'craft' => $request->craft,
            'budget' => $request->budget,
            'deadline' => $request->deadline,
            'tags' => $tags,
            'deliverables' => $deliverables,
        ]);

        return redirect()
            ->route('brand.campaigns')
            ->with('success', 'Kaam posted! Pay the full budget to publish it to creators.');
    }

    /**
     * Accept or reject an application
     */
    public function updateApplication(Request $request, Application $application)
    {
        $user = Auth::user();
        $campaign = $application->campaign;

        if ($campaign->brand_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        // The one hour window lapsed and the kaam reopened for everyone.
        if ($application->isExpired() && $request->status === 'accepted') {
            return back()->withErrors([
                'application' => 'This proposal expired — the kaam is open again. The creator can apply once more.',
            ]);
        }

        $application->update(['status' => $request->status]);

        // Keep the claim column in sync with the accepted creator so campaign
        // availability can never disagree with the applications table.
        if ($request->status === 'accepted') {
            $campaign->forceFill([
                'claimed_by' => $application->creator_id,
                'claimed_at' => $campaign->claimed_at ?? now(),
            ])->save();

            // Money is already held by the platform; point it at whoever was
            // accepted so the payout knows where to go.
            $campaign->payments()
                ->whereIn('status', ['pending', 'escrow'])
                ->whereNull('creator_id')
                ->update(['creator_id' => $application->creator_id]);

            // Milestones created before anyone was hired belong to this creator now.
            $campaign->milestones()
                ->where(fn($q) => $q->whereNull('creator_id')->orWhere('creator_id', $user->id))
                ->update(['creator_id' => $application->creator_id]);

            // Only one creator can hold the kaam, so close the rest.
            $campaign->applications()
                ->where('id', '!=', $application->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);

            if ($campaign->status === 'open') {
                $campaign->update(['status' => 'in-progress']);
            }
        } elseif ($campaign->claimed_by === $application->creator_id && $campaign->status === 'open') {
            // Rejecting the only applicant frees the campaign again.
            $campaign->forceFill(['claimed_by' => null, 'claimed_at' => null])->save();
        }

        // Notify the creator
        $statusText = $request->status === 'accepted' ? 'accepted' : 'rejected';
        Notification::createFor(
            userId: $application->creator_id,
            type: 'application',
            title: 'Your application was ' . $statusText . ' for ' . $campaign->title,
            body: $request->status === 'accepted'
                ? 'Congratulations! The brand wants to work with you.'
                : 'Unfortunately, the brand chose another creator for this kaam.',
            icon: $request->status === 'accepted' ? '🎉' : '📋',
            link: '/creator/applications',
            fromUserId: $user->id
        );

        $message = 'Application ' . $statusText . '.';

        if ($request->status === 'accepted') {
            $due = $campaign->fresh()->topUpDue();

            if ($due > 0) {
                $message = 'Application accepted. Pay the remaining ₹' . number_format($due) . ' agreed with the creator to fully fund this kaam.';
            }
        }

        return back()->with('success', $message);
    }

    /**
     * Every file creators have delivered to this brand, across all campaigns.
     */
    public function receivedWork()
    {
        $user = Auth::user();

        $deliveries = Delivery::whereHas('campaign', fn ($q) => $q->where('brand_id', $user->id))
            ->with(['campaign', 'creator', 'milestone'])
            ->latest()
            ->get();

        $newCount = $deliveries->whereNull('seen_at')->count();

        // Opening this page counts as the brand having seen the files.
        if ($newCount > 0) {
            Delivery::whereIn('id', $deliveries->whereNull('seen_at')->pluck('id'))
                ->update(['seen_at' => now()]);
        }

        return view('pages.startup.work', compact('user', 'deliveries', 'newCount'));
    }

    /**
     * Show milestones for a campaign (brand view)
     */
    public function milestones(Campaign $campaign)
    {
        $user = Auth::user();

        if ($campaign->brand_id !== $user->id) {
            abort(403);
        }

        $campaign->load('brand');

        // Mark the creator's uploads as seen by the brand
        \App\Models\Delivery::where('campaign_id', $campaign->id)
            ->whereNull('seen_at')
            ->update(['seen_at' => now()]);

        $milestones = Milestone::where('campaign_id', $campaign->id)
            ->with('creator')
            ->orderBy('order')
            ->get();

        // Creator review: only after the brand has approved the finished work.
        $reviewCreator = $campaign->claimed_by
            ? User::find($campaign->claimed_by)
            : Application::where('campaign_id', $campaign->id)
                ->where('status', 'accepted')
                ->with('creator')
                ->first()?->creator;

        $existingReview = Review::where('campaign_id', $campaign->id)
            ->where('brand_id', $user->id)
            ->first();

        return view('pages.startup.milestones', compact('campaign', 'milestones', 'reviewCreator', 'existingReview'));
    }

    /**
     * Brand rates the creator after the work is approved.
     */
    public function storeReview(Request $request, Campaign $campaign)
    {
        $user = Auth::user();

        if ($campaign->brand_id !== $user->id) {
            abort(403, 'Only the campaign owner can review this creator.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if (! $campaign->isWorkApproved()) {
            return back()->withErrors(['review' => 'Approve the finished work before reviewing the creator.']);
        }

        $creatorId = Application::where('campaign_id', $campaign->id)
            ->where('status', 'accepted')
            ->value('creator_id') ?? $campaign->claimed_by;

        if (! $creatorId) {
            return back()->withErrors(['review' => 'There is no creator assigned to this kaam yet.']);
        }

        if (Review::where('campaign_id', $campaign->id)->where('brand_id', $user->id)->exists()) {
            return back()->with('info', 'You have already reviewed this creator.');
        }

        Review::create([
            'campaign_id' => $campaign->id,
            'brand_id' => $user->id,
            'creator_id' => $creatorId,
            'rating' => (int) $request->rating,
            'comment' => $request->comment,
        ]);

        // Keep the creator's public rating in step with their reviews.
        $average = (float) Review::where('creator_id', $creatorId)->avg('rating');
        User::where('id', $creatorId)->update(['rating' => round($average, 1)]);

        Notification::createFor(
            userId: $creatorId,
            type: 'review',
            title: 'New review from ' . $user->name,
            body: $request->rating . '/5 — ' . \Illuminate\Support\Str::limit($request->comment ?? 'Thanks for the great work!', 90),
            icon: '⭐',
            link: '/creator/profile',
            fromUserId: $user->id
        );

        return back()->with('success', 'Review submitted. Thank you!');
    }

    /**
     * Add a milestone to a campaign (brand creates milestones)
     */
    public function addMilestone(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date',
        ]);

        $campaign = Campaign::findOrFail($request->campaign_id);

        if ($campaign->brand_id !== $user->id) {
            abort(403);
        }

        $maxOrder = Milestone::where('campaign_id', $request->campaign_id)->max('order') ?? 0;

        // Find the creator assigned to this campaign
        $application = Application::where('campaign_id', $request->campaign_id)
            ->where('status', 'accepted')
            ->first();

        Milestone::create([
            'campaign_id' => $request->campaign_id,
            // No creator hired yet? Leave it empty — the brand must not become
            // the milestone owner, or the creator can never see or submit it.
            'creator_id' => $application->creator_id ?? null,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'order' => $maxOrder + 1,
            'status' => 'pending',
        ]);

        // Notify the creator
        if ($application && $application->creator_id !== $user->id) {
            Notification::createFor(
                userId: $application->creator_id,
                type: 'milestone',
                title: 'added a milestone to ' . $campaign->title,
                body: 'New milestone: ' . $request->title . ($request->due_date ? ' — Due ' . $request->due_date : ''),
                icon: '🎯',
                link: '/creator/projects',
                fromUserId: $user->id
            );
        }

        return back()->with('success', 'Milestone added!');
    }

    /**
     * Approve or request revision on a milestone
     */
    public function reviewMilestone(Request $request, Milestone $milestone)
    {
        $user = Auth::user();
        $campaign = $milestone->campaign;

        if ($campaign->brand_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:approved,revision',
            'revision_notes' => 'nullable|string|max:1000',
        ]);

        $updateData = ['status' => $request->status];

        if ($request->status === 'revision') {
            $updateData['revision_notes'] = $request->revision_notes;
        }

        $milestone->update($updateData);

        // Notify the creator
        $statusText = $request->status === 'approved' ? 'approved' : 'needs revision';
        Notification::createFor(
            userId: $milestone->creator_id,
            type: 'milestone',
            title: 'Milestone ' . $statusText . ': ' . $milestone->title,
            body: $request->status === 'approved'
                ? 'Great work! This milestone has been approved by ' . $campaign->brand->name . '.'
                : 'Revision requested: ' . ($request->revision_notes ?? 'Please review and resubmit.'),
            icon: $request->status === 'approved' ? '✅' : '🔄',
            link: '/creator/projects',
            fromUserId: $user->id
        );

        return back()->with('success', 'Milestone ' . $statusText . '!');
    }

    /**
     * Delete a milestone (brand only, if not yet approved)
     */
    public function deleteMilestone(Milestone $milestone)
    {
        $user = Auth::user();
        $campaign = $milestone->campaign;

        if ($campaign->brand_id !== $user->id || $milestone->status === 'approved') {
            abort(403);
        }

        $milestone->delete();

        return back()->with('success', 'Milestone removed.');
    }

    /**
     * Social/profile links from the profile form.
     */
    private function socialDataFromRequest(\Illuminate\Http\Request $request): array
    {
        return \App\Models\User::socialDataFromInput($request->all());
    }
}
