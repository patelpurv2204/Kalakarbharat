@extends('layouts.dashboard')
@section('title', 'Projects — KalakarBharat')
@section('page-title', 'Projects')

@section('content')
<div class="page-head">
    <div>
        <h2>Projects</h2>
        <p>Milestones for the kaam you're working on.</p>
    </div>
</div>

<div class="panel">
    @forelse($milestones as $m)
        <div class="list-row">
            <span class="badge">M{{ $m->order }}</span>
            <div class="list-main">
                <div class="list-title">{{ $m->title }}</div>
                <div class="list-sub">{{ $m->campaign->title }} · Due {{ $m->due_at?->format('M d') ?? 'TBD' }}</div>
            </div>
            <x-status :value="$m->status" />
        </div>
    @empty
        <div class="empty">
            <h3>No active projects</h3>
            <p>Accepted applications will show up here as projects.</p>
        </div>
    @endforelse
</div>
@endsection
