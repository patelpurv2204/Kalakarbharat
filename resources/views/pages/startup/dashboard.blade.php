@extends('layouts.dashboard')
@section('title', 'Startup Dashboard — KalakarBharat')
@section('page-title', 'Overview')

@section('content')
<div class="page-head">
    <div>
        <h2>Welcome back, {{ $user->name }}</h2>
        <p>Here's how your campaigns are doing.</p>
    </div>
    <a href="{{ route('brand.post') }}" class="btn btn-primary">+ Post kaam</a>
</div>

<div class="stats">
    <div class="stat"><div class="stat-label">Open campaigns</div><div class="stat-value">{{ $stats['active_campaigns'] }}</div></div>
    <div class="stat"><div class="stat-label">Total applicants</div><div class="stat-value">{{ $stats['total_applicants'] }}</div></div>
    <div class="stat"><div class="stat-label">In progress</div><div class="stat-value">{{ $stats['in_progress'] }}</div></div>
    <div class="stat"><div class="stat-label">Total posted</div><div class="stat-value">{{ $campaigns->count() }}</div></div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Your campaigns</h3>
        <a href="{{ route('brand.campaigns') }}" class="btn btn-outline btn-sm">View all</a>
    </div>
    @forelse($campaigns as $c)
        <a href="{{ route('campaigns.show', $c) }}" class="list-row">
            <div class="list-main">
                <div class="list-title">{{ $c->title }}</div>
                <div class="list-sub">₹{{ number_format($c->budget) }} · {{ $c->applicants_count }} applicants</div>
            </div>
            <x-status :value="$c->status" />
        </a>
    @empty
        <div class="empty">
            <h3>No campaigns yet</h3>
            <p>Post your first kaam to start getting applicants.</p>
            <a href="{{ route('brand.post') }}" class="btn btn-primary">Post kaam</a>
        </div>
    @endforelse
</div>
@endsection
