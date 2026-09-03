@extends('layouts.dashboard')
@section('title', 'Projects — KalakarBharat')
@section('page-title', 'Projects')
@section('content')
@if($milestones->count())
    <div class="card">
        @foreach($milestones as $m)
        <div style="display:flex;align-items:center;gap:16px;padding:16px 0;border-bottom:1px solid var(--line)">
            <div class="badge badge-{{ match($m->status) { 'approved' => 'success', 'in-progress' => 'violet', 'submitted' => 'lime', 'revision' => 'warning', default => '' } }}" style="min-width:48px;text-align:center">M{{ $m->order }}</div>
            <div style="flex:1">
                <p style="font-weight:600">{{ $m->title }}</p>
                <p style="font-size:0.78rem;color:var(--ink-soft)">{{ $m->campaign->title }} · Due {{ $m->due_at?->format('M d') ?? 'TBD' }}</p>
            </div>
            <span class="badge badge-{{ match($m->status) { 'approved' => 'success', 'in-progress' => 'violet', 'submitted' => 'lime', 'revision' => 'warning', default => '' } }}">{{ $m->status }}</span>
        </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <h3>No active projects</h3>
        <p style="color:var(--ink-soft);margin-top:8px">Accepted applications will appear here as projects.</p>
    </div>
@endif
@endsection