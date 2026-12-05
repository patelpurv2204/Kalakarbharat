@extends('layouts.dashboard')
@section('title', 'Admin Dashboard — KalakarBharat')
@section('page-title', 'Overview')

@section('head')
<style>
    /* Tiles */
    .stat { position: relative; padding: 16px 18px; transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease; }
    .stat:hover { border-color: var(--accent); transform: translateY(-2px); box-shadow: 0 10px 26px rgba(18, 14, 34, 0.07); }
    .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .stat-icon { width: 30px; height: 30px; border-radius: 9px; display: grid; place-items: center; background: var(--surface-2); color: var(--accent); flex-shrink: 0; }
    .stat-icon svg { width: 15px; height: 15px; }
    .stat-pill { font-size: 0.68rem; font-weight: 700; padding: 3px 9px; border-radius: 999px; background: var(--surface-2); color: var(--muted); white-space: nowrap; }
    .stat-value { font-size: 1.7rem; letter-spacing: -0.02em; }
    .stat-note { font-size: 0.75rem; }

    /* Sparklines */
    .spark { display: block; width: 100%; height: 32px; margin-top: 12px; overflow: visible; }
    .spark polyline { fill: none; stroke: var(--accent); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .spark--pink polyline { stroke: #ec4899; }
    .spark--green polyline { stroke: #22c55e; }
    .spark-months { display: flex; justify-content: space-between; margin-top: 4px; font-size: 0.6rem; letter-spacing: 0.04em; text-transform: uppercase; color: var(--muted); opacity: 0.8; }

    /* Creator share bar */
    .share { height: 5px; border-radius: 999px; background: var(--surface-2); overflow: hidden; margin-top: 16px; }
    .share span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--accent), #ec4899); }

    /* Recent users table */
    .who { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .who-initial { width: 28px; height: 28px; border-radius: 8px; display: grid; place-items: center; font-size: 0.72rem; font-weight: 700; color: #fff; background: linear-gradient(135deg, var(--accent), #ec4899); flex-shrink: 0; }
    .who-name { font-weight: 600; display: block; line-height: 1.2; }
    .who-mail { font-size: 0.75rem; color: var(--muted); }
    .dash-table { font-size: 0.85rem; }
    .dash-table th, .dash-table td { padding-left: 14px; padding-right: 14px; }
    .dash-table td:nth-child(2) { max-width: 210px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.8rem; }

    /* Quick links */
    a.list-row { justify-content: space-between; text-decoration: none; color: inherit; }
    a.list-row::after { content: '→'; color: var(--muted); font-weight: 600; transition: transform 0.2s ease, color 0.2s ease; }
    a.list-row:hover::after { color: var(--accent); transform: translateX(3px); }
</style>
@endsection

@section('content')
@php
    $totalUsers = (int) $stats['total_users'];
    $creators = (int) $stats['total_creators'];
    $campaigns = (int) $stats['total_campaigns'];
    $revenue = (float) $stats['total_revenue'];
    $creatorShare = $totalUsers ? round($creators / $totalUsers * 100) : 0;

    $spark = function (array $values, string $variant = '') {
        $max = max($values) ?: 1;
        $count = count($values);
        $step = $count > 1 ? 100 / ($count - 1) : 100;
        $points = [];
        foreach ($values as $i => $v) {
            $x = round($i * $step, 1);
            $y = round(26 - ($v / $max) * 22, 1);
            $points[] = $x . ',' . $y;
        }

        return '<svg class="spark ' . $variant . '" viewBox="0 0 100 28" preserveAspectRatio="none" aria-hidden="true">'
            . '<polyline points="' . implode(' ', $points) . '" />'
            . '</svg>';
    };

    $months = $trends['labels'];
    $newUsers = (int) end($trends['users']);
    $newCampaigns = (int) end($trends['campaigns']);
    $newFees = (float) end($trends['fees']);
@endphp

<div class="page-head">
    <div>
        <h2>Platform overview</h2>
        <p>{{ number_format($totalUsers) }} users · {{ number_format($creators) }} creators · {{ number_format($campaigns) }} campaigns</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="{{ route('admin.users') }}" class="btn btn-outline">Manage users</a>
        <a href="{{ route('admin.reports') }}" class="btn btn-primary">View reports</a>
        <a href="{{ route('admin.payouts') }}" class="btn btn-outline">Payouts</a>
    </div>
</div>

<div class="stats">
    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Total users</span>
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 5.5a3 3 0 0 1 0 5.9"/><path d="M18 20a5 5 0 0 0-2-4"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ number_format($totalUsers) }}</div>
        <div class="stat-note">{{ $creatorShare }}% are creators</div>
        {!! $spark($trends['users']) !!}
        <div class="spark-months">
            @foreach($months as $month)<span>{{ $month }}</span>@endforeach
        </div>
        <div class="stat-note" style="margin-top:6px">+{{ number_format($newUsers) }} joined this month</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Creators</span>
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.4 5.8 6.1 2.5-6.1 2.5L12 20l-2.4-6.2L3.5 11.3l6.1-2.5z"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ number_format($creators) }}</div>
        <div class="stat-note">{{ number_format(max($totalUsers - $creators, 0)) }} brands &amp; admins</div>
        <div class="share"><span style="width:{{ $creatorShare }}%"></span></div>
        <div class="stat-note" style="margin-top:6px">{{ $creatorShare }}% of all accounts</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Campaigns</span>
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg>
            </span>
        </div>
        <div class="stat-value">{{ number_format($campaigns) }}</div>
        <div class="stat-note">All-time posted</div>
        {!! $spark($trends['campaigns'], 'spark--pink') !!}
        <div class="spark-months">
            @foreach($months as $month)<span>{{ $month }}</span>@endforeach
        </div>
        <div class="stat-note" style="margin-top:6px">+{{ number_format($newCampaigns) }} posted this month</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <span class="stat-label">Platform revenue</span>
            <span class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 4h9"/><path d="M7 9h9"/><path d="M15 4c0 5-3 5-8 5l7 11"/></svg>
            </span>
        </div>
        <div class="stat-value">₹{{ number_format($revenue) }}</div>
        <div class="stat-note">Fees on released payments</div>
        {!! $spark($trends['fees'], 'spark--green') !!}
        <div class="spark-months">
            @foreach($months as $month)<span>{{ $month }}</span>@endforeach
        </div>
        <div class="stat-note" style="margin-top:6px">₹{{ inr_short($newFees) }} this month</div>
    </div>
</div>

<div class="layout-side">
    <div class="panel">
        <div class="panel-head">
            <h3>Recent users</h3>
            <a href="{{ route('admin.users') }}" class="btn btn-outline btn-sm">Manage users</a>
        </div>
        <div class="table-wrap">
                            <table class="dash-table">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Craft</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($recentUsers as $u)
                    <tr>
                        <td>
                            <div class="who">
                                <span class="who-initial">{{ mb_substr($u->name, 0, 1) }}</span>
                                <span class="who-name">{{ $u->name }}</span>
                            </div>
                        </td>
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
        <div class="panel-footer">
            <a href="{{ route('admin.users') }}" class="btn btn-outline btn-sm">View all users</a>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><h3>Quick links</h3></div>
        <div class="panel-body quick-grid" style="grid-template-columns:1fr">
            <a href="{{ route('admin.reports') }}" class="quick-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15l4-5 3 3 5-7"/></svg>
                </span>
                <span>
                    <span class="quick-title" style="display:block">Platform report</span>
                    <span class="quick-sub">Revenue, escrow, payouts and kaam health</span>
                </span>
            </a>
            <a href="{{ route('admin.payouts') }}" class="quick-card">
                <span class="stat-icon stat-icon--green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M2 10h20"/></svg>
                </span>
                <span>
                    <span class="quick-title" style="display:block">Payouts</span>
                    <span class="quick-sub">Release escrow and pay withdrawals</span>
                </span>
            </a>
            <a href="{{ route('admin.settings') }}" class="quick-card">
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a7.5 7.5 0 0 0 .1-1 7.5 7.5 0 0 0-.1-1l2-1.5-2-3.5-2.4 1a7.5 7.5 0 0 0-1.7-1L15 4h-6l-.3 2.5a7.5 7.5 0 0 0-1.7 1l-2.4-1-2 3.5L4.6 13a7.5 7.5 0 0 0 0 2l-2 1.5 2 3.5 2.4-1a7.5 7.5 0 0 0 1.7 1L9 22h6l.3-2.5a7.5 7.5 0 0 0 1.7-1l2.4 1 2-3.5z"/></svg>
                </span>
                <span>
                    <span class="quick-title" style="display:block">Platform settings</span>
                    <span class="quick-sub">Fee visibility</span>
                </span>
            </a>
        </div>
    </div>
</div>
@endsection
