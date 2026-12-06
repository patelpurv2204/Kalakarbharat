@extends('layouts.dashboard')
@section('title', 'Payouts — KalakarBharat')
@section('page-title', 'Payouts')

@section('head')
<style>
    .po-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 22px; }
    .po-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 15px; }
    .po-value { font-family: var(--font-display); font-size: 1.12rem; font-weight: 700; line-height: 1.1; }
    .po-label { font-size: 0.7rem; color: var(--ink-soft); margin-top: 2px; }
    @media (max-width: 900px) { .po-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .pay-to { margin: 0; display: grid; gap: 3px; min-width: 186px; font-size: 0.78rem; line-height: 1.4; }
    .pay-to-row { display: grid; grid-template-columns: 92px minmax(0, 1fr); gap: 8px; align-items: baseline; }
    .pay-to-row dt { color: var(--ink-soft); font-size: 0.72rem; font-weight: 400; white-space: nowrap; }
    .pay-to-row dd { margin: 0; font-weight: 600; overflow-wrap: anywhere; }
    .pay-to-empty { color: var(--ink-soft); font-size: 0.78rem; }
    .po-money { font-weight: 700; white-space: nowrap; }
    .po-sub { font-size: 0.72rem; color: var(--ink-soft); margin-top: 2px; white-space: nowrap; }
    .po-cell { vertical-align: top; }
    .po-date { font-size: 0.78rem; color: var(--ink-soft); white-space: nowrap; }
    .card table td, .card table th { vertical-align: top; }
</style>
@endsection

@section('content')
@php
    $rupees = fn ($n) => '₹' . number_format((float) $n, 2);
@endphp

<div class="page-head">
    <div>
        <h2>Payouts &amp; withdrawals</h2>
        <p>
            Release brand-approved escrow, then verify, approve and pay creator withdrawals.
            TDS collected this year: <strong>{{ $rupees($stats['tds_collected']) }}</strong>.
        </p>
    </div>
    <a href="{{ route('admin.reports') }}" class="btn btn-outline">Money report</a>
</div>

<div class="po-tiles">
    <div class="po-tile">
        <div class="po-value" style="color:var(--violet)">{{ $rupees($stats['awaiting_release_amount']) }}</div>
        <div class="po-label">Ready to release ({{ $stats['awaiting_release_count'] }})</div>
    </div>
    <div class="po-tile">
        <div class="po-value" style="color:var(--warning)">{{ $rupees($stats['pending_amount']) }}</div>
        <div class="po-label">Withdrawals waiting ({{ $stats['pending_count'] }})</div>
    </div>
    <div class="po-tile">
        <div class="po-value" style="color:var(--pink)">{{ $rupees($stats['approved_amount']) }}</div>
        <div class="po-label">Approved, not paid ({{ $stats['approved_count'] }})</div>
    </div>
    <div class="po-tile">
        <div class="po-value" style="color:var(--success)">{{ $rupees($stats['paid_amount']) }}</div>
        <div class="po-label">Withdrawals paid ({{ $stats['paid_count'] }})</div>
    </div>
</div>

{{-- 0. Destination verification -------------------------------------------- --}}
@if($pendingVerification->isNotEmpty())
    <div class="card" style="margin-bottom:24px">
        <div class="card-header">
            <h3 class="card-title">Payout details to verify ({{ $pendingVerification->count() }})</h3>
        </div>
        <p style="font-size:0.82rem;color:var(--ink-soft);margin:0 0 14px;line-height:1.6">
            Check these UPI IDs / bank accounts (a ₹1 test transfer or your bank portal) before the first payout.
        </p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Creator</th><th>Saved destination</th><th>Saved on</th><th>Action</th></tr></thead>
                <tbody>
                @foreach($pendingVerification as $creator)
                    <tr>
                        <td>
                            <a href="{{ route('admin.users.show', $creator) }}" style="font-weight:600;color:var(--violet);text-decoration:none">{{ $creator->name }}</a>
                            <p style="margin:2px 0 0;font-size:0.72rem;color:var(--ink-soft)">{{ $creator->email }}</p>
                        </td>
                        <td>@include('pages.admin.partials.payout-destination', ['fields' => $creator->payoutDetailFields(), 'empty' => '—'])</td>
                        <td style="font-size:0.78rem">{{ $creator->updated_at->format('M d, Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.verify-payout', $creator) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-sm">Mark verified</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- 1. Escrow release ------------------------------------------------------ --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <h3 class="card-title">Release to creators ({{ $awaitingRelease->count() }})</h3>
        <span style="font-size:0.78rem;color:var(--ink-soft)">{{ $rupees($stats['escrow_held']) }} held in escrow overall</span>
    </div>
    <p style="font-size:0.82rem;color:var(--ink-soft);margin:0 0 14px;line-height:1.6">
        A brand has approved this work. <strong>Pay from fund</strong> pays the creator directly from the platform fund; <strong>Release</strong> moves the net amount into the creator's withdrawable balance. Both mark the kaam complete.
    </p>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kaam</th><th>Creator</th><th>Brand</th><th>Creator receives</th><th>Approved</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($awaitingRelease as $payment)
                <tr>
                    <td>
                        <a href="{{ route('campaigns.show', $payment->campaign_id) }}" style="font-weight:600;color:var(--violet);text-decoration:none">
                            {{ $payment->campaign->title ?? 'Kaam #' . $payment->campaign_id }}
                        </a>
                        <p style="margin:2px 0 0;font-size:0.72rem;color:var(--ink-soft)">Amount {{ $rupees($payment->amount) }} · Fee {{ $rupees($payment->fee) }}</p>
                    </td>
                    <td style="font-size:0.82rem">
                        @if($payment->creator)
                            <a href="{{ route('admin.users.show', $payment->creator_id) }}" style="color:var(--violet);text-decoration:none">{{ $payment->creator->name }}</a>
                            <div style="margin-top:4px">
                                @include('pages.admin.partials.payout-destination', ['fields' => $payment->creator->payoutDetailFields()])
                            </div>
                        @else — @endif
                    </td>
                    <td style="font-size:0.82rem;color:var(--ink-soft)">{{ $payment->brand->name ?? '—' }}</td>
                    <td style="font-weight:700">{{ $rupees($payment->net) }}</td>
                    <td style="font-size:0.78rem">{{ $payment->release_requested_at?->format('M d, Y') ?? '—' }}</td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <form method="POST" action="{{ route('admin.payments.pay-creator', $payment) }}">
                                @csrf
                                <input type="text" name="admin_note" placeholder="Platform note (optional)" maxlength="255"
                                    style="padding:8px 10px;border-radius:8px;border:1px solid var(--line);background:var(--paper-2);font-size:0.78rem">
                                <button type="submit" class="btn btn-primary btn-sm" style="background:var(--violet);border:none">Pay from fund</button>
                            </form>
                        </div>
                        <p style="margin:6px 0 0;font-size:0.72rem;color:var(--ink-soft)">The platform fund pays {{ $rupees($payment->net) }} directly to the creator.</p>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:30px">Nothing waiting to be released.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 2. Withdrawal requests ------------------------------------------------- --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Withdrawals waiting for review ({{ $pending->count() }})</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Creator</th><th>Amount</th><th>Pay to</th><th>Creator note</th><th>Requested</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($pending as $payout)
                <tr>
                    <td>
                        <a href="{{ route('admin.users.show', $payout->user_id) }}" style="font-weight:600;color:var(--violet);text-decoration:none">{{ $payout->user->name ?? 'Creator' }}</a>
                        <p style="margin:2px 0 0;font-size:0.72rem;color:var(--ink-soft)">{{ $payout->user->email ?? '' }}</p>
                    </td>
                    <td style="font-weight:700">{{ $rupees($payout->amount) }}</td>
                    <td>
                        @include('pages.admin.partials.payout-destination', ['fields' => $payout->destinationFieldsForAdmin(), 'empty' => 'No payout details', 'kycStatus' => $payout->user?->kycStatusLabel()])
                        @if($payout->user && ! $payout->user->hasVerifiedPayoutDetails())
                            <div style="margin-top:4px"><span class="badge badge-warning">Unverified</span></div>
                        @endif
                    </td>
                    <td style="font-size:0.78rem;color:var(--ink-soft)">{{ $payout->note ?: '—' }}</td>
                    <td style="font-size:0.8rem">{{ $payout->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <form method="POST" action="{{ route('admin.payout-requests.approve', $payout) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm" style="background:var(--success);border:none">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payout-requests.reject', $payout) }}" onsubmit="return confirm('Decline this withdrawal request?')">
                                @csrf
                                <input type="hidden" name="admin_note" value="Declined by the platform.">
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Decline</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:30px">No withdrawals waiting.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 3. Approved, waiting for the transfer ---------------------------------- --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Approved — ready to transfer ({{ $approved->count() }})</h3></div>
    <p style="font-size:0.82rem;color:var(--ink-soft);margin:0 0 14px">
        TDS of 10% is recorded automatically once a creator crosses ₹30,000 paid in this financial year.
    </p>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Creator</th><th>Amount</th><th>Pay to</th><th>Approved</th><th>Mark paid</th></tr></thead>
            <tbody>
            @forelse($approved as $payout)
                <tr>
                    <td>
                        <a href="{{ route('admin.users.show', $payout->user_id) }}" style="font-weight:600;color:var(--violet);text-decoration:none">{{ $payout->user->name ?? 'Creator' }}</a>
                    </td>
                    <td style="font-weight:700">{{ $rupees($payout->amount) }}</td>
                    <td>@include('pages.admin.partials.payout-destination', ['fields' => $payout->destinationFieldsForAdmin(), 'empty' => '—', 'kycStatus' => $payout->user?->kycStatusLabel()])</td>
                    <td style="font-size:0.8rem">{{ $payout->processed_at?->format('M d, Y') ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.payout-requests.paid', $payout) }}" style="display:flex;gap:6px;flex-wrap:wrap">
                            @csrf
                            <input type="text" name="reference" placeholder="UTR / reference" maxlength="120"
                                style="padding:8px 10px;border-radius:8px;border:1px solid var(--line);background:var(--paper-2);font-size:0.78rem">
                            <button type="submit" class="btn btn-primary btn-sm" style="background:var(--violet);border:none">Mark paid</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:30px">Nothing approved yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 4. Settled history ----------------------------------------------------- --}}
<div class="card">
    <div class="card-header"><h3 class="card-title">Settled withdrawals</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Creator</th><th>Paid to</th><th>Amount</th><th>Reference / note</th><th>Processed</th></tr></thead>
            <tbody>
            @forelse($history as $payout)
                <tr>
                    <td class="po-cell">
                        <a href="{{ route('admin.users.show', $payout->user_id) }}" style="color:var(--violet);text-decoration:none;font-weight:600">{{ $payout->user->name ?? 'Creator' }}</a>
                        <div style="margin-top:3px"><span class="badge badge-{{ $payout->statusBadge() }}">{{ $payout->statusLabel() }}</span></div>
                    </td>
                    <td class="po-cell">@include('pages.admin.partials.payout-destination', ['fields' => $payout->destinationFieldsForAdmin(), 'empty' => '—', 'kycStatus' => $payout->user?->kycStatusLabel()])</td>
                    <td class="po-cell">
                        <div class="po-money">{{ $payout->status === 'paid' ? $rupees($payout->paidNet()) : $rupees($payout->amount) }}</div>
                        <div class="po-sub">
                            @if((float) $payout->tds_amount > 0)
                                Gross {{ $rupees($payout->amount) }} · TDS − {{ $rupees($payout->tds_amount) }}
                            @else
                                No TDS
                            @endif
                        </div>
                    </td>
                    <td class="po-cell">
                        <div style="font-size:0.78rem">{{ $payout->reference ?: '—' }}</div>
                        @if($payout->admin_note)
                            <div class="po-sub" style="white-space:normal">{{ $payout->admin_note }}</div>
                        @endif
                    </td>
                    <td class="po-cell">
                        <div style="font-size:0.78rem">{{ $payout->processedBy->name ?? '—' }}</div>
                        <div class="po-date">{{ $payout->processed_at?->format('M d, Y') ?? $payout->updated_at->format('M d, Y') }}</div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:30px">No settled withdrawals yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
