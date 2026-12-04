@extends('layouts.dashboard')
@section('title', 'Payouts — KalakarBharat')
@section('page-title', 'Payouts')

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px">{{ $errors->first() }}</div>
@endif

<div class="grid-3 stagger" style="margin-bottom:24px">
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--success)">₹{{ inr_short($released) }}</div>
        <div class="stat-label">Total Released</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--violet)">₹{{ inr_short($balance) }}</div>
        <div class="stat-label">Available to Withdraw</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--pink)">₹{{ inr_short($reserved) }}</div>
        <div class="stat-label">Requested / Paid Out</div>
    </div>
</div>

<div class="card" style="max-width:640px;margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Request a Payout</h3></div>

    <p style="font-size:0.85rem;color:var(--ink-soft);margin:0 0 16px;line-height:1.6">
        Only money the platform has <strong>released</strong> to you can be withdrawn. The minimum withdrawal is
        <strong>₹{{ number_format($minimum) }}</strong> — smaller balances stay in your wallet until you earn more.
    </p>

    @if($balance >= $minimum)
        <form method="POST" action="{{ route('creator.payouts.store') }}">
            @csrf
            <div style="margin-bottom:14px">
                <label for="amount" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Amount (₹)</label>
                <input type="number" id="amount" name="amount" min="{{ $minimum }}" max="{{ $balance }}" step="1"
                    value="{{ old('amount', floor($balance)) }}" required
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
                <p style="font-size:0.72rem;color:var(--ink-soft);margin-top:4px">Available: ₹{{ number_format($balance) }}</p>
            </div>

            <div style="margin-bottom:18px">
                <label for="note" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Payment details (optional)</label>
                <input type="text" id="note" name="note" value="{{ old('note') }}" maxlength="255"
                    placeholder="UPI ID or bank account note for the platform"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">Request Payout →</button>
        </form>
    @else
        <div style="padding:16px;border-radius:12px;background:rgba(245,158,11,0.08);color:#b45309;font-size:0.85rem">
            You currently have ₹{{ number_format($balance) }} available. Finish a kaam and get paid to reach the
            ₹{{ number_format($minimum) }} withdrawal minimum.
        </div>
    @endif
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Your Payout Requests</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Requested</th><th>Amount</th><th>Status</th><th>Platform Note</th><th>Processed</th></tr></thead>
            <tbody>
            @forelse($requests as $payout)
                <tr>
                    <td style="font-size:0.82rem">{{ $payout->created_at->format('M d, Y') }}</td>
                    <td style="font-weight:600">₹{{ number_format((float) $payout->amount) }}</td>
                    <td>
                        <span class="badge badge-{{ $payout->status === 'paid' ? 'success' : ($payout->status === 'rejected' ? 'danger' : ($payout->status === 'approved' ? 'violet' : 'warning')) }}">
                            {{ $payout->statusLabel() }}
                        </span>
                    </td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)">{{ $payout->admin_note ?: '—' }}</td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)">{{ $payout->processed_at?->format('M d, Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:32px">No payout requests yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
