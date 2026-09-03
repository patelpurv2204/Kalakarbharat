@extends('layouts.dashboard')
@section('title', 'Startup Dashboard — KalakarBharat')
@section('page-title', 'Startup Dashboard')
@section('content')
<p style="color:var(--ink-soft);margin-bottom:20px">Welcome back, {{ $user->name }}! Here's your campaign overview.</p>

<div class="grid-4 stagger" style="margin-bottom:24px">
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--violet)">{{ $stats['active_campaigns'] }}</div>
        <div class="stat-label">Active Campaigns</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--pink)">{{ $stats['total_applicants'] }}</div>
        <div class="stat-label">Total Applicants</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--lime)">{{ $stats['in_progress'] }}</div>
        <div class="stat-label">In Progress</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--success)">{{ $campaigns->count() }}</div>
        <div class="stat-label">Total Posted</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Your Campaigns</h3>
        <a href="{{ route('brand.post') }}" class="btn btn-primary btn-sm">+ Post Kaam</a>
    </div>
    @forelse($campaigns as $c)
    <div style="display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid var(--line)">
        <div style="flex:1">
            <p style="font-weight:600">{{ $c->title }}</p>
            <p style="font-size:0.78rem;color:var(--ink-soft)">₹{{ number_format($c->budget) }} · {{ $c->applicants_count }} applicants</p>
        </div>
        <span class="badge badge-{{ $c->status === 'open' ? 'success' : 'violet' }}">{{ $c->status }}</span>
    </div>
    @empty
    <div class="empty-state">
        <p style="color:var(--ink-soft)">No campaigns yet. Post your first kaam!</p>
    </div>
    @endforelse
</div>
@endsection