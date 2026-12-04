@extends('layouts.dashboard')
@section('title', 'Payout Requests — KalakarBharat')
@section('page-title', 'Payout Requests')

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px">{{ $errors->first() }}</div>
@endif

<p style="color:var(--ink-soft);font-size:0.85rem;margin:0 0 20px">
    Creators can withdraw released earnings once their wallet reaches ₹1,000. Approve the request, transfer the money, then mark it paid.
</p>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Waiting for Review ({{ $pending->count() }})</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Creator</th><th>Amount</th><th>Payment Details</th><th>Requested</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($pending as $payout)
                <tr>
                    <td>
                        <a href="{{ route('admin.users.show', $payout->user_id) }}" style="font-weight:600;color:var(--violet);text-decoration:none">{{ $payout->user->name ?? 'Creator' }}</a>
                        <p style="margin:2px 0 0;font-size:0.72rem;color:var(--ink-soft)">{{ $payout->user->email ?? '' }}</p>
                    </td>
                    <td style="font-weight:700">₹{{ number_format((float) $payout->amount) }}</td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)">{{ $payout->note ?: '—' }}</td>
                    <td style="font-size:0.8rem">{{ $payout->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <form method="POST" action="{{ route('admin.payout-requests.approve', $payout) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm" style="background:var(--success);border:none">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payout-requests.reject', $payout) }}" onsubmit="return confirm('Decline this payout request?')">
                                @csrf
                                <input type="hidden" name="admin_note" value="Declined by the platform.">
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Decline</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:32px">No payout requests waiting.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Approved — Ready to Transfer ({{ $approved->count() }})</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Creator</th><th>Amount</th><th>Approved</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($approved as $payout)
                <tr>
                    <td>
                        <a href="{{ route('admin.users.show', $payout->user_id) }}" style="font-weight:600;color:var(--violet);text-decoration:none">{{ $payout->user->name ?? 'Creator' }}</a>
                    </td>
                    <td style="font-weight:700">₹{{ number_format((float) $payout->amount) }}</td>
                    <td style="font-size:0.8rem">{{ $payout->processed_at?->format('M d, Y') ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.payout-requests.paid', $payout) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm" style="background:var(--violet);border:none">Mark Paid</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:32px">Nothing approved yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">History</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Creator</th><th>Amount</th><th>Status</th><th>Note</th><th>Processed By</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($history as $payout)
                <tr>
                    <td><a href="{{ route('admin.users.show', $payout->user_id) }}" style="color:var(--violet);text-decoration:none">{{ $payout->user->name ?? 'Creator' }}</a></td>
                    <td>₹{{ number_format((float) $payout->amount) }}</td>
                    <td><span class="badge badge-{{ $payout->status === 'paid' ? 'success' : 'danger' }}">{{ $payout->statusLabel() }}</span></td>
                    <td style="font-size:0.78rem;color:var(--ink-soft)">{{ $payout->admin_note ?: '—' }}</td>
                    <td style="font-size:0.78rem;color:var(--ink-soft)">{{ $payout->processedBy->name ?? '—' }}</td>
                    <td style="font-size:0.78rem">{{ $payout->processed_at?->format('M d, Y') ?? $payout->updated_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:32px">No settled payouts yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
