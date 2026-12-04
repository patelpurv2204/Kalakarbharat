@extends('layouts.dashboard')
@section('title', 'Discover Creators — KalakarBharat')
@section('page-title', 'Discover Creators')

@section('content')
<div class="page-head">
    <div>
        <h2>Discover creators</h2>
        <p>Browse creators by craft and level.</p>
    </div>
</div>

@if($creators->isEmpty())
    <div class="panel"><div class="empty"><h3>No creators yet</h3><p>Check back soon.</p></div></div>
@else
    <div class="grid grid-3">
        @foreach($creators as $c)
            <div class="card creator-card">
                <x-avatar :user="$c" size="lg" />
                <div>
                    <h3>{{ $c->name }}</h3>
                    <div class="muted small">{{ ucfirst($c->craft ?? 'Multi-craft') }} · {{ $c->location ?? 'India' }}</div>
                </div>
                <div class="tags" style="justify-content:center">
                    <span class="tag">LV {{ $c->level }}</span>
                    <span class="tag">{{ $c->rating }} ★</span>
                    <span class="tag">{{ $c->kaam_count }} kaam</span>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
