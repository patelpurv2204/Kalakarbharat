@extends('layouts.dashboard')
@section('title', $campaign->title . ' — KalakarBharat')
@section('page-title', 'Campaign Details')

@section('content')
<a href="{{ $user->isBrand() ? route('brand.campaigns') : route('campaigns.index') }}" class="back-link">← Back to campaigns</a>

<div class="layout-side">
    <div class="panel">
        <div class="panel-body">
            <div class="tags" style="margin-bottom:12px">
                <span class="badge badge-accent">{{ ucfirst($campaign->craft) }}</span>
                <x-status :value="$campaign->status" />
            </div>
            <h2 style="font-size:1.4rem;margin-bottom:8px">{{ $campaign->title }}</h2>
            <p class="muted" style="white-space:pre-line">{{ $campaign->description }}</p>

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

    <div>
        <div class="panel">
            <div class="panel-body">
                <div class="stat-label">Project budget</div>
                <div class="stat-value" style="margin-bottom:16px">₹{{ number_format($campaign->budget) }}</div>
                <dl class="details">
                    <div><dt>Deadline</dt><dd>{{ $campaign->deadline->format('M d, Y') }}</dd></div>
                    <div><dt>Applicants</dt><dd>{{ $campaign->applicants_count }}</dd></div>
                    <div><dt>Status</dt><dd style="text-transform:capitalize">{{ str_replace('-', ' ', $campaign->status) }}</dd></div>
                    <div><dt>Payment</dt><dd>Escrow protected</dd></div>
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
    </div>
</div>
@endsection
