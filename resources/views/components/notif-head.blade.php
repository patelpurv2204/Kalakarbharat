@php
    $recent = $recent ?? 5;
    $user = auth()->user();
    $unread = $unread ?? ($user ? (int) $user->unreadNotificationCount() : 0);
    $notifs = $notifs ?? ($user ? Notification::forUser($user->id)->latest()->with("fromUser")->take($recent)->get() : collect());
@endphp
<div class="notif-bar" id="notifBar" data-unread="{{ $unread }}">
    <a href="{{ route('notifications') }}" class="notif-panel-btn" id="notifPanelBtn">
        <svg class="notif-bell" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        @if($unread > 0)
            <span class="notif-count" id="notifCount">{{ $unread > 99 ? '99+' : $unread }}</span>
        @endif
    </a>
    <div class="notif-mini-panel" id="notifPanel">
        <div class="notif-head-mini">
            <span style="font-size:0.82rem;font-weight:600;color:var(--ink);">Notifications</span>
            <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
                <span id="notifTotal" class="notif-meta">{{ $notifs->count() }}</span>
                <a href="{{ route('notifications') }}" class="notif-open-mini" style="color:var(--accent);text-decoration:none;font-size:0.78rem">View all</a>
            </div>
        </div>
        <div class="notif-list-min" id="notifList">
            @forelse($notifs as $n)
                <div class="notif-row {{ $n->is_read ? 'read' : '' }}" data-id="{{ $n->id }}">
                    <div class="notif-avatar small" style="background:linear-gradient(135deg,{{ $n->fromUser?->avatar_color_1 ?? '#6c3ce9' }},{{ $n->fromUser?->avatar_color_2 ?? '#ec4899' }});color:#fff;font-weight:700;font-size:0.62rem;border-radius:50%;display:grid;place-items:center;width:24px;height:24px;flex-shrink:0">
                        @if($n->fromUser?->avatar)
                            <img src="{{ $n->fromUser?->avatar ? asset('storage/' . $n->fromUser->avatar) : '#' }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                        @else
                            {{ mb_substr($n->fromUser?->name ?? '?', 0, 1) }}
                        @endif
                    </div>
                    <div class="notif-body">
                        <div class="notif-row-head">
                            <span class="notif-title">{{ $n->title }}</span>
                            @if(!$n->is_read)<span class="notif-unread"></span>@endif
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
                                    <button type="submit" class="notif-mark" style="background:none;border:1px solid var(--line);border-radius:6px;padding:1px 6px;font-size:0.64rem;color:var(--ink-soft);cursor:pointer">Mark read</button>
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
        <div style="border-top:1px solid var(--line);padding:7px 12px;display:flex;justify-content:space-between;align-items:center">
            <span class="notif-meta">{{ $notifs->count() }} notification{{ $notifs->count() > 1 ? 's' : '' }}</span>
            <form method="POST" action="{{ route('notifications.readAll') }}" style="margin:0">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm" style="padding:3px 8px;text-decoration:none">Mark all read</button>
            </form>
        </div>
    </div>
</div>
<script>
(function () {
    function ping() {
        var x = new XMLHttpRequest();
        x.open('GET', '{{ route('api.notifications.unread') }}' + '?_=' + Date.now(), true);
        x.onreadystatechange = function () {
            if (x.readyState === 4 && x.status === 200) {
                try {
                    var d = JSON.parse(x.responseText);
                    var bar = document.getElementById('notifBar');
                    if (bar) bar.setAttribute('data-unread', (d.unread_count || 0));
                    var c = document.getElementById('notifCount');
                    if (c && d.unread_count > 0) c.textContent = d.unread_count > 99 ? '99+' : d.unread_count;
                } catch (e) {}
            }
        };
        x.send();
    }
    window.kbNotif = window.kbNotif || {};
    window.kbNotif.unread = ping;
    setTimeout(ping, 250);
    setInterval(ping, 60000);

    var bar = document.getElementById('notifBar');
    var btn = bar ? bar.querySelector('#notifPanelBtn') : null;
    var panel = bar ? bar.querySelector('#notifPanel') : null;
    if (!bar || !btn || !panel) return;
    btn.addEventListener('click', function (e) {
        e.preventDefault();
        panel.classList.toggle('open');
    });
    document.addEventListener('click', function (e) {
        if (panel && !panel.contains(e.target) && btn && !btn.contains(e.target)) {
            panel.classList.remove('open');
        }
    });
})();
</script>
