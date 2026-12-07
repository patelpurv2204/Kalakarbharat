@extends('layouts.dashboard')
@section('title', 'Notifications — KalakarBharat')
@section('page-title', 'Notifications')

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-header" style="flex-wrap:wrap;gap:10px">
        <h3 class="card-title">All notifications</h3>
        <a href="{{ route('notifications.settings') }}" class="btn btn-outline btn-sm" style="text-decoration:none;margin-left:auto">Settings</a>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.readAll') }}" style="margin:0">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">Mark all read ({{ $unreadCount }})</button>
            </form>
        @endif
    </div>

    <form method="GET" action="{{ route('notifications') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end;margin:0 0 18px">
        <div>
            <label for="nf-type" style="display:block;font-size:0.75rem;color:var(--ink-soft);margin-bottom:4px">Type</label>
            <select id="nf-type" name="type" style="padding:9px 12px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.85rem">
                <option value="all" @selected($type === 'all')>All types</option>
                @foreach($types as $key => $label)
                    <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="nf-state" style="display:block;font-size:0.75rem;color:var(--ink-soft);margin-bottom:4px">Read state</label>
            <select id="nf-state" name="state" style="padding:9px 12px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.85rem">
                <option value="all" @selected($state === 'all')>All</option>
                <option value="unread" @selected($state === 'unread')>Unread only</option>
                <option value="read" @selected($state === 'read')>Read only</option>
            </select>
        </div>
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        @if($type !== 'all' || $state !== 'all')
            <a href="{{ route('notifications') }}" class="btn btn-ghost btn-sm" style="text-decoration:none">Clear</a>
        @endif
    </form>

    <form method="POST" action="{{ route('notifications.bulk') }}" id="notifBulkForm">
        @csrf
        <div id="notifBulkBar" style="display:none;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:12px">
            <span style="font-size:0.8rem;color:var(--ink-soft)"><strong id="notifSelectedCount">0</strong> selected</span>
            <button type="submit" name="action" value="read" class="btn btn-outline btn-sm">Mark read</button>
            <button type="submit" name="action" value="unread" class="btn btn-outline btn-sm">Mark unread</button>
            <button type="submit" name="action" value="delete" class="btn btn-ghost btn-sm" style="color:var(--danger)"
                onclick="return confirm('Delete the selected notifications?')">Delete</button>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:34px"><input type="checkbox" id="notifSelectAll" aria-label="Select all notifications" style="accent-color:var(--violet);width:16px;height:16px"></th>
                        <th>Notification</th>
                        <th>Type</th>
                        <th>When</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @forelse($notifications as $n)
                    <tr style="{{ $n->is_read ? 'opacity:0.72' : '' }}">
                        <td><input type="checkbox" name="ids[]" value="{{ $n->id }}" class="notif-select" aria-label="Select notification" style="accent-color:var(--violet);width:16px;height:16px"></td>
                        <td>
                            <div style="display:flex;gap:10px;align-items:flex-start">
                                <div style="width:32px;height:32px;border-radius:9px;flex-shrink:0;display:grid;place-items:center;font-size:0.8rem;color:#fff;background:linear-gradient(135deg,{{ $n->fromUser->avatar_color_1 ?? '#6C3CE9' }},{{ $n->fromUser->avatar_color_2 ?? '#FF4D94' }})">
                                    {{ $n->icon ?: ($n->fromUser?->getAvatarInitial() ?? '🔔') }}
                                </div>
                                <div style="min-width:0">
                                    <p style="margin:0 0 2px;font-size:0.88rem;font-weight:600">{{ $n->title }}</p>
                                    @if($n->body)
                                        <p style="margin:0;font-size:0.8rem;color:var(--ink-soft)">{{ $n->body }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="font-size:0.78rem;color:var(--ink-soft)">{{ $types[$n->type] ?? ucfirst($n->type) }}</td>
                        <td style="font-size:0.76rem;color:var(--ink-soft);white-space:nowrap">{{ $n->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap">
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
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state" style="text-align:center;padding:50px 20px">
                                <div style="font-size:2.4rem;opacity:0.35;margin-bottom:8px">📭</div>
                                <h3>No notifications here</h3>
                                <p style="color:var(--ink-soft);margin-top:6px">Try clearing the filters, or check back after your next update.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </form>

    <div style="margin-top:18px">{{ $notifications->links() }}</div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        var all = document.getElementById('notifSelectAll');
        var boxes = Array.prototype.slice.call(document.querySelectorAll('.notif-select'));
        var bar = document.getElementById('notifBulkBar');
        var count = document.getElementById('notifSelectedCount');

        function refresh() {
            var selected = boxes.filter(function (b) { return b.checked; }).length;
            if (count) count.textContent = selected;
            if (bar) bar.style.display = selected ? 'flex' : 'none';
            if (all) all.checked = boxes.length > 0 && selected === boxes.length;
        }

        all?.addEventListener('change', function () {
            boxes.forEach(function (b) { b.checked = all.checked; });
            refresh();
        });

        boxes.forEach(function (b) { b.addEventListener('change', refresh); });
        refresh();
    })();
</script>
@endsection
