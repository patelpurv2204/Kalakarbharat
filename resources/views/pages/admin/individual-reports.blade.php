@extends('layouts.dashboard')
@section('title', 'Individual Reports — KalakarBharat')
@section('page-title', 'Individual Reports')

@section('head')
<style>
    .ir-hero { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 20px 22px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .ir-hi { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; margin: 0 0 3px; }
    .ir-sub { font-size: 0.83rem; color: var(--ink-soft); margin: 0; max-width: 620px; }

    .ir-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 18px; }
    .ir-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 15px; }
    .ir-value { font-family: var(--font-display); font-size: 1.12rem; font-weight: 700; line-height: 1.1; }
    .ir-label { font-size: 0.7rem; color: var(--ink-soft); margin-top: 2px; }

    .ir-caption { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--ink-soft); margin: 0 0 8px; }
    .ir-row { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 16px; margin-bottom: 8px; }
    .ir-main { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .ir-who { display: flex; align-items: center; gap: 10px; min-width: 220px; }
    .ir-avatar { width: 34px; height: 34px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .ir-initial { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; color: #fff; font-weight: 700; font-size: 0.8rem; flex-shrink: 0; }
    .ir-name { font-weight: 600; color: var(--violet); text-decoration: none; font-size: 0.9rem; }
    .ir-email { font-size: 0.72rem; color: var(--ink-soft); }
    .ir-tags { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; font-size: 0.75rem; color: var(--ink-soft); }
    .ir-nums { display: flex; flex-wrap: wrap; gap: 4px 16px; font-size: 0.76rem; color: var(--ink-soft); margin-top: 9px; }
    .ir-nums strong { color: var(--ink); font-weight: 600; }

    @media (max-width: 900px) {
        .ir-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>
@endsection

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:16px">{{ session('success') }}</div>
@endif

<div class="ir-hero">
    <div>
        <h2 class="ir-hi">One report per person</h2>
        <p class="ir-sub">Open anyone to see their money moved, kaam posted or secured, applications, milestones, deliveries, reviews and payout requests.</p>
    </div>
    <a href="{{ route('admin.reports') }}" class="btn btn-ghost btn-sm" style="text-decoration:none">← Back to Reports</a>
</div>

<div class="ir-tiles">
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--violet)">{{ $totals['users'] }}</div>
        <div class="ir-label">Users</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--violet)">{{ $totals['creators'] }}</div>
        <div class="ir-label">Creators</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--pink)">{{ $totals['brands'] }}</div>
        <div class="ir-label">Brands</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--success)">₹{{ inr_short($totals['earningsReleased']) }}</div>
        <div class="ir-label">Earnings released (all users)</div>
    </div>
</div>

<div class="ir-tiles">
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--violet)">₹{{ inr_short($totals['escrow']) }}</div>
        <div class="ir-label">In escrow (all users)</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--danger)">₹{{ inr_short($totals['refunded']) }}</div>
        <div class="ir-label">Refunded (all users)</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--warning)">₹{{ inr_short($totals['payoutPending']) }}</div>
        <div class="ir-label">Payouts pending (all users)</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--ink-soft)">{{ $users->count() }}</div>
        <div class="ir-label">Reports</div>
    </div>
</div>

<p class="ir-caption">All users</p>
@foreach($users as $u)
<div class="ir-row">
    <div class="ir-main">
        <div class="ir-who">
            @if($u['avatar'])
                <img src="{{ asset('storage/' . $u['avatar']) }}" alt="" class="ir-avatar">
            @else
                <div class="ir-initial" style="background:linear-gradient(135deg,{{ $u['avatarColor1'] }},{{ $u['avatarColor2'] }})">{{ mb_substr($u['name'], 0, 1) }}</div>
            @endif
            <div>
                <a href="{{ route('admin.reports.user', $u['id']) }}" class="ir-name">{{ $u['name'] }}</a>
                <div class="ir-email">{{ $u['email'] }}</div>
            </div>
        </div>
        <div class="ir-tags">
            <span class="badge badge-{{ $u['role'] === 'admin' ? 'danger' : ($u['role'] === 'brand' ? 'pink' : 'violet') }}">{{ ucfirst($u['role']) }}</span>
            @if($u['adminRole'])
                <span class="badge badge-violet">{{ $u['adminRole'] }}</span>
            @endif
            <span>{{ $u['role'] === 'brand' ? ($u['company'] ?? '—') : ucfirst($u['craft'] ?? '—') }}</span>
            <span>Joined {{ $u['joined'] }}</span>
        </div>
        <a href="{{ route('admin.reports.user', $u['id']) }}" class="btn btn-ghost btn-sm" style="text-decoration:none">View report</a>
    </div>
    <div class="ir-nums">
        <span>Campaigns <strong>{{ $u['campaignsPosted'] }}</strong> ({{ $u['campaignsFunded'] }} funded)</span>
        <span>Secured <strong>{{ $u['secured'] }}</strong></span>
        <span>Released <strong style="color:var(--success)">₹{{ number_format($u['earnedReleased']) }}</strong></span>
        <span>Escrow <strong style="color:var(--violet)">₹{{ number_format($u['earnedEscrow']) }}</strong></span>
        <span>Refunded <strong style="color:var(--danger)">₹{{ number_format($u['refunded']) }}</strong></span>
        <span>Payout pending <strong style="color:var(--warning)">₹{{ number_format($u['payoutPending']) }}</strong></span>
    </div>
</div>
@endforeach
@endsection
