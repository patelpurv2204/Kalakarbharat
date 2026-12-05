@extends('layouts.dashboard')
@php $heading = $user->isBrand() ? 'Spendings' : ($user->isAdmin() ? 'Platform Payments' : 'Payments'); @endphp
@section('title', $heading . ' — KalakarBharat')
@section('page-title', $heading)

@section('content')
@php
    $totalLabel = $user->isAdmin() ? 'Platform fees earned' : ($user->isBrand() ? 'Total spent' : 'Total earned');
@endphp

<div class="page-head">
    <div>
        <h2>{{ $heading }}</h2>
        <p>All payments are held safely in escrow until work is approved.</p>
    </div>
</div>

<div class="stats">
    <div class="stat"><div class="stat-label">{{ $totalLabel }}</div><div class="stat-value">₹{{ number_format($total) }}</div></div>
    <div class="stat"><div class="stat-label">In escrow</div><div class="stat-value">₹{{ number_format($escrow) }}</div></div>
    <div class="stat"><div class="stat-label">Pending release</div><div class="stat-value">₹{{ number_format($pending) }}</div></div>
</div>

<div class="panel">
    <div class="panel-head"><h3>Transactions</h3></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Campaign</th>
                    <th class="num">Amount</th>
                    <th class="num">Fee</th>
                    @if($user->isCreator())<th class="num">You get</th>@endif
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($payments as $p)
                <tr>
                    <td><strong>{{ $p->campaign->title ?? 'N/A' }}</strong></td>
                    <td class="num">₹{{ number_format($p->amount) }}</td>
                    <td class="num muted">₹{{ number_format($p->fee) }}</td>
                    @if($user->isCreator())<td class="num"><strong>₹{{ number_format($p->net) }}</strong></td>@endif
                    <td><x-status :value="$p->status" /></td>
                    <td class="muted">{{ $p->paid_at ? \Illuminate\Support\Carbon::parse($p->paid_at)->format('M d, Y') : '—' }}</td>
                    <td class="num">
                        @if(in_array($p->status, ['escrow', 'released'], true))
                            <a href="{{ route('payments.invoice', $p) }}" class="btn btn-outline btn-sm" style="text-decoration:none">Invoice</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $user->isCreator() ? 7 : 6 }}" class="table-empty">No transactions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h3>How escrow works</h3></div>
    <div class="panel-body">
        <div class="steps">
            <div class="step"><strong>Startup funds</strong><span>Payment is held in escrow.</span></div>
            <div class="step"><strong>Work happens</strong><span>Creator delivers milestones.</span></div>
            <div class="step"><strong>Review &amp; approve</strong><span>Startup approves the work.</span></div>
            <div class="step"><strong>Paid out</strong><span>Funds are released to the creator.</span></div>
        </div>
    </div>
</div>
@endsection
