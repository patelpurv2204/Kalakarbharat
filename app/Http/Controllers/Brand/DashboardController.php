<?php

namespace App\Http\Controllers\Brand;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $campaigns = Campaign::where('brand_id', $user->id)->withCount('applications')->get();

        $stats = [
            'active_campaigns' => $campaigns->where('status', 'open')->count(),
            'total_applicants' => $campaigns->sum('applicants_count'),
            'in_progress' => $campaigns->where('status', 'in-progress')->count(),
        ];

        return view('pages.startup.dashboard', compact('user', 'campaigns', 'stats'));
    }

    public function discover()
    {
        $creators = User::where('role', 'creator')->where('is_active', true)->get();
        return view('pages.startup.discover', compact('creators'));
    }

    public function postCampaign()
    {
        return view('pages.startup.post-campaign');
    }

    public function storeCampaign(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'craft' => 'required|string',
            'budget' => 'required|numeric|min:1000',
            'deadline' => 'required|date|after:today',
        ]);

        Campaign::create([
            'brand_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'craft' => $request->craft,
            'budget' => $request->budget,
            'deadline' => $request->deadline,
            'tags' => array_filter(explode(',', $request->tags ?? '')),
            'deliverables' => array_filter(explode("\n", $request->deliverables ?? '')),
        ]);

        return redirect()->route('brand.campaigns');
    }
}
