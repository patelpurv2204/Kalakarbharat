@extends('layouts.dashboard')
@section('title', $user->name . ' — KalakarBharat')
@section('page-title', 'User Details')

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif

<div class="card" style="margin-bottom:24px">
    <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap">
        <div style="width:72px;height:72px;border-radius:18px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,{{ $user->avatar_color_1 }},{{ $user->avatar_color_2 }});display:grid;place-items:center">
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover">
            @else
                <span style="font-family:var(--font-display);font-weight:800;font-size:1.4rem;color:#fff">{{ $user->getAvatarInitial() }}</span>
            @endif
        </div>
        <div style="flex:1;min-width:220px">
            <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.2rem;margin:0 0 4px">{{ $user->name }}</h2>
            <p style="font-size:0.85rem;color:var(--ink-soft);margin:0">{{ $user->email }} · {{ $user->phone ?: 'No phone' }}</p>
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px">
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
        <a href="{{ route('admin.users') }}" class="btn btn-ghost btn-sm" style="text-decoration:none">← All Users</a>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-top:22px;padding-top:18px;border-top:1px solid var(--line);font-size:0.82rem">
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Joined</p><p style="font-weight:600;margin:0">{{ $user->created_at->format('M d, Y') }}</p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Craft</p><p style="font-weight:600;margin:0">{{ $user->craft ? ucfirst(str_replace('-', ' ', $user->craft)) : '—' }}</p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Company</p><p style="font-weight:600;margin:0">{{ $user->company_name ?: '—' }}{{ $user->company_stage ? ' · ' . ucfirst($user->company_stage) : '' }}</p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Location</p><p style="font-weight:600;margin:0">{{ $user->location ?: '—' }}{{ $user->pincode ? ' · ' . $user->pincode : '' }}</p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Last Seen</p><p style="font-weight:600;margin:0">{{ $user->last_seen_at?->diffForHumans() ?? 'Never' }}</p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Kaam Completed</p><p style="font-weight:600;margin:0">{{ $user->kaam_count }}</p></div>
    </div>

    @if($user->bio)
        <p style="font-size:0.86rem;color:var(--ink-soft);line-height:1.6;margin:16px 0 0">{{ $user->bio }}</p>
    @endif

    @if($user->socialAccounts())
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;padding-top:14px;border-top:1px solid var(--line)">
            <span style="font-size:0.76rem;color:var(--ink-soft);align-self:center">Social:</span>
            @foreach($user->socialAccounts() as $platform => $url)
                <a href="{{ $url }}" target="_blank" rel="noopener" class="tag tag-active" style="text-decoration:none">{{ ucfirst($platform) }}</a>
            @endforeach
        </div>
    @endif
</div>

<div class="grid-4 stagger" style="margin-bottom:24px">
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--success)">₹{{ inr_short($totals['released_to_creator']) }}</div>
        <div class="stat-label">Released to Creator</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--violet)">₹{{ inr_short($totals['brand_funded_escrow']) }}</div>
        <div class="stat-label">Brand-Funded Escrow</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--amber)">₹{{ inr_short($totals['awaiting_release']) }}</div>
        <div class="stat-label">Awaiting Admin Release</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--warning)">₹{{ inr_short($totals['payout_pending']) }}</div>
        <div class="stat-label">Payouts Pending</div>
    </div>
</div>

<div class="grid-4 stagger" style="margin-bottom:24px;border-top:1px solid var(--line)">
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--pink)">₹{{ inr_short($totals['spent']) }}</div>
        <div class="stat-label">Total Funded (Brand Spend)</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--ink-soft)">₹{{ inr_short($totals['released_fee']) }}</div>
        <div class="stat-label">Platform Fee (Released)</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--lime)">₹{{ inr_short($user->isBrand() ? $totals['withdrawn'] : $totals['earned_released']) }}</div>
        <div class="stat-label">{{ $user->isBrand() ? 'Withdrawals Paid' : 'Earned Released' }}</div>
    </div>
</div>

@if($user->isBrand())
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <h3 class="card-title">Posted Kaam ({{ $campaigns->count() }})</h3>
        <span style="font-size:0.8rem;color:var(--ink-soft)">Total budget ₹{{ number_format($totals['posted_budget']) }}</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Craft</th><th>Budget</th><th>Deadline</th><th>Applicants</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($campaigns as $c)
                <tr>
                    <td><a href="{{ route('campaigns.show', $c) }}" style="font-weight:600;color:var(--violet);text-decoration:none">{{ $c->title }}</a></td>
                    <td>{{ ucfirst(str_replace('-', ' ', $c->craft)) }}</td>
                    <td>₹{{ number_format((float) $c->budget) }}</td>
                    <td><x-deadline-badge :campaign="$c" /></td>
                    <td>{{ $c->applications_count }}</td>
                    <td><span class="badge badge-{{ $c->status === 'completed' ? 'success' : ($c->status === 'open' ? 'violet' : 'warning') }}">{{ $c->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:28px">No campaigns posted.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

@if($user->isCreator())
<div class="grid-2" style="margin-bottom:24px">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Applications ({{ $applications->where('status', '!=', 'accepted')->count() }})</h3></div>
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
                    <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:28px">No applications.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Secured Work ({{ $applications->where('status', 'accepted')->count() }})</h3></div>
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
                    <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:28px">No work secured yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Milestones ({{ $milestones->count() }})</h3></div>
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
                <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:28px">No milestones.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($deliveries->count())
        <div style="padding:16px 0 0;border-top:1px solid var(--line);margin-top:8px">
            <p style="font-size:0.82rem;font-weight:600;margin:0 0 10px">Uploaded Work ({{ $deliveries->count() }})</p>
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

<div class="grid-2" style="margin-bottom:24px">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Creator Earnings ({{ $creatorPayments->count() }})</h3></div>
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
                        <td style="font-size:0.8rem">{{ $p->releasedBy?->name ?? ($p->status === 'released' ? '—' : '—') }}</td>
                        <td style="font-size:0.8rem">{{ $p->paid_at?->format('M d, Y') ?? $p->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center;color:var(--ink-soft);padding:28px">No creator payments.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Brand Spend ({{ $brandPayments->count() }})</h3></div>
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
                    <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:28px">No brand spend.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($user->isCreator())
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <h3 class="card-title">Payout destination</h3>
        @if($user->hasVerifiedPayoutDetails())
            <span class="badge badge-success">Verified</span>
        @elseif($user->hasPayoutDetails())
            <span class="badge badge-warning">Awaiting verification</span>
        @else
            <span class="badge badge-danger">Not added yet</span>
        @endif
    </div>

    @if($user->hasPayoutDetails())
        <p style="font-size:0.8rem;color:var(--ink-soft);margin:0 0 14px">
            Full details for the transfer. The creator edits these from their own Payouts page.
        </p>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;font-size:0.82rem">
            @foreach($user->payoutDetailFields() as $label => $value)
                <div>
                    <p style="color:var(--ink-soft);margin:0 0 2px">{{ $label }}</p>
                    <p style="font-weight:600;margin:0;word-break:break-all">{{ $value }}</p>
                </div>
            @endforeach
            <div>
                <p style="color:var(--ink-soft);margin:0 0 2px">Verified on</p>
                <p style="font-weight:600;margin:0">{{ $user->payout_verified_at?->format('M d, Y') ?? '—' }}</p>
            </div>
            <div>
                <p style="color:var(--ink-soft);margin:0 0 2px">Verified by</p>
                <p style="font-weight:600;margin:0">{{ $user->payoutVerifiedBy?->name ?? '—' }}</p>
            </div>
        </div>
        @if(! $user->hasVerifiedPayoutDetails())
            <form method="POST" action="{{ route('admin.users.verify-payout', $user) }}" style="margin-top:16px">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm">Mark details verified</button>
            </form>
        @endif
    @else
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:0">
            This creator has not saved a UPI ID or bank account yet, so there is nowhere to send money.
        </p>
    @endif
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Payout Requests</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Requested</th><th>Amount</th><th>Status</th><th>Paid to (full)</th><th>Reference / note</th><th>Processed</th></tr></thead>
            <tbody>
            @forelse($payoutRequests as $payout)
                <tr>
                    <td style="font-size:0.8rem">{{ $payout->created_at->format('M d, Y') }}</td>
                    <td style="font-weight:600">₹{{ number_format((float) $payout->amount) }}</td>
                    <td><span class="badge badge-{{ $payout->statusBadge() }}">{{ $payout->statusLabel() }}</span></td>
                    <td style="font-size:0.78rem;color:var(--ink-soft)">
                        {{ $payout->destinationForAdmin() ?: '—' }}
                        @if($payout->payout_details && $payout->payout_details !== $payout->destinationForAdmin())
                            <div style="font-size:0.7rem;margin-top:2px">Requested with {{ $payout->payout_details }}</div>
                        @endif
                    </td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)">{{ $payout->reference ?: ($payout->admin_note ?: '—') }}</td>
                    <td style="font-size:0.8rem">{{ $payout->processed_at?->format('M d, Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:28px">No payout requests.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Reviews Received ({{ $reviews->count() }})</h3></div>
    @forelse($reviews as $review)
        <div style="padding:12px 0;border-bottom:1px solid var(--line)">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div>
                    <p style="font-weight:600;font-size:0.88rem;margin:0">{{ $review->brand->name ?? 'Brand' }} · {{ $review->campaign->title ?? 'Kaam' }}</p>
                    <p style="font-size:0.72rem;color:var(--ink-soft);margin:2px 0 0">{{ $review->created_at->format('M d, Y') }}</p>
                </div>
                <p style="margin:0;color:#f59e0b;letter-spacing:2px">{{ str_repeat('★', (int) $review->rating) }}</p>
            </div>
            @if($review->comment)<p style="font-size:0.84rem;color:var(--ink-soft);margin:6px 0 0">{{ $review->comment }}</p>@endif
        </div>
    @empty
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:14px 0 0">No reviews yet.</p>
    @endforelse
</div>
@endif

@if($user->isBrand() && $reviewsWritten->count())
<div class="card" style="margin-top:24px">
    <div class="card-header"><h3 class="card-title">Reviews Written ({{ $reviewsWritten->count() }})</h3></div>
    @foreach($reviewsWritten as $review)
        <div style="padding:12px 0;border-bottom:1px solid var(--line)">
            <p style="font-weight:600;font-size:0.88rem;margin:0">{{ $review->creator->name ?? 'Creator' }} · {{ str_repeat('★', (int) $review->rating) }}</p>
            @if($review->comment)<p style="font-size:0.84rem;color:var(--ink-soft);margin:6px 0 0">{{ $review->comment }}</p>@endif
        </div>
    @endforeach
</div>
@endif
@endsection
