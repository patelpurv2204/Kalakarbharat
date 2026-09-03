<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Campaign;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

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

        return view('pages.admin.dashboard', compact('stats', 'recentUsers'));
    }

    public function manageUsers()
    {
        $users = User::latest()->paginate(20);
        return view('pages.admin.manage-users', compact('users'));
    }

    public function toggleUser(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', "User {$user->name} has been " . ($user->is_active ? 'activated' : 'suspended') . ".");
    }

    public function reports()
    {
        $stats = [
            'total_users' => User::count(),
            'total_campaigns' => Campaign::count(),
            'total_revenue' => Payment::sum('fee'),
            'total_payouts' => Payment::where('status', 'released')->sum('net'),
        ];

        $monthlyRevenue = Payment::selectRaw('MONTH(created_at) as month, SUM(fee) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('pages.admin.reports', compact('stats', 'monthlyRevenue'));
    }
}
