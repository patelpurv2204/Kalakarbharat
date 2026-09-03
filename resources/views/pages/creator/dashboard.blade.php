@extends('layouts.dashboard')

@section('title', 'Creator Dashboard — KalakarBharat')
@section('page-title', 'Creator Dashboard')

@section('content')
<p style="color:var(--ink-soft);margin-bottom:20px">Here's what's happening with your creator journey.</p>

<a href="{{ route('creator.profile') }}" class="btn btn-primary" style="margin-bottom:20px">Edit My Card</a>

{{-- Stats --}}
<div class="grid-4 stagger" style="margin-bottom:24px">
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--violet)">{{ $stats['total_kaam'] }}</div>
        <div class="stat-label">Total Kaam</div>
        <div class="stat-change" style="color:var(--success)">↑ 3 this month</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--pink)">₹{{ number_format($stats['total_earnings'] / 1000, 2) }}L</div>
        <div class="stat-label">Total Earnings</div>
        <div class="stat-change" style="color:var(--success)">↑ ₹45k this month</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--warning)">{{ $stats['rating'] }}★</div>
        <div class="stat-label">Avg Rating</div>
        <div class="stat-change" style="color:var(--success)">Top 5% on platform</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--pink)">LV {{ $stats['level'] }}</div>
        <div class="stat-label">Creator Level</div>
        <div class="stat-change" style="color:var(--ink-soft)">{{ 50 - ($user->kaam_count % 50) }} more kaam to LV {{ $stats['level'] + 1 }}</div>
    </div>
</div>

{{-- Level Progress --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <h3 class="card-title">Level Progress</h3>
        <span class="badge badge-violet">LV {{ $stats['level'] }}</span>
    </div>
    <p style="font-size:0.88rem;color:var(--ink-soft);margin-bottom:12px">{{ 50 - ($user->kaam_count % 50) }} more kaam to reach Level {{ $stats['level'] + 1 }} · Unlock priority listing</p>
    <div class="progress-bar"><div class="progress-fill" style="width:{{ ($user->kaam_count % 50) / 50 * 100 }}%"></div></div>
    <p style="font-size:0.75rem;color:var(--ink-soft);margin-top:8px;text-align:right">{{ $user->kaam_count % 50 }} / 50 kaam</p>
</div>

{{-- Recent Applications --}}
@if($recentApplications->count())
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recent Applications</h3>
        <a href="{{ route('creator.applications') }}" class="btn btn-ghost btn-sm">View all</a>
    </div>
    @foreach($recentApplications as $app)
    <div style="display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid var(--line)">
        <div style="flex:1">
            <p style="font-weight:600;font-size:0.9rem">{{ $app->campaign->title }}</p>
            <p style="font-size:0.78rem;color:var(--ink-soft)">{{ $app->campaign->brand->name ?? 'Startup' }}</p>
        </div>
        <span class="badge badge-{{ match($app->status) { 'accepted' => 'success', 'pending' => 'warning', 'rejected' => 'danger', default => 'violet' } }}">{{ $app->status }}</span>
    </div>
    @endforeach
</div>
@endif
@endsection
