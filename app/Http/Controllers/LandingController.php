<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Payment;
use App\Models\User;

class LandingController extends Controller
{
    public function index()
    {
        // Real data from the database — no JS mock arrays.
        $creators = User::where('role', 'creator')
            ->where('is_active', true)
            ->orderByDesc('rating')
            ->orderByDesc('kaam_count')
            ->take(6)
            ->get();

        $stats = [
            'creators' => User::where('role', 'creator')->where('is_active', true)->count(),
            'startups' => User::where('role', 'brand')->where('is_active', true)->count(),
            'paid_out' => (int) round((float) Payment::where('status', 'released')->sum('net') / 100000), // lakhs
            'kaam_done' => Application::where('status', 'completed')->count()
                + Campaign::where('status', 'completed')->count(),
        ];

        // Categories are admin-managed, so the landing grid follows the database.
        $categories = Category::active()->ordered()->get();
        $creatorCounts = User::where('role', 'creator')
            ->where('is_active', true)
            ->selectRaw('craft, COUNT(*) as total')
            ->groupBy('craft')
            ->pluck('total', 'craft');

        return view('pages.landing.index', compact('creators', 'stats', 'categories', 'creatorCounts'));
    }

    public function about()
    {
        return view('pages.landing.about');
    }

    public function crafts()
    {
        $categories = Category::active()->ordered()->get();
        $creatorCounts = User::where('role', 'creator')
            ->where('is_active', true)
            ->selectRaw('craft, COUNT(*) as total')
            ->groupBy('craft')
            ->pluck('total', 'craft');

        return view('pages.landing.crafts', compact('categories', 'creatorCounts'));
    }

    public function howItWorks()
    {
        return view('pages.landing.how-it-works');
    }

    public function stories()
    {
        return view('pages.landing.stories');
    }

    public function terms()
    {
        return view('pages.landing.terms');
    }

    public function privacy()
    {
        return view('pages.landing.privacy');
    }

    public function credits()
    {
        return view('pages.landing.credits');
    }
}
