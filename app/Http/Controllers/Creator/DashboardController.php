<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Campaign;
use App\Models\Milestone;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_kaam' => $user->kaam_count,
            'total_earnings' => Payment::where('creator_id', $user->id)->sum('net'),
            'rating' => $user->rating,
            'level' => $user->level,
        ];

        $recentApplications = Application::where('creator_id', $user->id)
            ->with('campaign')
            ->latest()
            ->take(5)
            ->get();

        return view('pages.creator.dashboard', compact('user', 'stats', 'recentApplications'));
    }

    public function profile()
    {
        $user = Auth::user();
        $campaigns = Campaign::where('status', 'open')->take(3)->get();
        return view('pages.creator.profile', compact('user', 'campaigns'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'craft' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only(['name', 'craft', 'bio', 'location']);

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

    public function applications()
    {
        $user = Auth::user();
        $applications = Application::where('creator_id', $user->id)
            ->with('campaign.brand')
            ->latest()
            ->get();

        return view('pages.creator.applications', compact('applications'));
    }

    public function projectTracker()
    {
        $user = Auth::user();
        $milestones = Milestone::where('creator_id', $user->id)
            ->with('campaign')
            ->orderBy('order')
            ->get();

        return view('pages.creator.project-tracker', compact('milestones'));
    }
}
