@extends('layouts.dashboard')
@section('title', 'Payouts — KalakarBharat')
@section('page-title', 'Escrow Payouts')
@section('content')
<p style="color:var(--ink-soft);margin-bottom:20px">The platform holds every brand's payment until the work is approved, then releases it to the creator.</p>

@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="padding:12px 16px;border-radius:12px;background:rgba(255,77,148,0.08);color:var(--pink);font-size:0.85rem;margin-bottom:20px">{{ $errors->first() }}</div>
@endif

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Ready to Release ({{ $queued->count() }})</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kaam</th><th>Brand</th><th>Creator</th><th>Held</th><th>Creator Gets</th><th>Approved</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($queued as $p)
            <tr>
                <td><strong>{{ $p->campaign->title ?? 'N/A' }}</strong></td>
                <td>{{ $p->brand->name ?? '—' }}</td>
                <td>{{ $p->creator->name ?? '—' }}</td>
                <td>₹{{ number_format($p->amount) }}</td>
                <td style="font-weight:700;color:var(--success)">₹{{ number_format($p->net) }}</td>
                <td style="font-size:0.82rem">{{ $p->release_requested_at?->format('M d, Y') }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.payments.release', $p) }}" onsubmit="return confirm('Release ₹{{ number_format($p->net) }} to {{ $p->creator->name ?? 'the creator' }}?')">
                        @csrf
                        <button type="submit" class="btn btn-sm" style="background:#22c55e;color:#fff;border:none;padding:6px 14px;border-radius:8px;font-weight:600;font-size:0.78rem;cursor:pointer">Release ₹{{ number_format($p->net) }}</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:28px">Nothing waiting for release.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Held in Escrow ({{ $held->count() }})</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kaam</th><th>Brand</th><th>Creator</th><th>Amount</th><th>Funded</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($held as $p)
            <tr>
                <td><strong>{{ $p->campaign->title ?? 'N/A' }}</strong></td>
                <td>{{ $p->brand->name ?? '—' }}</td>
                <td>{{ $p->creator->name ?? 'Not assigned' }}</td>
                <td>₹{{ number_format($p->amount) }}</td>
                <td style="font-size:0.82rem">{{ $p->paid_at?->format('M d, Y') ?? 'Unpaid order' }}</td>
                <td><span class="badge badge-warning">Awaiting brand approval</span></td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:28px">No money held right now.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Recently Released</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kaam</th><th>Creator</th><th>Net Paid</th><th>Fee</th><th>Released</th><th>By</th></tr></thead>
            <tbody>
            @forelse($released as $p)
            <tr>
                <td><strong>{{ $p->campaign->title ?? 'N/A' }}</strong></td>
                <td>{{ $p->creator->name ?? '—' }}</td>
                <td style="font-weight:700;color:var(--success)">₹{{ number_format($p->net) }}</td>
                <td style="color:var(--ink-soft)">₹{{ number_format($p->fee) }}</td>
                <td style="font-size:0.82rem">{{ $p->released_at?->format('M d, Y') ?? '—' }}</td>
                <td style="font-size:0.82rem">{{ $p->releasedBy->name ?? 'Platform' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:28px">No payouts yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
