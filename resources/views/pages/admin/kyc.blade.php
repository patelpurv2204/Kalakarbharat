@extends('layouts.dashboard')
@section('title', 'KYC Review — KalakarBharat')
@section('page-title', 'KYC Review')

@section('content')
<div class="page-head" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:18px">
    <div>
        <h2 style="margin:0">Creator payout details</h2>
        <p class="muted" style="margin:4px 0 0;font-size:0.85rem">Check the bank/UPI destination and PAN before the first transfer.</p>
    </div>
    <div style="display:flex;gap:6px;flex-wrap:wrap">
        @foreach(['submitted' => 'Awaiting review', 'verified' => 'Verified', 'rejected' => 'Rejected', 'all' => 'All'] as $key => $label)
            <a href="{{ route('admin.kyc', ['status' => $key]) }}"
               class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline' }}" style="text-decoration:none">
                {{ $label }} ({{ $counts[$key] }})
            </a>
        @endforeach
    </div>
</div>

<div class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Creator</th>
                    <th>Payout destination</th>
                    <th>PAN</th>
                    <th>KYC</th>
                    <th>Decision</th>
                </tr>
            </thead>
            <tbody>
            @forelse($creators as $creator)
                <tr>
                    <td>
                        <a href="{{ route('admin.users.show', $creator) }}" style="font-weight:600;color:inherit;text-decoration:none">{{ $creator->name }}</a>
                        <div class="muted" style="font-size:0.76rem">{{ $creator->email }}</div>
                    </td>
                    <td>
                        @include('pages.admin.partials.payout-destination', ['fields' => $creator->payoutDetailFields(), 'kycStatus' => null])
                    </td>
                    <td style="font-family:var(--font-mono,monospace);font-size:0.8rem">{{ $creator->pan ?: '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $creator->kycBadge() }}">{{ $creator->kycStatusLabel() }}</span>
                        @if($creator->kyc_reviewed_at)
                            <div class="muted" style="font-size:0.7rem;margin-top:3px">
                                {{ $creator->kyc_reviewed_at->format('M d, Y') }}@if($creator->kycReviewedBy) · {{ $creator->kycReviewedBy->name }}@endif
                            </div>
                        @endif
                        @if($creator->kyc_note)
                            <div class="muted" style="font-size:0.72rem;margin-top:3px">{{ $creator->kyc_note }}</div>
                        @endif
                    </td>
                    <td style="min-width:250px">
                        <form method="POST" action="{{ route('admin.kyc.update', $creator) }}" style="display:flex;flex-direction:column;gap:6px">
                            @csrf
                            <input type="text" name="note" maxlength="500" placeholder="Note to the creator (optional)"
                                value="{{ old('note') }}"
                                style="padding:7px 10px;border-radius:8px;border:1px solid var(--line);background:var(--paper-2);font-size:0.78rem">
                            <div style="display:flex;gap:6px">
                                <button type="submit" name="status" value="verified" class="btn btn-primary btn-sm" style="padding:6px 10px;font-size:0.74rem">Verify</button>
                                <button type="submit" name="status" value="rejected" class="btn btn-outline btn-sm" style="padding:6px 10px;font-size:0.74rem;color:var(--danger)">Reject</button>
                            </div>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:28px;color:var(--ink-soft)">
                        No creator payout details in this view.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($creators->hasPages())
        <div class="panel-footer">{{ $creators->links('pagination::default') }}</div>
    @endif
</div>
@endsection
