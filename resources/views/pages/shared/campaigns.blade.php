@extends('layouts.dashboard')
@php $heading = $user->isBrand() ? 'My Campaigns' : ($user->isAdmin() ? 'All Campaigns' : 'Browse Kaam'); @endphp
@section('title', $heading . ' — KalakarBharat')
@section('page-title', $heading)

@section('content')
@php
    $crafts = $campaigns->pluck('craft')->filter()->unique()->sort()->values();
    $craftLabels = ['uiux' => 'UI/UX', 'brand' => 'Brand Design', 'photo' => 'Photography'];
    $action = $user->isCreator() ? 'View & apply' : ($user->isBrand() ? 'Manage' : 'Review');
@endphp

<div class="page-head">
    <div>
        <h2>{{ $heading }}</h2>
        <p>{{ $user->isCreator() ? 'Funded kaam from startups looking for creators — nearby brands first.' : $campaigns->count() . ' ' . \Illuminate\Support\Str::plural('campaign', $campaigns->count()) }}</p>
    </div>
    @if($user->isBrand())
        <a href="{{ route('brand.post') }}" class="btn btn-primary">+ Post kaam</a>
    @endif
</div>

@if($crafts->count() > 1)
    <div class="filters">
        <button class="filter active" data-filter="all">All</button>
        @foreach($crafts as $craft)
            <button class="filter" data-filter="{{ $craft }}">{{ $craftLabels[$craft] ?? ucfirst($craft) }}</button>
        @endforeach
    </div>
@endif

@if($campaigns->isEmpty())
    <div class="panel">
        <div class="empty">
            <h3>No campaigns found</h3>
            <p>{{ $user->isBrand() ? 'Post your first kaam to get started.' : 'Check back later for new kaam.' }}</p>
        </div>
    </div>
@else
    <div class="grid grid-2">
        @foreach($campaigns as $c)
            <a href="{{ route('campaigns.show', $c) }}" class="card" data-craft="{{ $c->craft }}">
                <div class="card-top">
                    <span class="badge badge-accent">{{ $craftLabels[$c->craft] ?? ucfirst($c->craft) }}</span>
                    <x-status :value="$c->status" />
                </div>
                <h3>{{ $c->title }}</h3>
                <p class="card-desc">{{ \Illuminate\Support\Str::limit($c->description, 110) }}</p>
                @if($c->tags)
                    <div class="tags">
                        @foreach($c->tags as $tag)<span class="tag">{{ $tag }}</span>@endforeach
                    </div>
                @endif
                <div class="card-meta">
                    <div>
                        <div class="price">₹{{ number_format($c->budget) }}</div>
                        <div class="muted small">
                            {{ $c->applicants_count }} applicants
                            @if($c->deadline) · Due {{ $c->deadline->format('M d') }} @endif
                            @if($user->isCreator() && $user->hasSamePincode($c->brand?->pincode)) · 📍 Near you @endif
                        </div>
                    </div>
                    <span class="btn btn-outline btn-sm">{{ $action }}</span>
                </div>
            </a>
        @endforeach
    </div>
    <div class="panel" id="filterEmpty" hidden>
        <div class="empty"><h3>Nothing in this craft right now</h3><p>Try another filter.</p></div>
    </div>
@endif
@endsection
