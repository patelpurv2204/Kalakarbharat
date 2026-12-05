@php
    $recent = $recent ?? 5;
    $limit = (int) ($recent ?? 5);
    $cache = 'kb-notif-' . Auth::id() . '-' . request('path') ?? '';
    // Reuse an already-cached fresh list when the path changes so the panel
    // reflects the latest state for the view the user is on; keep TTL short.
    $ttl = 120;
    $notifs = Cache::remember($cache, $ttl, function () use ($limit) {
        return Notification::forUser(Auth::id())
            ->latest()
            ->with('fromUser')
            ->take($limit + 3)
            ->get();
    }, $ttl);
    $notifs = $notifs->take($limit);
    $unread = $unread ?? Notification::forUser(Auth::id())->unread()->recently()->count();
    $total = $total ?? Notification::forUser(Auth::id())->count();
@endphp
<div class="notif-bar" id="notifBar">
    <span class="notif-pill" id="notifPill">
        <svg class="notif-bell" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="notif-count" id="notifCount">{{ $total > 0 ? $unread : '' }}</span>
    </span>
    <div class="notif-panel" id="notifPanel">
        <div class="notif-head">
            <span class="notif-title">Notifications</span>
            <div style="display:flex;gap:6px;flex-wrap:wrap">
                <span class="notif-empty" id="notifEmpty" @if($notifs->isEmpty()) style="display:none" @endif>No notifications yet</span>
                <a href="{{ route('notifications') }}" class="btn btn-ghost btn-sm" style="padding:3px 8px;text-decoration:none" id="notifAllLink">View all</a>
            </div>
        </div>
        <div class="notif-list" id="notifList">
            @forelse($notifs as $n)
                <div class="notif-row {{ $n->is_read ? 'read' : '' }}" data-id="{{ $n->id }}">
                    <div class="notif-avatar" style="background:linear-gradient(135deg,{{ $n->fromUser?->avatar_color_1 ?? '#6c3ce9' }},{{ $n->fromUser?->avatar_color_2 ?? '#ec4899' }});color:#fff;font-weight:700;font-size:0.7rem;border-radius:50%;display:grid;place-items:center;width:26px;height:26px;flex-shrink:0">
                        @if($n->fromUser?->avatar)
                            <img src="{{ $n->fromUser?->avatar ? asset('storage/' . $n->fromUser->avatar) : '#' }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                        @else
                            {{ mb_substr($n->fromUser?->name ?? '?', 0, 1) }}
                        @endif
                    </div>
                    <div class="notif-body">
                        <div class="notif-row-head">
                            <span class="notif-title">{{ $n->title }}</span>
                            @if(!$n->is_read)
                                <span class="notif-unread"></span>
                            @endif
                        </div>
                        <p class="notif-desc">{{ strip_tags($n->body ?? '') }}</p>
                        <div class="notif-row-foot">
                            <span class="notif-time">{{ $n->created_at->diffForHumans() }}</span>
                            @if($n->link)
                                <a href="{{ route('notifications.open', $n) }}" class="notif-open" style="color:var(--accent);text-decoration:none">Open →</a>
                            @endif
                            @if(!$n->is_read)
                                <form method="POST" action="{{ route('notifications.read', $n) }}" style="margin:0">
                                    @csrf
                                    <button type="submit" class="notif-mark" style="background:none;border:1px solid var(--line);border-radius:6px;padding:1px 6px;font-size:0.68rem;color:var(--ink-soft);cursor:pointer">Mark read</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="notif-empty-state">
                    <p>No notifications yet.</p>
                </div>
            @endforelse
        </div>
        <div style="border-top:1px solid var(--line);padding:8px 12px;display:flex;justify-content:space-between;align-items:center">
            <div class="notif-foot-meta">
                <span id="notifTotal">{{ $total }} notification{{ $total > 1 ? 's' : '' }}</span>
                <form method="POST" action="{{ route('notifications.readAll') }}" style="margin:0">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm" style="padding:3px 8px;text-decoration:none">Mark all read</button>
                </form>
            </div>
            <span class="notif-empty-state-meta">{{ $unread }} unread</span>
        </div>
    </div>
</div>
