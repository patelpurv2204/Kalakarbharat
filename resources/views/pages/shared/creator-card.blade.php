@extends('layouts.dashboard')
@section('title', $user->name . ' — KalakarBharat')
@section('page-title', 'Creator Profile')

@section('content')
<a href="{{ url()->previous() }}" style="font-size:0.82rem;color:var(--violet);font-weight:600;text-decoration:none">← Back</a>

<div class="card" style="margin-top:14px;margin-bottom:20px">
    <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start">
        <div style="width:92px;height:92px;border-radius:22px;overflow:hidden;flex-shrink:0;display:grid;place-items:center;color:#fff;font-family:var(--font-display);font-weight:800;font-size:1.8rem;background:linear-gradient(135deg,{{ $user->avatar_color_1 }},{{ $user->avatar_color_2 }})">
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover">
            @else
                {{ $user->getAvatarInitial() }}
            @endif
        </div>

        <div style="flex:1;min-width:220px">
            <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.35rem;margin:0 0 4px">{{ $user->name }}</h2>
            <p style="font-size:0.82rem;color:var(--ink-soft);margin:0 0 10px">
                {{ ucfirst($user->craft ?? 'Multi-craft') }}
                @if($user->location) · {{ $user->location }} @endif
                @if($user->isOnline()) · 🟢 Online @endif
            </p>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <span class="badge badge-violet">LV {{ $user->level }}</span>
                <span class="badge badge-warning">{{ number_format($averageRating ?: ($user->rating ?? 0), 1) }}★ rating</span>
                <span class="badge badge-success">{{ $user->kaam_count }} kaam done</span>
                @if($viewer && $viewer->pincode && $user->pincode && $viewer->pincode === $user->pincode)
                    <span class="badge badge-success">📍 Same pincode</span>
                @endif
            </div>
        </div>

        @if($viewer && $viewer->isBrand())
            <div style="display:flex;flex-direction:column;gap:8px">
                <a href="{{ route('brand.post') }}" class="btn btn-primary" style="text-decoration:none;justify-content:center">+ Post a kaam</a>
                <a href="{{ route('brand.applicants') }}" class="btn btn-ghost" style="text-decoration:none;justify-content:center">View applicants</a>
            </div>
        @elseif($viewer && $viewer->id === $user->id)
            <a href="{{ route('creator.profile') }}" class="btn btn-ghost" style="text-decoration:none">Edit my card</a>
        @endif
    </div>

    @if($user->bio)
        <p style="margin:18px 0 0;font-size:0.88rem;color:var(--ink-soft);line-height:1.7">{{ $user->bio }}</p>
    @endif

    @if($user->socialAccounts())
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px">
            @foreach($user->socialAccounts() as $platform => $url)
                <a href="{{ $url }}" target="_blank" rel="noopener" class="tag tag-active" style="text-decoration:none">{{ ucfirst($platform) }}</a>
            @endforeach
        </div>
    @endif
</div>

<div class="grid-3 stagger" style="margin-bottom:24px">
    <div class="card stat-card"><div class="stat-value" style="color:var(--violet)">{{ $hired->count() }}</div><div class="stat-label">Kaam hired for</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--pink)">{{ $deliveryCount }}</div><div class="stat-label">Files delivered</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--lime)">{{ $reviews->count() }}</div><div class="stat-label">Reviews</div></div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">⭐ Reviews from brands</h3></div>
    @forelse($reviews as $r)
        <div style="padding:14px 0;border-bottom:1px solid var(--line)">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <span style="color:#f59e0b;letter-spacing:2px">{{ str_repeat('★', (int) $r->rating) }}<span style="color:var(--line)">{{ str_repeat('★', 5 - (int) $r->rating) }}</span></span>
                <strong style="font-size:0.88rem">{{ $r->brand->name ?? 'Brand' }}</strong>
                @if($r->campaign)
                    <span style="font-size:0.75rem;color:var(--ink-soft)">· {{ $r->campaign->title }}</span>
                @endif
                <span style="font-size:0.72rem;color:var(--ink-soft);margin-left:auto">{{ $r->created_at->diffForHumans() }}</span>
            </div>
            @if($r->comment)
                <p style="margin:6px 0 0;font-size:0.85rem;color:var(--ink-soft);line-height:1.6">{{ $r->comment }}</p>
            @endif
        </div>
    @empty
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:0">No reviews yet — reviews appear after a brand approves delivered work.</p>
    @endforelse
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">💼 Work history</h3></div>
    @forelse($hired as $app)
        <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--line);flex-wrap:wrap">
            <div style="flex:1;min-width:180px">
                <p style="margin:0;font-weight:600;font-size:0.9rem">{{ $app->campaign->title ?? 'Campaign' }}</p>
                <p style="margin:2px 0 0;font-size:0.75rem;color:var(--ink-soft)">
                    {{ $app->campaign->brand->name ?? 'Brand' }} · ₹{{ number_format($app->campaign->budget ?? 0) }}
                    @if($app->campaign->deadline) · Due {{ $app->campaign->deadline->format('M d, Y') }} @endif
                </p>
            </div>
            <span class="badge badge-{{ ($app->campaign->status ?? '') === 'completed' ? 'success' : 'violet' }}">{{ $app->campaign->status ?? 'hired' }}</span>
            @if($app->campaign)
                <a href="{{ route('campaigns.show', $app->campaign) }}" class="btn btn-ghost btn-sm" style="text-decoration:none">View</a>
            @endif
        </div>
    @empty
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:0">No completed kaam yet.</p>
    @endforelse
</div>
@endsection
