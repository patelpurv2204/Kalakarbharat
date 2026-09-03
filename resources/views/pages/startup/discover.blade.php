@extends('layouts.dashboard')
@section('title', 'Discover Creators — KalakarBharat')
@section('page-title', 'Discover Creators')
@section('content')
<p style="color:var(--ink-soft);margin-bottom:20px">Browse creators by craft and level.</p>

<div class="grid-3 stagger">
    @foreach($creators as $c)
    <div class="card" style="text-align:center;cursor:pointer">
        <div style="width:56px;height:56px;border-radius:14px;overflow:hidden;margin:0 auto 12px;background:linear-gradient(135deg,{{ $c->avatar_color_1 }},{{ $c->avatar_color_2 }})">
            @if($c->avatar)
                <img src="{{ asset('storage/' . $c->avatar) }}" alt="{{ $c->name }}" style="width:100%;height:100%;object-fit:cover">
            @else
                <div style="width:100%;height:100%;display:grid;place-items:center;color:#fff;font-weight:700;font-family:var(--font-display);font-size:1rem">{{ $c->getAvatarInitial() }}</div>
            @endif
        </div>
        <h3 style="font-family:var(--font-display);font-weight:700;font-size:1rem">{{ $c->name }}</h3>
        <p style="font-size:0.78rem;color:var(--ink-soft);margin-bottom:4px">{{ ucfirst($c->craft ?? 'Multi-craft') }} · {{ $c->location ?? 'India' }}</p>
        <p style="font-size:0.82rem">LV {{ $c->level }} · {{ $c->rating }}★ · {{ $c->kaam_count }} kaam</p>
    </div>
    @endforeach
</div>
@endsection