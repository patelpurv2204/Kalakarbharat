@extends('layouts.dashboard')
@section('title', 'Creator Dashboard — KalakarBharat')
@section('page-title', 'Overview')

@section('content')
@php
    $done = $user->kaam_count % 50;
    $left = 50 - $done;
    $wallet = $user->availableBalance();
@endphp

<div class="hero-strip">
    <x-avatar :user="$user" size="md" />
    <div class="hero-copy">
        <h2>Hi, {{ strtok($user->name, ' ') }} 👋</h2>
        <div class="mini-strip" style="margin-top:4px">
            <span><strong>{{ $stats['total_kaam'] }}</strong> kaam done</span>
            <span><strong>₹{{ inr_short($stats['total_earnings']) }}</strong> earned</span>
            <span><strong>₹{{ inr_short($wallet) }}</strong> withdrawable</span>
            <span><strong>{{ $stats['rating'] }} ★</strong> rating</span>
        </div>
    </div>
    <div class="hero-actions">
        <a href="{{ route('creator.payouts') }}" class="btn btn-outline">Withdraw</a>
        <a href="{{ route('campaigns.index') }}" class="btn btn-primary">Find kaam</a>
        <span class="hero-notif"><a href="{{ route('notifications') }}" class="btn btn-ghost btn-sm" style="padding:7px 11px;text-decoration:none;margin-left:8px"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></a></span>
    </div>
</div>

<div class="stats">
    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Total kaam</span>
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ number_format($stats['total_kaam']) }}</div>
        <div class="stat-note">Completed campaigns</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Released earnings</span>
            <span class="stat-icon stat-icon--green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </span>
        </div>
        <div class="stat-value">₹{{ number_format($stats['total_earnings']) }}</div>
        <div class="stat-note">₹{{ number_format($wallet) }} ready to withdraw</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Avg rating</span>
            <span class="stat-icon stat-icon--amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.8 6.2 20.9l1.1-6.5L2.6 9.8l6.5-.9z"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ $stats['rating'] }} ★</div>
        <div class="stat-note">From brand reviews</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Creator level</span>
            <span class="stat-icon stat-icon--pink">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.4 5.8 6.1 2.5-6.1 2.5L12 20l-2.4-6.2L3.5 11.3l6.1-2.5z"/></svg>
            </span>
        </div>
        <div class="stat-value">LV {{ $stats['level'] }}</div>
        <div class="stat-note">{{ $done }} / 50 to Level {{ $stats['level'] + 1 }}</div>
        <div class="progress" style="margin-top:10px"><span style="width:{{ min(100, $done / 50 * 100) }}%"></span></div>
    </div>
</div>

@if($activeCampaigns->isNotEmpty())
    <div class="panel">
        <div class="panel-head">
            <h3>Active projects</h3>
            <a href="{{ route('creator.projects') }}" class="btn btn-outline btn-sm">Open tracker</a>
        </div>
        <div class="panel-body" style="display:grid;gap:12px">
            @foreach($activeCampaigns as $app)
                @php
                    $c = $app->campaign;
                    $milestones = $c->milestones;
                    $totalMs = max(1, $milestones->count());
                    $approvedMs = $milestones->where('status', 'approved')->count();
                    $pct = min(100, (int) round($approvedMs / $totalMs * 100));
                    $files = $msCountByCampaign[$c->id] ?? 0;
                @endphp
                <div class="card project-card">
                    <div class="card-top">
                        <a href="{{ route('campaigns.show', $c) }}" style="font-weight:700">{{ $c->title }}</a>
                        <x-deadline-badge :campaign="$c" />
                    </div>
                    <div class="project-meta">
                        <span>{{ $c->brand->name ?? 'Startup' }}</span>
                        <span>₹{{ number_format($c->agreedAmount()) }} agreed</span>
                    </div>
                    <div class="progress"><span style="width:{{ $pct }}%"></span></div>
                    <div class="project-meta">
                        <span>{{ $approvedMs }} / {{ $milestones->count() }} milestones approved · {{ $files }} files delivered</span>
                        <a href="{{ route('creator.projects') }}" class="stat-link">Continue →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="layout-side">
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

    <div style="display:grid;gap:16px;align-content:start">
        <div class="panel" style="margin:0">
            <div class="panel-head"><h3>Level progress</h3><span class="muted small">{{ $done }} / 50</span></div>
            <div class="panel-body">
                <div class="progress"><span style="width:{{ min(100, $done / 50 * 100) }}%"></span></div>
                <p class="muted small" style="margin-top:8px">{{ $left }} more kaam to reach Level {{ $stats['level'] + 1 }}.</p>
            </div>
        </div>

        <div class="panel" style="margin:0">
            <div class="panel-head"><h3>Quick links</h3></div>
            <div class="panel-body quick-grid" style="grid-template-columns:1fr">
                <a href="{{ route('creator.profile') }}" class="quick-card">
                    <span class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span>
                    <span><span class="quick-title" style="display:block">My card</span><span class="quick-sub">Craft, bio and links</span></span>
                </a>
                <a href="{{ route('creator.payouts') }}" class="quick-card">
                    <span class="stat-icon stat-icon--green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M2 10h20"/></svg></span>
                    <span><span class="quick-title" style="display:block">Withdrawals</span><span class="quick-sub">₹{{ inr_short($wallet) }} available</span></span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
