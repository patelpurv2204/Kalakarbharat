@extends('layouts.dashboard')
@section('title', 'Admin Dashboard — KalakarBharat')
@section('page-title', 'Overview')

@section('content')
<div class="page-head">
    <div>
        <h2>Platform overview</h2>
        <p>Key numbers across KalakarBharat.</p>
    </div>
    <a href="{{ route('admin.reports') }}" class="btn btn-outline">View reports</a>
</div>

<div class="stats">
    <div class="stat"><div class="stat-label">Total users</div><div class="stat-value">{{ $stats['total_users'] }}</div></div>
    <div class="stat"><div class="stat-label">Creators</div><div class="stat-value">{{ $stats['total_creators'] }}</div></div>
    <div class="stat"><div class="stat-label">Campaigns</div><div class="stat-value">{{ $stats['total_campaigns'] }}</div></div>
    <div class="stat"><div class="stat-label">Platform revenue</div><div class="stat-value">₹{{ number_format($stats['total_revenue']) }}</div></div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Recent users</h3>
        <a href="{{ route('admin.users') }}" class="btn btn-outline btn-sm">Manage users</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Craft</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($recentUsers as $u)
                <tr>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td class="muted">{{ $u->email }}</td>
                    <td><x-status :value="$u->role" /></td>
                    <td>{{ $u->craft ? ucfirst($u->craft) : '—' }}</td>
                    <td><x-status :value="$u->is_active ? 'active' : 'suspended'" /></td>
                </tr>
            @empty
                <tr><td colspan="5" class="table-empty">No users yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
