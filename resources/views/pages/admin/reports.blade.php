@extends('layouts.dashboard')
@section('title', 'Reports — KalakarBharat')
@section('page-title', 'Reports')
@section('content')
<div class="grid-4 stagger" style="margin-bottom:24px">
    <div class="card stat-card"><div class="stat-value" style="color:var(--violet)">{{ $stats['total_users'] }}</div><div class="stat-label">Total Users</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--pink)">{{ $stats['total_campaigns'] }}</div><div class="stat-label">Campaigns</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--success)">₹{{ number_format($stats['total_revenue'] / 1000, 1) }}L</div><div class="stat-label">Revenue (fees)</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--lime)">₹{{ number_format($stats['total_payouts'] / 1000, 1) }}L</div><div class="stat-label">Total Payouts</div></div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Monthly Revenue</h3></div>
    @if($monthlyRevenue->count())
        @foreach($monthlyRevenue as $m)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--line)">
            <span style="font-weight:600;min-width:60px">{{ date('M', mktime(0,0,0,$m->month)) }}</span>
            <div style="flex:1;height:8px;background:var(--line);border-radius:4px;overflow:hidden">
                <div style="height:100%;width:{{ min($m->total / ($monthlyRevenue->max('total') ?: 1) * 100, 100) }}%;background:var(--violet);border-radius:4px"></div>
            </div>
            <span style="font-weight:700;color:var(--violet)">₹{{ number_format($m->total) }}</span>
        </div>
        @endforeach
    @else
        <p style="color:var(--ink-soft);padding:20px 0;text-align:center">No revenue data yet.</p>
    @endif
</div>
@endsection