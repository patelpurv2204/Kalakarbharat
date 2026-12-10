@extends('layouts.dashboard')
@section('title', $campaign->title . ' — KalakarBharat')
@section('page-title', 'Campaign Details')

@section('head')
<style>
    /* Full-width brief on top, then a wide activity column and a narrow action column. */
    .cd-grid { display: grid; grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr); gap: 0 24px; align-items: start; }
    .cd-grid > .cd-wide { grid-column: 1 / -1; }
    .cd-grid > div > .panel:last-child { margin-bottom: 0; }
    .cd-summary { max-width: 78ch; }

    .cd-note { font-size: 0.82rem; color: var(--ink-soft); margin: 0 0 12px; line-height: 1.55; }
    .cd-state { font-size: 0.82rem; padding: 10px 12px; border-radius: 10px; margin-bottom: 12px; line-height: 1.55; }
    .cd-state-green { background: rgba(34,197,94,0.1); color: #16a34a; }
    .cd-state-amber { background: rgba(245,158,11,0.12); color: #b45309; }

    .cd-update { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--line); }
    .cd-update:last-child { border-bottom: none; padding-bottom: 0; }
    .cd-update:first-child { padding-top: 0; }
    .cd-update-icon { width: 30px; height: 30px; border-radius: 9px; display: grid; place-items: center; background: var(--paper-2); font-size: 0.9rem; flex-shrink: 0; }
    .cd-update-main { min-width: 0; flex: 1; }
    .cd-update-title { font-size: 0.86rem; font-weight: 600; color: var(--ink); overflow-wrap: anywhere; }
    .cd-update-body { font-size: 0.78rem; color: var(--ink-soft); margin: 3px 0 0; line-height: 1.45; overflow-wrap: anywhere; }
    .cd-update-time { font-size: 0.7rem; color: var(--ink-soft); }
    .cd-update-link { display: inline-block; margin-top: 4px; font-size: 0.75rem; font-weight: 600; color: var(--violet); text-decoration: none; }
    .cd-update-link:hover { text-decoration: underline; }

    .cd-ms-row { display: flex; align-items: center; gap: 8px; padding: 8px 0; border-bottom: 1px dashed var(--line); font-size: 0.8rem; }
    .cd-ms-row:last-child { border-bottom: none; }
    .cd-ms-row .cd-ms-title { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cd-ms-badge { padding: 2px 8px; border-radius: 7px; font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; white-space: nowrap; }
    .cd-ms-badge.pending { background: rgba(107,114,128,0.12); color: #6b7280; }
    .cd-ms-badge.in-progress { background: rgba(108,60,233,0.12); color: var(--violet); }
    .cd-ms-badge.submitted { background: rgba(245,158,11,0.14); color: #b45309; }
    .cd-ms-badge.approved { background: rgba(34,197,94,0.12); color: #16a34a; }
    .cd-ms-badge.revision { background: rgba(239,68,68,0.12); color: #dc2626; }

    @media (max-width: 1024px) {
        .cd-grid { grid-template-columns: 1fr; }
        .cd-grid > .cd-wide { grid-column: auto; }
    }
</style>
@endsection

@section('content')
<a href="{{ $user->isBrand() ? route('brand.campaigns') : route('campaigns.index') }}" class="back-link">← Back to campaigns</a>

<div class="cd-grid">
    {{-- The brief, full width so the page never starts with a tall empty column. --}}
    <div class="panel cd-wide">
        <div class="panel-body">
            <div class="tags" style="margin-bottom:12px">
                <span class="badge badge-accent">{{ ucfirst($campaign->craft) }}</span>
                <x-status :value="$campaign->status" />
            </div>
            <h2 style="font-size:1.4rem;margin-bottom:8px">{{ $campaign->title }}</h2>
            <p class="muted cd-summary" style="white-space:pre-line">{{ $campaign->description }}</p>

            @if($campaign->deliverables)
                <h4 class="section-label">Deliverables</h4>
                <ul class="bullets">
                    @foreach($campaign->deliverables as $d)<li>{{ $d }}</li>@endforeach
                </ul>
            @endif

            @if($campaign->tags)
                <h4 class="section-label">Skills required</h4>
                <div class="tags">
                    @foreach($campaign->tags as $t)<span class="tag">{{ $t }}</span>@endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="cd-main">
        @if($isOwner)
            {{-- Everything that happened on this kaam, newest first. --}}
            <div class="panel">
                <div class="panel-head"><h3>Campaign updates</h3></div>
                <div class="panel-body">
                    @forelse($updates as $update)
                        <div class="cd-update">
                            <span class="cd-update-icon">{{ $update['icon'] }}</span>
                            <div class="cd-update-main">
                                <div class="cd-update-title">{{ $update['title'] }}</div>
                                @if($update['body'])
                                    <p class="cd-update-body">{{ $update['body'] }}</p>
                                @endif
                                <span class="cd-update-time">{{ $update['at']->diffForHumans() }} · {{ $update['at']->format('M d, h:i A') }}</span>
                                @if($update['url'] ?? null)
                                    <a class="cd-update-link" href="{{ $update['url'] }}" target="_blank" rel="noopener">Open file ↗</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="cd-note" style="margin:0">Nothing has happened on this kaam yet.</p>
                    @endforelse
                </div>
            </div>
        @endif

        <div class="panel">
            <div class="panel-body">
                <div class="stat-label">Project budget</div>
                <div class="stat-value" style="margin-bottom:16px">₹{{ number_format($campaign->budget) }}</div>
                <dl class="details">
                    <div><dt>Deadline</dt><dd>{{ $campaign->deadline->format('M d, Y') }}</dd></div>
                    <div><dt>Applicants</dt><dd>{{ $campaign->applicants_count }}</dd></div>
                    <div><dt>Status</dt><dd style="text-transform:capitalize">{{ str_replace('-', ' ', $campaign->status) }}</dd></div>
                    <div><dt>Payment</dt><dd>
                        @if($payment?->status === 'released')
                            Released to creator
                        @elseif($payment?->isAwaitingRelease())
                            Approved — awaiting release
                        @elseif($payment?->status === 'escrow')
                            ₹{{ number_format((float) $payment->amount) }} in escrow
                        @else
                            Not funded
                        @endif
                    </dd></div>
                </dl>
            </div>
            @if($user->isCreator())
                <div class="panel-footer">
                    @if($hasApplied)
                        <div class="badge badge-green" style="display:flex;justify-content:center;padding:10px">✓ You've applied</div>
                    @else
                        <form method="POST" action="{{ route('campaigns.apply', $campaign) }}" class="form" style="gap:10px;padding:8px 0">
                            @csrf
                            <div class="field">
                                <label for="proposed_budget">Your proposed budget (₹)</label>
                                <input type="number" id="proposed_budget" name="proposed_budget" placeholder="{{ (int) $campaign->budget }}">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Apply for this kaam</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="cd-side">
        @if($isOwner)
            {{-- Sign off on the finished work — this is what queues the payout. --}}
            <div class="panel" id="finished-work">
                <div class="panel-head"><h3>Finished work</h3></div>
                <div class="panel-body">
                    @if(! $campaign->isFunded())
                        <p class="cd-note">Fund this kaam to publish it and start hiring creators.</p>
                        <a href="{{ route('payments.order', $campaign) }}" class="btn btn-primary btn-block">Fund this kaam</a>
                    @elseif(! $acceptedCreatorId)
                        <p class="cd-note">Hire a creator from your applicants — their milestones and uploads will show up here.</p>
                        <a href="{{ route('brand.applicants') }}" class="btn btn-outline btn-block">Review applicants</a>
                    @elseif($campaign->isWorkApproved())
                        @if($payment?->status === 'released')
                            <div class="cd-state cd-state-green">✅ Payment released to {{ $creatorName }}. This kaam is complete.</div>
                        @else
                            <div class="cd-state cd-state-green">✅ Work approved. ₹{{ number_format((float) $payment?->net) }} is with the platform, waiting to be released to {{ $creatorName }}.</div>
                        @endif
                        <a href="{{ route('brand.milestones', $campaign) }}" class="btn btn-outline btn-block">View milestones</a>
                    @elseif($topUpDue > 0)
                        <div class="cd-state cd-state-amber">₹{{ number_format($topUpDue) }} of the agreed rate is still unpaid. Pay it before approving the finished work.</div>
                        <a href="{{ route('payments.topup', $campaign) }}" class="btn btn-primary btn-block">Pay remaining ₹{{ number_format($topUpDue) }}</a>
                    @else
                        <p class="cd-note">
                            Review the milestones and uploaded files. Approving tells the platform to release
                            ₹{{ number_format((float) $payment?->net) }} to {{ $creatorName }} — this cannot be undone.
                        </p>
                        <form method="POST" action="{{ route('brand.campaigns.approve-work', $campaign) }}"
                              onsubmit="return confirm('Approve the finished work and release payment to {{ $creatorName }}?')">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-block">👍 Approve finished work</button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Milestone checklist at a glance. --}}
            <div class="panel">
                <div class="panel-head">
                    <h3>Milestones</h3>
                    <a href="{{ route('brand.milestones', $campaign) }}" class="btn btn-outline btn-sm">Manage</a>
                </div>
                <div class="panel-body">
                    @php $approvedMilestones = $milestones->where('status', 'approved')->count(); @endphp
                    <p class="cd-note">
                        {{ $approvedMilestones }}/{{ $milestones->count() }} approved
                        @if($milestones->count())
                            · {{ (int) round($approvedMilestones / $milestones->count() * 100) }}% complete
                        @endif
                    </p>
                    @forelse($milestones as $milestone)
                        <div class="cd-ms-row">
                            <span class="cd-ms-title">{{ $milestone->title }}</span>
                            <span class="cd-ms-badge {{ $milestone->status }}">{{ str_replace('-', ' ', $milestone->status) }}</span>
                        </div>
                    @empty
                        <p class="cd-note" style="margin:0">No milestones yet — add a delivery checklist so the creator knows what to submit.</p>
                    @endforelse
                </div>
            </div>
        @endif

        <div class="panel">
            <div class="panel-head"><h3>About the startup</h3></div>
            <div class="list-row">
                <x-avatar :user="$campaign->brand" size="md" />
                <div class="list-main">
                    <div class="list-title">{{ $campaign->brand->name ?? 'Startup' }}</div>
                    <div class="list-sub">Startup</div>
                </div>
            </div>
        </div>

        @if($canMessage)
            <div class="panel">
                <div class="panel-body">
                    <form method="POST" action="{{ route('messages.start', $user->isBrand() ? $acceptedCreatorId : $campaign->brand_id) }}">
                        @csrf
                        <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                        <button type="submit" class="btn btn-outline btn-block">
                            💬 Message {{ $user->isBrand() ? 'the creator' : ($campaign->brand->name ?? 'the startup') }}
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
