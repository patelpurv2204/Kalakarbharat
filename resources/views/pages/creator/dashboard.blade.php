@extends('layouts.dashboard')
@section('title', 'Creator Dashboard — KalakarBharat')
@section('page-title', 'Overview')

@section('content')
@php
    $done = $user->kaam_count % 50;
    $left = 50 - $done;
@endphp

<div class="page-head">
    <div>
        <h2>Hi, {{ strtok($user->name, ' ') }}</h2>
        <p>Here's how your creator journey is going.</p>
    </div>
    <a href="{{ route('creator.profile') }}" class="btn btn-outline">Edit my card</a>
</div>

<div class="stats">
    <div class="stat"><div class="stat-label">Total kaam</div><div class="stat-value">{{ $stats['total_kaam'] }}</div></div>
    <div class="stat"><div class="stat-label">Total earnings</div><div class="stat-value">₹{{ number_format($stats['total_earnings']) }}</div></div>
    <div class="stat"><div class="stat-label">Avg rating</div><div class="stat-value">{{ $stats['rating'] }} ★</div></div>
    <div class="stat"><div class="stat-label">Creator level</div><div class="stat-value">LV {{ $stats['level'] }}</div></div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Level progress</h3>
        <span class="muted small">{{ $done }} / 50 kaam</span>
    </div>
    <div class="panel-body">
        <div class="progress"><span style="width:{{ $done / 50 * 100 }}%"></span></div>
        <p class="muted small" style="margin-top:8px">{{ $left }} more kaam to reach Level {{ $stats['level'] + 1 }}.</p>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Recent applications</h3>
        <a href="{{ route('creator.applications') }}" class="btn btn-outline btn-sm">View all</a>
    </div>
    @forelse($recentApplications as $app)
        <a href="{{ route('campaigns.show', $app->campaign) }}" class="list-row">
            <div class="list-main">
                <div class="list-title">{{ $app->campaign->title }}</div>
                <div class="list-sub">{{ $app->campaign->brand->name ?? 'Startup' }} · {{ $app->created_at->diffForHumans() }}</div>
            </div>
            <x-status :value="$app->status" />
        </a>
    @empty
        <div class="empty">
            <h3>No applications yet</h3>
            <p>Find a kaam that fits your craft and apply.</p>
            <a href="{{ route('campaigns.index') }}" class="btn btn-primary">Browse kaam</a>
        </div>
    @endforelse
</div>
@endsection
