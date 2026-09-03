@extends('layouts.dashboard')
@section('title', $campaign->title . ' — KalakarBharat')
@section('page-title', 'Campaign Details')
@section('content')
<div style="margin-bottom:24px"><a href="{{ route('campaigns.index') }}" style="font-size:0.82rem;color:var(--violet);font-weight:600;text-decoration:none">← Back to Campaigns</a></div>

@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif

<div class="grid-2" style="grid-template-columns:2fr 1fr;gap:24px">
    <div>
        <div class="card" style="margin-bottom:20px">
            <div style="display:flex;gap:10px;margin-bottom:16px">
                <span class="badge badge-{{ $campaign->craft === 'brand' ? 'violet' : ($campaign->craft === 'animation' ? 'pink' : 'lime') }}">{{ strtoupper($campaign->craft) }}</span>
                <span class="badge badge-{{ $campaign->status === 'open' ? 'success' : 'violet' }}">{{ $campaign->status }}</span>
            </div>
            <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.5rem;margin-bottom:12px">{{ $campaign->title }}</h2>
            <p style="color:var(--ink-soft);margin-bottom:20px;line-height:1.7">{{ $campaign->description }}</p>
            @if($campaign->deliverables)
            <h4 style="font-family:var(--font-display);font-weight:700;margin-bottom:12px">Deliverables</h4>
            <ul style="list-style:none;margin-bottom:20px">
                @foreach($campaign->deliverables as $d)
                    <li style="padding:8px 0;border-bottom:1px solid var(--line);font-size:0.9rem">✅ {{ $d }}</li>
                @endforeach
            </ul>
            @endif
            @if($campaign->tags)
            <h4 style="font-family:var(--font-display);font-weight:700;margin-bottom:12px">Skills Required</h4>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                @foreach($campaign->tags as $t)
                    <span class="tag tag-active">{{ $t }}</span>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    <div>
        <div class="card" style="margin-bottom:20px">
            <div style="text-align:center;margin-bottom:20px">
                <p style="font-family:var(--font-display);font-weight:800;font-size:2rem;color:var(--violet)">₹{{ number_format($campaign->budget) }}</p>
                <p style="font-size:0.82rem;color:var(--ink-soft)">Project Budget</p>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
                <div><p style="font-size:0.72rem;color:var(--ink-soft)">Deadline</p><p style="font-weight:600;font-size:0.9rem">{{ $campaign->deadline->format('Y-m-d') }}</p></div>
                <div><p style="font-size:0.72rem;color:var(--ink-soft)">Applicants</p><p style="font-weight:600;font-size:0.9rem">{{ $campaign->applicants_count }}</p></div>
                <div><p style="font-size:0.72rem;color:var(--ink-soft)">Status</p><p style="font-weight:600;font-size:0.9rem;color:var(--success)">{{ $campaign->status }}</p></div>
                <div><p style="font-size:0.72rem;color:var(--ink-soft)">Escrow</p><p style="font-weight:600;font-size:0.9rem;color:var(--success)">Protected</p></div>
            </div>
            @if($user->isCreator() && !$hasApplied)
                <form method="POST" action="{{ route('campaigns.apply', $campaign) }}">
                    @csrf
                    <input type="number" name="proposed_budget" placeholder="Proposed budget (₹)" style="width:100%;padding:10px 14px;border-radius:12px;border:1.5px solid var(--line);margin-bottom:10px;background:var(--paper-2)">
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Apply for this Kaam</button>
                </form>
            @elseif($user->isCreator() && $hasApplied)
                <div class="badge badge-success" style="width:100%;justify-content:center;padding:12px">✓ Already Applied</div>
            @endif
        </div>
        <div class="card">
            <h4 style="font-family:var(--font-display);font-weight:700;margin-bottom:12px">About the Startup</h4>
            <div style="display:flex;align-items:center;gap:10px">
                <div class="avatar avatar-placeholder" style="width:40px;height:40px;border-radius:10px;font-size:0.8rem">{{ substr($campaign->brand->name ?? 'S', 0, 2) }}</div>
                <div><p style="font-weight:600">{{ $campaign->brand->name ?? 'Startup' }}</p><p style="font-size:0.72rem;color:var(--ink-soft)">Startup</p></div>
            </div>
        </div>
    </div>
</div>
@endsection