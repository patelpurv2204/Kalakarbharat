@extends('layouts.dashboard')
@section('title', $user->name . ' — Individual Report')
@section('page-title', 'Individual Report')

@section('head')
<style>
    .irp-hero { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 18px 20px; margin-bottom: 12px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
    .irp-avatar { width: 56px; height: 56px; border-radius: 16px; overflow: hidden; flex-shrink: 0; display: grid; place-items: center; }
    .irp-who { flex: 1; min-width: 220px; }
    .irp-name { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; margin: 0 0 2px; }
    .irp-meta { font-size: 0.8rem; color: var(--ink-soft); margin: 0 0 6px; }
    .irp-tags { display: flex; gap: 6px; flex-wrap: wrap; }
    .irp-actions { display: flex; gap: 8px; flex-wrap: wrap; }

    .irp-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 10px; }
    .irp-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 15px; }
    .irp-value { font-family: var(--font-display); font-size: 1.12rem; font-weight: 700; line-height: 1.1; }
    .irp-label { font-size: 0.7rem; color: var(--ink-soft); margin-top: 2px; }

    .irp-line { display: flex; flex-wrap: wrap; gap: 8px 18px; padding: 12px 16px; background: var(--paper); border: 1px solid var(--line); border-radius: 14px; font-size: 0.8rem; color: var(--ink-soft); margin-bottom: 18px; }
    .irp-line strong { color: var(--ink); font-family: var(--font-display); font-size: 0.9rem; }

    .irp-caption { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--ink-soft); margin: 0 0 8px; }
    .irp-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px; }
    .irp-card { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 18px 20px; margin-bottom: 12px; }
    .irp-2 .irp-card { margin-bottom: 0; }
    .irp-card-head { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; margin-bottom: 10px; flex-wrap: wrap; }
    .irp-card-head h3 { font-family: var(--font-display); font-size: 0.95rem; font-weight: 700; margin: 0; }
    .irp-card-head span { font-size: 0.74rem; color: var(--ink-soft); }

    .irp-row { padding: 11px 0; border-bottom: 1px solid var(--line); }
    .irp-row:last-child { border-bottom: 0; }
    .irp-row-top { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .irp-row-title { font-weight: 600; font-size: 0.86rem; margin: 0; }
    .irp-row-sub { font-size: 0.73rem; color: var(--ink-soft); margin: 2px 0 0; }
    .irp-empty { color: var(--ink-soft); font-size: 0.83rem; padding: 18px 0; text-align: center; margin: 0; }

    @media (max-width: 900px) {
        .irp-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .irp-2 { grid-template-columns: minmax(0, 1fr); }
    }
</style>
@endsection

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:16px">{{ session('success') }}</div>
@endif

<div class="irp-hero">
    <div class="irp-avatar" style="background:linear-gradient(135deg,{{ $user->avatar_color_1 }},{{ $user->avatar_color_2 }})">
        @if($user->avatar)
            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover">
        @else
            <span style="font-family:var(--font-display);font-weight:800;font-size:1.25rem;color:#fff">{{ $user->getAvatarInitial() }}</span>
        @endif
    </div>
    <div class="irp-who">
        <h2 class="irp-name">{{ $user->name }}</h2>
        <p class="irp-meta">{{ $user->email }} · {{ $user->phone ?: 'No phone' }}</p>
        <div class="irp-tags">
            <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'brand' ? 'pink' : 'violet') }}">{{ ucfirst($user->role) }}</span>
            @if($user->isAdmin())
                <span class="badge badge-violet">{{ $user->adminRoleLabel() }}</span>
            @endif
            <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">{{ $user->is_active ? 'Active' : 'Suspended' }}</span>
            @if($user->isCreator())
                <span class="badge badge-warning">LV {{ $user->level }} · {{ $user->rating }}★</span>
            @endif
        </div>
    </div>
    <div class="irp-actions">
        <a href="{{ route('admin.reports.users') }}" class="btn btn-ghost btn-sm" style="text-decoration:none">← All Reports</a>
        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-ghost btn-sm" style="text-decoration:none">User Details</a>
    </div>
</div>

<div class="irp-tiles">
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--success)">₹{{ inr_short($totals['released_to_creator']) }}</div>
        <div class="irp-label">Released to creator</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--violet)">₹{{ inr_short($totals['brand_funded_escrow']) }}</div>
        <div class="irp-label">Brand-funded escrow</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--amber)">₹{{ inr_short($totals['awaiting_release']) }}</div>
        <div class="irp-label">Awaiting admin release</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--warning)">₹{{ inr_short($totals['payout_pending']) }}</div>
        <div class="irp-label">Payouts pending</div>
    </div>
</div>

<div class="irp-tiles">
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--pink)">₹{{ inr_short($totals['spent']) }}</div>
        <div class="irp-label">Total funded (brand spend)</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--ink-soft)">₹{{ inr_short($totals['released_fee']) }}</div>
        <div class="irp-label">Platform fee (released)</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--danger)">₹{{ inr_short($totals['refunded']) }}</div>
        <div class="irp-label">Refunded</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--lime)">₹{{ inr_short($totals['withdrawn']) }}</div>
        <div class="irp-label">Withdrawals paid</div>
    </div>
</div>

<div class="irp-line">
    <span><strong>{{ $totals['campaigns_count'] }}</strong> {{ $user->isBrand() ? 'campaigns posted' : 'active users' }}</span>
    <span><strong>{{ $totals['applications_count'] }}</strong> applications</span>
    <span><strong>{{ $totals['secured_count'] }}</strong> secured work</span>
    <span><strong>{{ $totals['milestones_count'] }}</strong> milestones</span>
    <span><strong>{{ $totals['deliveries_count'] }}</strong> deliveries</span>
    <span><strong>{{ $totals['reviews_received_count'] }}</strong> reviews received</span>
</div>

@if($user->isBrand())
<p class="irp-caption">Posted work</p>
<div class="irp-card">
    <div class="irp-card-head">
        <h3>Posted kaam ({{ $campaigns->count() }})</h3>
        <span>Total budget ₹{{ number_format($totals['posted_budget']) }}</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Craft</th><th>Budget</th><th>Deadline</th><th>Applicants</th><th>Status</th><th>Funded</th><th>Escrowed</th><th>Released</th><th>Work Approved</th></tr></thead>
            <tbody>
            @forelse($campaigns as $c)
                <tr>
                    <td><a href="{{ route('campaigns.show', $c) }}" style="font-weight:600;color:var(--violet);text-decoration:none">{{ $c->title }}</a></td>
                    <td>{{ ucfirst(str_replace('-', ' ', $c->craft)) }}</td>
                    <td>₹{{ number_format((float) $c->budget) }}</td>
                    <td><x-deadline-badge :campaign="$c" /></td>
                    <td>{{ $c->applications_count }}</td>
                    <td><span class="badge badge-{{ $c->status === 'completed' ? 'success' : ($c->status === 'open' ? 'violet' : 'warning') }}">{{ $c->status }}</span></td>
                    <td><span class="badge badge-{{ $c->isFunded() ? 'success' : 'danger' }}">{{ $c->isFunded() ? 'Funded' : 'Unfunded' }}</span></td>
                    <td style="font-weight:600;color:var(--violet)">₹{{ number_format((float) $c->escrowedAmount()) }}</td>
                    <td style="font-weight:600;color:var(--success)">₹{{ number_format((float) $c->payments()->where('status', 'released')->sum('amount')) }}</td>
                    <td><span class="badge badge-{{ $c->work_approved_at !== null ? 'success' : 'warning' }}">{{ $c->work_approved_at !== null ? 'Approved' : 'Pending' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="10" style="text-align:center;color:var(--ink-soft);padding:24px">No campaigns posted.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

@if($user->isCreator())
<p class="irp-caption">Work and milestones</p>
<div class="irp-2">
    <div class="irp-card">
        <div class="irp-card-head"><h3>Applications ({{ $applications->where('status', '!=', 'accepted')->count() }})</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Brand</th><th>Their Budget</th><th>Proposed</th><th>Deadline</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($applications->where('status', '!=', 'accepted') as $app)
                    <tr>
                        <td>{{ $app->campaign->title ?? '—' }}</td>
                        <td style="font-size:0.8rem">{{ $app->campaign->brand?->name ?? '—' }}</td>
                        <td>₹{{ number_format((float) ($app->campaign?->budget ?? 0)) }}</td>
                        <td>₹{{ $app->proposed_budget ? number_format((float) $app->proposed_budget) : '—' }}</td>
                        <td>@if($app->campaign)<x-deadline-badge :campaign="$app->campaign" />@else — @endif</td>
                        <td><span class="badge badge-{{ $app->status === 'rejected' ? 'danger' : ($app->status === 'pending' ? 'warning' : 'violet') }}">{{ $app->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:24px">No applications.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="irp-card">
        <div class="irp-card-head"><h3>Secured work ({{ $applications->where('status', 'accepted')->count() }})</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Brand</th><th>Agreed Rate</th><th>Deadline</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($applications->where('status', 'accepted') as $app)
                    <tr>
                        <td>{{ $app->campaign->title ?? '—' }}</td>
                        <td style="font-size:0.8rem">{{ $app->campaign->brand?->name ?? '—' }}</td>
                        <td style="font-weight:600">₹{{ number_format((float) ($app->campaign?->agreedAmount() ?? $app->proposed_budget ?? 0)) }}</td>
                        <td>@if($app->campaign)<x-deadline-badge :campaign="$app->campaign" />@else — @endif</td>
                        <td><span class="badge badge-success">Accepted</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:24px">No work secured yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="irp-card">
    <div class="irp-card-head"><h3>Milestones ({{ $milestones->count() }})</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Milestone</th><th>Kaam</th><th>Due</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($milestones as $ms)
                <tr>
                    <td style="font-weight:600">{{ $ms->title }}</td>
                    <td>{{ $ms->campaign->title ?? '—' }}</td>
                    <td style="font-size:0.8rem">{{ $ms->due_date?->format('M d, Y') ?? '—' }}</td>
                    <td><span class="badge badge-{{ $ms->status === 'approved' ? 'success' : ($ms->status === 'revision' ? 'danger' : 'warning') }}">{{ str_replace('-', ' ', $ms->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:24px">No milestones.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($deliveries->count())
        <div style="padding:14px 0 0;border-top:1px solid var(--line);margin-top:10px">
            <p style="font-size:0.82rem;font-weight:600;margin:0 0 10px">Uploaded work ({{ $deliveries->count() }})</p>
            <div style="display:flex;flex-direction:column;gap:8px">
                @foreach($deliveries as $dl)
                    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:10px 14px;background:var(--paper-2);border-radius:10px;font-size:0.82rem">
                        <a href="{{ asset('storage/' . $dl->file_path) }}" target="_blank" style="color:var(--violet);font-weight:600;word-break:break-all">{{ $dl->file_name }}</a>
                        <span style="color:var(--ink-soft)">{{ $dl->campaign->title ?? '—' }} · {{ $dl->created_at->format('M d, Y') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endif

<p class="irp-caption">Payments</p>
<div class="irp-2">
    <div class="irp-card">
        <div class="irp-card-head"><h3>Creator earnings ({{ $creatorPayments->count() }})</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Brand</th><th>Amount</th><th>Fee</th><th>Net</th><th>Status</th><th>Released By</th><th>Date</th></tr></thead>
                <tbody>
                @forelse($creatorPayments as $p)
                    <tr>
                        <td>{{ $p->campaign->title ?? '—' }}</td>
                        <td style="font-size:0.8rem">{{ $p->brand?->name ?? '—' }}</td>
                        <td>₹{{ number_format((float) $p->amount) }}</td>
                        <td>₹{{ number_format((float) $p->fee) }}</td>
                        <td style="font-weight:600">₹{{ number_format((float) $p->net) }}</td>
                        <td><span class="badge badge-{{ $p->status === 'released' ? 'success' : ($p->status === 'escrow' ? 'violet' : 'warning') }}">{{ $p->status }}</span></td>
                        <td style="font-size:0.8rem">{{ $p->releasedBy?->name ?? '—' }}</td>
                        <td style="font-size:0.8rem">{{ $p->paid_at?->format('M d, Y') ?? $p->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center;color:var(--ink-soft);padding:24px">No creator payments.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="irp-card">
        <div class="irp-card-head"><h3>Brand spend ({{ $brandPayments->count() }})</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Creator</th><th>Amount</th><th>Fee</th><th>Net</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                @forelse($brandPayments as $p)
                    <tr>
                        <td>{{ $p->campaign->title ?? '—' }}</td>
                        <td style="font-size:0.8rem">{{ $p->creator?->name ?? '—' }}</td>
                        <td>₹{{ number_format((float) $p->amount) }}</td>
                        <td>₹{{ number_format((float) $p->fee) }}</td>
                        <td>₹{{ number_format((float) $p->net) }}</td>
                        <td><span class="badge badge-{{ $p->status === 'released' ? 'success' : ($p->status === 'escrow' ? 'violet' : 'warning') }}">{{ $p->status }}</span></td>
                        <td style="font-size:0.8rem">{{ $p->paid_at?->format('M d, Y') ?? $p->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:24px">No brand spend.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($user->isCreator())
<div class="irp-card">
    <div class="irp-card-head"><h3>Payout requests</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Requested</th><th>Amount</th><th>Status</th><th>Platform Note</th><th>Processed</th></tr></thead>
            <tbody>
            @forelse($payoutRequests as $payout)
                <tr>
                    <td style="font-size:0.8rem">{{ $payout->created_at->format('M d, Y') }}</td>
                    <td style="font-weight:600">₹{{ number_format((float) $payout->amount) }}</td>
                    <td><span class="badge badge-{{ $payout->status === 'paid' ? 'success' : ($payout->status === 'rejected' ? 'danger' : 'warning') }}">{{ $payout->statusLabel() }}</span></td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)">{{ $payout->admin_note ?: '—' }}</td>
                    <td style="font-size:0.8rem">{{ $payout->processed_at?->format('M d, Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:24px">No payout requests.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

<p class="irp-caption">Reviews</p>
<div class="irp-card">
    <div class="irp-card-head"><h3>Reviews received ({{ $reviews->count() }})</h3></div>
    @forelse($reviews as $review)
        <div class="irp-row">
            <div class="irp-row-top">
                <div>
                    <p class="irp-row-title">{{ $review->brand?->name ?? 'Brand' }} · {{ $review->campaign?->title ?? 'Kaam' }}</p>
                    <p class="irp-row-sub">{{ $review->created_at?->format('M d, Y') }}</p>
                </div>
                <p style="margin:0;color:#f59e0b;letter-spacing:2px">{{ str_repeat('★', (int) ($review->rating ?? 0)) }}</p>
            </div>
            @if($review->comment)<p class="irp-row-sub" style="font-size:0.83rem">{{ $review->comment }}</p>@endif
        </div>
    @empty
        <p class="irp-empty">No reviews yet.</p>
    @endforelse
</div>

@if($user->isBrand() && $reviewsWritten->count())
<div class="irp-card">
    <div class="irp-card-head"><h3>Reviews written ({{ $reviewsWritten->count() }})</h3></div>
    @foreach($reviewsWritten as $review)
        <div class="irp-row">
            <p class="irp-row-title">{{ $review->creator?->name ?? 'Creator' }} · {{ str_repeat('★', (int) ($review->rating ?? 0)) }}</p>
            @if($review->comment)<p class="irp-row-sub" style="font-size:0.83rem">{{ $review->comment }}</p>@endif
        </div>
    @endforeach
</div>
@endif
@endsection
