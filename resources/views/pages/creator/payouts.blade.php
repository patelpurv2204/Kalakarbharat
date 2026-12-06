@extends('layouts.dashboard')
@section('title', 'Payouts — KalakarBharat')
@section('page-title', 'Payouts')

@section('content')
@php
    $isUpi = old('payout_method', $user->payout_method) === 'upi';
    $method = old('payout_method', $user->payout_method ?: 'upi');
@endphp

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

{{-- 1. Where the money should go ------------------------------------------- --}}
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <h3 class="card-title">Payout details</h3>
        @if($hasDetails && $user->hasVerifiedPayoutDetails())
            <span class="badge badge-success">Verified</span>
        @elseif($hasDetails)
            <span class="badge badge-warning">Awaiting verification</span>
        @else
            <span class="badge badge-warning">Required before withdrawing</span>
        @endif
    </div>

    <p style="font-size:0.85rem;color:var(--ink-soft);margin:0 0 16px;line-height:1.6">
        The platform sends your withdrawn money to the UPI ID or bank account saved here.
        @if($payoutSummary)
            Currently paying to <strong>{{ $payoutSummary }}</strong>.
        @endif
    </p>

    @if($hasDetails && ! $user->hasVerifiedPayoutDetails())
        <div style="padding:12px 14px;border-radius:10px;background:rgba(245,158,11,0.08);color:#b45309;font-size:0.8rem;margin-bottom:14px">
            The platform is checking these details before the first transfer. You can still request a withdrawal meanwhile.
        </div>
    @endif

    <form method="POST" action="{{ route('creator.payouts.method') }}" id="payoutMethodForm">
        @csrf

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
            <label style="display:flex;align-items:center;gap:8px;padding:10px 16px;border:1.5px solid var(--line);border-radius:12px;font-size:0.85rem;font-weight:600;cursor:pointer;background:var(--paper-2)">
                <input type="radio" name="payout_method" value="upi" {{ $method === 'upi' ? 'checked' : '' }} style="accent-color:var(--violet)" onchange="kbPayoutMethod()">
                UPI
            </label>
            <label style="display:flex;align-items:center;gap:8px;padding:10px 16px;border:1.5px solid var(--line);border-radius:12px;font-size:0.85rem;font-weight:600;cursor:pointer;background:var(--paper-2)">
                <input type="radio" name="payout_method" value="bank" {{ $method === 'bank' ? 'checked' : '' }} style="accent-color:var(--violet)" onchange="kbPayoutMethod()">
                Bank account
            </label>
        </div>

        <div id="kbUpiFields" style="margin-bottom:16px;{{ $method === 'upi' ? '' : 'display:none' }}">
            <label for="payout_upi" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">UPI ID</label>
            <input type="text" id="payout_upi" name="payout_upi" value="{{ old('payout_upi', $user->payout_upi) }}"
                placeholder="yourname@okhdfcbank" maxlength="120"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        <div id="kbBankFields" style="margin-bottom:16px;{{ $method === 'bank' ? '' : 'display:none' }}">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">
                <div>
                    <label for="payout_account_name" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Account holder name</label>
                    <input type="text" id="payout_account_name" name="payout_account_name" value="{{ old('payout_account_name', $user->payout_account_name) }}"
                        maxlength="120" style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
                </div>
                <div>
                    <label for="payout_account_number" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Account number</label>
                    <input type="text" id="payout_account_number" name="payout_account_number" value="{{ old('payout_account_number', $user->payout_account_number) }}"
                        maxlength="18" inputmode="numeric"
                        style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
                </div>
                <div>
                    <label for="payout_ifsc" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">IFSC code</label>
                    <input type="text" id="payout_ifsc" name="payout_ifsc" value="{{ old('payout_ifsc', $user->payout_ifsc) }}"
                        maxlength="11" placeholder="HDFC0001234" style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem;text-transform:uppercase">
                </div>
            </div>
        </div>

        <div style="margin-bottom:16px">
            <label for="pan" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">PAN (optional, for TDS)</label>
            <input type="text" id="pan" name="pan" value="{{ old('pan', $user->pan) }}"
                maxlength="10" placeholder="ABCDE1234F" style="width:100%;max-width:260px;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem;text-transform:uppercase">
            <p style="font-size:0.74rem;color:var(--ink-soft);margin:6px 0 0">Encrypted at rest. Only the platform's payments team can see it.</p>
        </div>

        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px;font-size:0.8rem;color:var(--ink-soft)">
            <span>KYC status:</span>
            <span class="badge badge-{{ $user->kycBadge() }}">{{ $user->kycStatusLabel() }}</span>
            @if($user->kyc_note)
                <span>· {{ $user->kyc_note }}</span>
            @endif
        </div>

        <button type="submit" class="btn btn-outline">Save payout details</button>
    </form>
</div>

{{-- 2. Request a withdrawal ------------------------------------------------ --}}
<div class="card" style="max-width:640px;margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Request a withdrawal</h3></div>

    <p style="font-size:0.85rem;color:var(--ink-soft);margin:0 0 16px;line-height:1.6">
        Only money the platform has <strong>released</strong> to you can be withdrawn. The minimum withdrawal is
        <strong>₹{{ number_format($minimum) }}</strong> — smaller balances stay in your wallet until you earn more.
    </p>

    @if($openRequest)
        <div style="padding:16px;border-radius:12px;background:rgba(108,60,233,0.08);color:var(--violet);font-size:0.85rem;margin-bottom:14px">
            ₹{{ number_format((float) $openRequest->amount) }} is already
            {{ $openRequest->status === 'pending' ? 'waiting for review' : 'approved and being transferred' }}.
            You can request again once it is paid or cancelled.
        </div>
        @if($openRequest->status === 'pending')
            <form method="POST" action="{{ route('creator.payouts.cancel', $openRequest) }}">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Cancel this request</button>
            </form>
        @endif
    @elseif(! $hasDetails)
        <div style="padding:16px;border-radius:12px;background:rgba(245,158,11,0.08);color:#b45309;font-size:0.85rem">
            Add your UPI ID or bank account above first — the platform needs somewhere to send the money.
        </div>
    @elseif($balance >= $minimum)
        <form method="POST" action="{{ route('creator.payouts.store') }}">
            @csrf
            <div style="margin-bottom:14px">
                <label for="amount" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Amount (₹)</label>
                <input type="number" id="amount" name="amount" min="{{ $minimum }}" max="{{ $balance }}" step="1"
                    value="{{ old('amount', floor($balance)) }}" required
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
                <p style="font-size:0.72rem;color:var(--ink-soft);margin-top:4px">Available: ₹{{ number_format($balance) }} · sent to {{ $payoutSummary }}</p>
            </div>

            <div style="margin-bottom:18px">
                <label for="note" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Note for the platform (optional)</label>
                <input type="text" id="note" name="note" value="{{ old('note') }}" maxlength="255"
                    placeholder="Anything the finance team should know"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">Request withdrawal →</button>
        </form>
    @else
        <div style="padding:16px;border-radius:12px;background:rgba(245,158,11,0.08);color:#b45309;font-size:0.85rem">
            You currently have ₹{{ number_format($balance) }} available. Finish a kaam and get paid to reach the
            ₹{{ number_format($minimum) }} withdrawal minimum.
        </div>
    @endif
</div>

{{-- 3. History ------------------------------------------------------------- --}}
<div class="card">
    <div class="card-header"><h3 class="card-title">Your withdrawal requests</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Requested</th><th>Amount</th><th>TDS</th><th>Net paid</th><th>Status</th><th>Paid to</th><th>Reference / note</th><th>Processed</th><th></th></tr></thead>
            <tbody>
            @forelse($requests as $payout)
                <tr>
                    <td style="font-size:0.82rem">{{ $payout->created_at->format('M d, Y') }}</td>
                    <td style="font-weight:600">₹{{ number_format((float) $payout->amount) }}</td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)">{{ (float) $payout->tds_amount > 0 ? '− ₹' . number_format((float) $payout->tds_amount) : '—' }}</td>
                    <td style="font-weight:600">{{ $payout->status === 'paid' ? '₹' . number_format($payout->paidNet()) : '—' }}</td>
                    <td><span class="badge badge-{{ $payout->statusBadge() }}">{{ $payout->statusLabel() }}</span></td>
                    <td style="font-size:0.78rem;color:var(--ink-soft)">{{ $payout->payout_details ?: '—' }}</td>
                    <td style="font-size:0.78rem;color:var(--ink-soft)">
                        {{ $payout->reference ?: ($payout->admin_note ?: '—') }}
                        @if($payout->reference && $payout->admin_note)
                            <div style="font-size:0.72rem">{{ $payout->admin_note }}</div>
                        @endif
                    </td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)">{{ $payout->processed_at?->format('M d, Y') ?? '—' }}</td>
                    <td>
                        @if($payout->status === 'paid')
                            <a href="{{ route('creator.payouts.receipt', $payout) }}" class="btn btn-outline btn-sm" style="text-decoration:none">Receipt</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;color:var(--ink-soft);padding:32px">No withdrawal requests yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function kbPayoutMethod() {
        var method = document.querySelector('input[name="payout_method"]:checked');
        var upi = document.getElementById('kbUpiFields');
        var bank = document.getElementById('kbBankFields');
        if (!method) return;
        upi.style.display = method.value === 'upi' ? '' : 'none';
        bank.style.display = method.value === 'bank' ? '' : 'none';
    }
</script>
@endsection
