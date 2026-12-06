@extends('layouts.dashboard')
@section('title', 'Notifications — KalakarBharat')
@section('page-title', 'Notifications')

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">All notifications</h3>
        <a href="{{ route('notifications.settings') }}" class="btn btn-outline btn-sm" style="text-decoration:none;margin-left:auto">Settings</a>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.readAll') }}" style="margin:0">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">Mark all read ({{ $unreadCount }})</button>
            </form>
        @endif
    </div>

    @forelse($notifications as $n)
        <div style="display:flex;gap:12px;align-items:flex-start;padding:16px 0;border-bottom:1px solid var(--line);{{ $n->is_read ? 'opacity:0.7' : '' }}">
            <div style="width:38px;height:38px;border-radius:10px;overflow:hidden;flex-shrink:0;display:grid;place-items:center;font-size:0.8rem;font-weight:700;color:#fff;background:linear-gradient(135deg,{{ $n->fromUser->avatar_color_1 ?? '#6C3CE9' }},{{ $n->fromUser->avatar_color_2 ?? '#FF4D94' }})">
                @if($n->fromUser && $n->fromUser->avatar)
                    <img src="{{ asset('storage/' . $n->fromUser->avatar) }}" alt="" style="width:100%;height:100%;object-fit:cover">
                @else
                    {{ $n->icon ?: ($n->fromUser?->getAvatarInitial() ?? '🔔') }}
                @endif
            </div>

            <div style="flex:1;min-width:0">
                <p style="margin:0 0 2px;font-size:0.9rem">
                    <strong>{{ $n->fromUser->name ?? 'KalakarBharat' }}</strong> {{ $n->title }}
                </p>
                @if($n->body)
                    <p style="margin:0 0 4px;font-size:0.82rem;color:var(--ink-soft)">{{ $n->body }}</p>
                @endif
                <p style="margin:0;font-size:0.72rem;color:var(--ink-soft)">
                    {{ $n->created_at->format('M d, Y h:i A') }} · {{ $n->created_at->diffForHumans() }}
                </p>

                <div style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap">
                    @if($n->link)
                        <form method="POST" action="{{ route('notifications.open', $n) }}" style="margin:0">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Open</button>
                        </form>
                    @endif
                    @unless($n->is_read)
                        <form method="POST" action="{{ route('notifications.read', $n) }}" style="margin:0">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-sm">Mark read</button>
                        </form>
                    @endunless
                </div>
            </div>

            @unless($n->is_read)
                <span title="Unread" style="width:9px;height:9px;border-radius:50%;background:var(--violet);flex-shrink:0;margin-top:6px"></span>
            @endunless
        </div>
    @empty
        <div class="empty-state" style="text-align:center;padding:50px 20px">
            <div style="font-size:2.4rem;opacity:0.35;margin-bottom:8px">📭</div>
            <h3>No notifications yet</h3>
            <p style="color:var(--ink-soft);margin-top:6px">Applications, milestones, deliveries and reviews will show up here.</p>
        </div>
    @endforelse
</div>
@endsection
