@extends('layouts.dashboard')
@section('title', 'Reports — KalakarBharat')
@section('page-title', 'Reports')

@section('content')
<div class="page-head">
    <div>
        <h2>Reports</h2>
        <p>Revenue and payouts across the platform.</p>
    </div>
</div>

<div class="stats">
    <div class="stat"><div class="stat-label">Total users</div><div class="stat-value">{{ $stats['total_users'] }}</div></div>
    <div class="stat"><div class="stat-label">Campaigns</div><div class="stat-value">{{ $stats['total_campaigns'] }}</div></div>
    <div class="stat"><div class="stat-label">Revenue (fees)</div><div class="stat-value">₹{{ number_format($stats['total_revenue']) }}</div></div>
    <div class="stat"><div class="stat-label">Total payouts</div><div class="stat-value">₹{{ number_format($stats['total_payouts']) }}</div></div>
</div>

<div class="panel">
    <div class="panel-head"><h3>Monthly revenue</h3></div>
    @php $max = $monthlyRevenue->max('total') ?: 1; @endphp
    @forelse($monthlyRevenue as $m)
        <div class="bar-row">
            <span style="font-weight:600">{{ date('M', mktime(0, 0, 0, $m->month, 1)) }}</span>
            <div class="progress"><span style="width:{{ min($m->total / $max * 100, 100) }}%"></span></div>
            <span style="font-weight:600">₹{{ number_format($m->total) }}</span>
        </div>
    @empty
        <div class="empty"><h3>No revenue yet</h3><p>Fees from released payments will show here.</p></div>
    @endforelse
</div>
@endsection
