@extends('layouts.dashboard')
@section('title', 'Discover Creators — KalakarBharat')
@section('page-title', 'Discover Creators')

@section('content')
<div class="page-head">
    <div>
        <h2>Discover creators</h2>
        <p>
            Browse creators by craft and level.
            @if($user->pincode)
                Creators in your pincode <strong>{{ $user->pincode }}</strong> are listed first.
            @endif
        </p>
    </div>
</div>

@if($creators->isEmpty())
    <div class="panel"><div class="empty"><h3>No creators yet</h3><p>Check back soon.</p></div></div>
@else
    <div class="grid grid-3">
        @foreach($creators as $c)
            @php $socials = $c->socialAccounts(); @endphp
            <div class="card creator-card">
                <a href="{{ route('creators.show', $c) }}" style="text-decoration:none;color:inherit;display:flex;flex-direction:column;align-items:center;gap:10px">
                    <x-avatar :user="$c" size="lg" />
                    <div>
                        <h3>{{ $c->name }}</h3>
                        <div class="muted small">
                            {{ ucfirst($c->craft ?? 'Multi-craft') }}
                            · {{ $c->location ?? 'India' }}
                            @if($c->pincode) · {{ $c->pincode }} @endif
                        </div>
                    </div>
                </a>

                <div class="tags" style="justify-content:center">
                    @if($user->hasSamePincode($c->pincode))
                        <span class="badge badge-success">📍 Near you</span>
                    @endif
                    <span class="tag">LV {{ $c->level }}</span>
                    <span class="tag">{{ $c->rating }} ★</span>
                    <span class="tag">{{ $c->kaam_count }} kaam</span>
                </div>

                @if($socials)
                    <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:center">
                        @foreach($socials as $platform => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" class="tag tag-active" style="text-decoration:none">{{ ucfirst($platform) }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endif
@endsection
