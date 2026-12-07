@php
    use App\Models\Notification;

    $recent = $recent ?? 8;
    $notifs = Notification::forUser(Auth::id())->latest()->with('fromUser')->take($recent)->get();
    $unread = Notification::forUser(Auth::id())->unread()->count();
@endphp

<div class="notif-bar" id="notifBar"
    data-index-url="{{ route('api.notifications') }}"
    data-unread-url="{{ route('api.notifications.unread') }}"
    data-read-all-url="{{ route('api.notifications.readAll') }}"
    data-sound="{{ Auth::user()->notification_sound ? '1' : '0' }}"
    data-unread="{{ $unread }}">

    <button type="button" class="notif-pill" id="notifButton"
        aria-label="Notifications, {{ $unread }} unread" aria-expanded="false" aria-controls="notifPanel">
        <svg class="notif-bell" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="notif-count" id="notifCount" @if($unread === 0) hidden @endif>{{ $unread > 99 ? '99+' : $unread }}</span>
    </button>

    <div class="notif-panel" id="notifPanel" hidden>
        <div class="notif-head">
            <span class="notif-title">Notifications</span>
            <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
                <button type="button" class="btn btn-ghost btn-sm" id="notifSoundToggle"
                    aria-pressed="{{ Auth::user()->notification_sound ? 'true' : 'false' }}"
                    title="Toggle notification sound">🔔 Sound</button>
                <a href="{{ route('notifications.settings') }}" class="btn btn-ghost btn-sm" style="padding:3px 8px;text-decoration:none">Settings</a>
                <a href="{{ route('notifications') }}" class="btn btn-ghost btn-sm" style="padding:3px 8px;text-decoration:none" id="notifAllLink">View all</a>
            </div>
        </div>

        <div class="notif-list" id="notifList" role="list">
            @forelse($notifs as $n)
                <div class="notif-row {{ $n->is_read ? 'read' : '' }}" data-id="{{ $n->id }}" data-group="{{ $n->group_key }}" role="listitem">
                    <div class="notif-avatar" style="background:linear-gradient(135deg,{{ $n->fromUser?->avatar_color_1 ?? '#6c3ce9' }},{{ $n->fromUser?->avatar_color_2 ?? '#ec4899' }});color:#fff;font-weight:700;font-size:0.7rem;border-radius:50%;display:grid;place-items:center;width:26px;height:26px;flex-shrink:0">
                        @if($n->fromUser?->avatar)
                            <img src="{{ asset('storage/' . $n->fromUser->avatar) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                        @else
                            {{ $n->icon ?: mb_substr($n->fromUser?->name ?? 'K', 0, 1) }}
                        @endif
                    </div>
                    <div class="notif-body">
                        <div class="notif-row-head">
                            <span class="notif-title">{{ $n->title }}</span>
                            @if(! $n->is_read)
                                <span class="notif-unread" aria-label="Unread"></span>
                            @endif
                        </div>
                        <p class="notif-desc">{{ strip_tags($n->body ?? '') }}</p>
                        <div class="notif-row-foot">
                            <span class="notif-time">{{ $n->created_at->diffForHumans() }}</span>
                            @if($n->link)
                                <a href="{{ $n->link }}" class="notif-open" data-open-id="{{ $n->id }}" style="color:var(--accent);text-decoration:none">Open →</a>
                            @endif
                            <button type="button" class="notif-mark" data-read-id="{{ $n->id }}"
                                style="background:none;border:1px solid var(--line);border-radius:6px;padding:1px 6px;font-size:0.68rem;color:var(--ink-soft);cursor:pointer">Mark read</button>
                            <button type="button" class="notif-mark" data-delete-id="{{ $n->id }}"
                                style="background:none;border:1px solid var(--line);border-radius:6px;padding:1px 6px;font-size:0.68rem;color:var(--danger);cursor:pointer">Delete</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="notif-empty-state" id="notifEmpty">
                    <p>No notifications yet.</p>
                </div>
            @endforelse
        </div>

        <div style="border-top:1px solid var(--line);padding:8px 12px;display:flex;justify-content:space-between;align-items:center">
            <button type="button" class="btn btn-ghost btn-sm" id="notifMarkAll" style="padding:3px 8px">Mark all read</button>
            <span class="notif-empty-state-meta" id="notifUnreadMeta">{{ $unread }} unread</span>
        </div>
    </div>

    <div id="kbToasts" class="kb-toasts" role="status" aria-live="polite" aria-atomic="false"></div>
</div>
