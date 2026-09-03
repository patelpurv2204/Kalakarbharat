@extends('layouts.dashboard')
@section('title', 'Admin Dashboard — KalakarBharat')
@section('page-title', 'Admin Dashboard')
@section('content')
<p style="color:var(--ink-soft);margin-bottom:20px">Platform overview and key metrics.</p>

<div class="grid-4 stagger" style="margin-bottom:24px">
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--violet)">{{ $stats['total_users'] }}</div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--pink)">{{ $stats['total_creators'] }}</div>
        <div class="stat-label">Creators</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--lime)">{{ $stats['total_campaigns'] }}</div>
        <div class="stat-label">Campaigns</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--success)">₹{{ number_format($stats['total_revenue'] / 1000, 1) }}L</div>
        <div class="stat-label">Platform Revenue</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recent Users</h3>
        <a href="{{ route('admin.users') }}" class="btn btn-ghost btn-sm">Manage</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Craft</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($recentUsers as $u)
            <tr>
                <td><strong>{{ $u->name }}</strong></td>
                <td>{{ $u->email }}</td>
                <td><span class="badge badge-{{ $u->role === 'admin' ? 'danger' : ($u->role === 'brand' ? 'pink' : 'violet') }}">{{ $u->role }}</span></td>
                <td>{{ $u->craft ?? '—' }}</td>
                <td><span class="badge badge-{{ $u->is_active ? 'success' : 'danger' }}">{{ $u->is_active ? 'Active' : 'Suspended' }}</span></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection