@extends('layouts.dashboard')
@section('title', 'Payments — KalakarBharat')
@section('page-title', $user->isBrand() ? 'Spendings' : ($user->isAdmin() ? 'Platform Payments' : 'Payments'))
@section('content')
<div class="grid-3 stagger" style="margin-bottom:24px">
    <div class="card stat-card"><div class="stat-value" style="color:var(--success)">₹{{ number_format($total / 1000, 1) }}L</div><div class="stat-label">{{ $user->isBrand() ? 'Total Spent' : 'Total Earned' }}</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--violet)">₹{{ number_format($escrow / 1000, 1) }}L</div><div class="stat-label">In Escrow</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--pink)">₹{{ number_format($pending / 1000, 1) }}L</div><div class="stat-label">Pending Release</div></div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">How Escrow Works</h3></div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;text-align:center">
        <div style="padding:16px"><div style="font-size:1.5rem;margin-bottom:8px">1️⃣</div><p style="font-weight:600;font-size:0.85rem;margin-bottom:4px">Startup Funds</p><p style="font-size:0.72rem;color:var(--ink-soft)">Payment held in escrow</p></div>
        <div style="padding:16px"><div style="font-size:1.5rem;margin-bottom:8px">2️⃣</div><p style="font-weight:600;font-size:0.85rem;margin-bottom:4px">Work Happens</p><p style="font-size:0.72rem;color:var(--ink-soft)">Creator delivers milestones</p></div>
        <div style="padding:16px"><div style="font-size:1.5rem;margin-bottom:8px">3️⃣</div><p style="font-weight:600;font-size:0.85rem;margin-bottom:4px">Review & Approve</p><p style="font-size:0.72rem;color:var(--ink-soft)">Startup approves work</p></div>
        <div style="padding:16px;background:rgba(34,197,94,0.06);border-radius:12px"><div style="font-size:1.5rem;margin-bottom:8px">4️⃣</div><p style="font-weight:600;font-size:0.85rem;margin-bottom:4px;color:var(--success)">Paid Out</p><p style="font-size:0.72rem;color:var(--ink-soft)">Funds released to creator</p></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Transaction History</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Campaign</th><th>Amount</th><th>Fee</th><th>@if($user->isCreator()) Net @else Status @endif</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($payments as $p)
            <tr>
                <td><strong>{{ $p->campaign->title ?? 'N/A' }}</strong></td>
                <td style="font-weight:600">₹{{ number_format($p->amount) }}</td>
                <td style="color:var(--ink-soft)">₹{{ number_format($p->fee) }}</td>
                @if($user->isCreator())
                    <td style="font-weight:700;color:var(--success)">₹{{ number_format($p->net) }}</td>
                @endif
                <td><span class="badge badge-{{ $p->status === 'released' ? 'success' : 'warning' }}">{{ $p->status }}</span></td>
                <td style="font-size:0.82rem">{{ $p->paid_at ?? 'Pending' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:32px">No transactions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection