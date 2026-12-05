@extends('layouts.dashboard')
@section('title', 'Startup Dashboard — KalakarBharat')
@section('page-title', 'Overview')

@section('content')
@php
    $postedBudget = (float) $campaigns->sum('budget');
    $fundedCount = $campaigns->whereNotNull('funded_at')->count();
@endphp

<div class="hero-strip">
    <x-avatar :user="$user" size="md" />
    <div class="hero-copy">
        <h2>Welcome back, {{ $user->name }}</h2>
        <div class="mini-strip" style="margin-top:4px">
            <span><strong>{{ $campaigns->count() }}</strong> kaam posted</span>
            <span><strong>{{ $fundedCount }}</strong> funded</span>
            <span><strong>{{ $stats['total_applicants'] }}</strong> applicants</span>
            <span><strong>₹{{ inr_short($postedBudget) }}</strong> in budgets</span>
        </div>
    </div>
    <div class="hero-actions">
        <a href="{{ route('brand.discover') }}" class="btn btn-outline">Discover creators</a>
        <a href="{{ route('brand.post') }}" class="btn btn-primary">+ Post kaam</a>
        <span class="hero-notif"><a href="{{ route('notifications') }}" class="btn btn-ghost btn-sm" style="padding:7px 11px;text-decoration:none;margin-left:8px"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></a></span>
    </div>
</div>

<div class="stats">
    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Live campaigns</span>
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ $stats['active_campaigns'] }}</div>
        <div class="stat-note">Accepting applicants</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Total applicants</span>
            <span class="stat-icon stat-icon--pink">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 5.5a3 3 0 0 1 0 5.9"/><path d="M18 20a5 5 0 0 0-2-4"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ $stats['total_applicants'] }}</div>
        <div class="stat-note">Across all campaigns</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">In progress</span>
            <span class="stat-icon stat-icon--amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h5"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ $stats['in_progress'] }}</div>
        <div class="stat-note">Work under way</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Awaiting funding</span>
            <span class="stat-icon stat-icon--green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M2 10h20"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ $stats['awaiting_funding'] }}</div>
        <div class="stat-note">Pay to publish to creators</div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Your campaigns</h3>
        <a href="{{ route('brand.campaigns') }}" class="btn btn-outline btn-sm">View all</a>
    </div>
    <div class="panel-body">
        @if($campaigns->isEmpty())
            <div class="empty">
                <h3>No campaigns yet</h3>
                <p>Post your first kaam to start getting applicants.</p>
                <a href="{{ route('brand.post') }}" class="btn btn-primary">Post kaam</a>
            </div>
        @else
            <div class="grid grid-2">
                @foreach($campaigns->take(6) as $c)
                    <a href="{{ route('campaigns.show', $c) }}" class="card">
                        <div class="card-top">
                            <span class="badge badge-accent">{{ ucfirst(str_replace('-', ' ', $c->craft)) }}</span>
                            <x-status :value="$c->status" />
                        </div>
                        <h3>{{ $c->title }}</h3>
                        <p class="card-desc">{{ \Illuminate\Support\Str::limit($c->description, 90) }}</p>
                        <div class="mini-strip">
                            <span><strong>₹{{ inr_short($c->budget) }}</strong> budget</span>
                            <span><strong>{{ $c->applicants_count }}</strong> applicants</span>
                            <span>{{ $c->isFunded() ? '● Funded' : '○ Awaiting funding' }}</span>
                        </div>
                        <div class="card-meta">
                            <x-deadline-badge :campaign="$c" />
                            <span class="btn btn-outline btn-sm">Manage</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h3>Quick links</h3></div>
    <div class="panel-body quick-grid">
        <a href="{{ route('brand.applicants') }}" class="quick-card">
            <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span>
            <span><span class="quick-title" style="display:block">Applicants</span><span class="quick-sub">Hire the right creator</span></span>
        </a>
        <a href="{{ route('payments') }}" class="quick-card">
            <span class="stat-icon stat-icon--green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M2 10h20"/></svg></span>
            <span><span class="quick-title" style="display:block">Payments</span><span class="quick-sub">Escrow and invoices</span></span>
        </a>
        <a href="{{ route('brand.discover') }}" class="quick-card">
            <span class="stat-icon stat-icon--amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></span>
            <span><span class="quick-title" style="display:block">Discover creators</span><span class="quick-sub">Nearby talent first</span></span>
        </a>
    </div>
</div>
@endsection
