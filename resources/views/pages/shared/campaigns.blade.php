@extends('layouts.dashboard')
@section('title', 'Campaigns — KalakarBharat')
@section('page-title', $user->isBrand() ? 'My Campaigns' : ($user->isAdmin() ? 'All Campaigns' : 'Browse Kaam'))
@section('content')
<div style="display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap">
    <div class="tabs">
        <button class="tab active">All</button>
        <button class="tab">Brand</button>
        <button class="tab">Animation</button>
        <button class="tab">Design</button>
        <button class="tab">Writing</button>
    </div>
</div>

<div class="grid-2 stagger">
    @forelse($campaigns as $c)
    <div class="card" style="cursor:pointer" onclick="location.href='{{ route('campaigns.show', $c) }}'">
        <div class="card-header">
            <span class="badge badge-{{ $c->craft === 'brand' ? 'violet' : ($c->craft === 'animation' ? 'pink' : 'lime') }}">{{ strtoupper($c->craft) }}</span>
            <span class="badge badge-success">{{ $c->status }}</span>
        </div>
        <h3 style="font-family:var(--font-display);font-weight:700;font-size:1.05rem;margin-bottom:6px">{{ $c->title }}</h3>
        <p style="font-size:0.85rem;color:var(--ink-soft);margin-bottom:14px">{{ Str::limit($c->description, 100) }}</p>
        @if($c->tags)
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">
            @foreach($c->tags as $tag)
                <span class="tag">{{ $tag }}</span>
            @endforeach
        </div>
        @endif
        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid var(--line)">
            <div><p style="font-family:var(--font-display);font-weight:800;font-size:1.1rem;color:var(--violet)">₹{{ number_format($c->budget / 1000) }}k</p><p style="font-size:0.72rem;color:var(--ink-soft)">Budget</p></div>
            <div><p style="font-size:0.85rem;font-weight:600">{{ $c->applicants_count }} applicants</p><p style="font-size:0.72rem;color:var(--ink-soft)">Due {{ $c->deadline->format('m/d') }}</p></div>
            @if($user->isCreator())
                <button class="btn btn-primary btn-sm">Apply →</button>
            @elseif($user->isBrand())
                <button class="btn btn-ghost btn-sm">Manage</button>
            @else
                <button class="btn btn-ghost btn-sm">Review</button>
            @endif
        </div>
    </div>
    @empty
    <div class="empty-state" style="grid-column:1/-1">
        <h3>No campaigns found</h3>
        <p style="color:var(--ink-soft);margin-top:8px">Check back later or adjust your filters.</p>
    </div>
    @endforelse
</div>
@endsection
