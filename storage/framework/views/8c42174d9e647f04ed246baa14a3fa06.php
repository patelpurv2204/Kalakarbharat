<!DOCTYPE html>
<?php
    $theme = in_array(request()->cookie('kb-theme'), ['dark', 'light'], true)
        ? request()->cookie('kb-theme')
        : 'light';
?>
<html lang="en" data-theme="<?php echo e($theme); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo $__env->make('partials.theme', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <title><?php echo $__env->yieldContent('title', 'KalakarBharat'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>?v=<?php echo e(filemtime(public_path('css/style.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/mobile.css')); ?>?v=<?php echo e(filemtime(public_path('css/mobile.css'))); ?>">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect rx='20' width='100' height='100' fill='%236C3CE9'/><text x='50' y='68' text-anchor='middle' font-size='55' font-family='sans-serif' font-weight='800' fill='white'>K</text></svg>">
    <?php echo $__env->yieldContent('head'); ?>
    
    <link rel="stylesheet" href="<?php echo e(asset('css/dark.css')); ?>?v=<?php echo e(filemtime(public_path('css/dark.css'))); ?>">
    <style>
        /* ===== Notification Bell & Panel ===== */
        .notif-wrap { position: relative; }
        .notif-btn { position: relative; }
        .notif-btn .notif-count {
            position: absolute; top: -4px; right: -4px;
            background: #ef4444; color: #fff; font-size: 0.6rem; font-weight: 700;
            min-width: 16px; height: 16px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            padding: 0 4px; line-height: 1; border: 2px solid var(--paper);
            animation: notifPulse 2s infinite;
        }
        .notif-btn .notif-count.hidden { display: none; }
        @keyframes notifPulse { 0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,0.4)} 50%{box-shadow:0 0 0 6px rgba(239,68,68,0)} }

        /* Panel */
        .notif-panel {
            position: absolute; top: 100%; right: 0; margin-top: 8px;
            width: 380px; max-height: 480px;
            background: var(--paper); border: 1px solid var(--line);
            border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            display: none; flex-direction: column; z-index: 1000;
            overflow: hidden;
        }
        .notif-panel.open { display: flex; animation: notifSlideIn 0.2s ease-out; }
        @keyframes notifSlideIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }

        .notif-header {
            padding: 16px 18px; border-bottom: 1px solid var(--line);
            display: flex; justify-content: space-between; align-items: center;
        }
        .notif-header h3 { font-family: var(--font-display); font-weight: 700; font-size: 0.95rem; margin: 0; }
        .notif-mark-all {
            background: none; border: none; color: var(--violet); font-size: 0.75rem;
            font-weight: 600; cursor: pointer; padding: 4px 8px; border-radius: 8px;
            transition: background 0.15s;
        }
        .notif-mark-all:hover { background: rgba(108,60,233,0.08); }

        .notif-list { flex: 1; overflow-y: auto; max-height: 400px; }
        .notif-item {
            display: flex; gap: 12px; padding: 14px 18px;
            border-bottom: 1px solid var(--line); cursor: pointer;
            transition: background 0.12s; position: relative;
        }
        .notif-item:hover { background: rgba(108,60,233,0.04); }
        .notif-item.unread { background: rgba(108,60,233,0.06); }
        .notif-item.unread::before {
            content: ''; position: absolute; left: 8px; top: 50%; transform: translateY(-50%);
            width: 6px; height: 6px; border-radius: 50%; background: var(--violet);
        }
        .notif-avatar {
            width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
            display: grid; place-items: center; color: #fff;
            font-weight: 700; font-size: 0.8rem; font-family: var(--font-display);
            position: relative;
        }
        .notif-avatar img { width: 100%; height: 100%; border-radius: 10px; object-fit: cover; }
        .notif-avatar .notif-icon-emoji {
            font-size: 1.3rem; display: grid; place-items: center;
            background: rgba(108,60,233,0.1); width: 100%; height: 100%;
            border-radius: 10px;
        }
        .notif-content { flex: 1; min-width: 0; }
        .notif-content p { margin: 0; font-size: 0.82rem; line-height: 1.4; color: var(--ink); }
        .notif-content p strong { font-weight: 600; }
        .notif-time { font-size: 0.68rem; color: var(--ink-soft); margin-top: 3px; display: block; }
        .notif-delete {
            background: none; border: none; color: var(--ink-soft); cursor: pointer;
            font-size: 0.9rem; padding: 4px; border-radius: 6px;
            opacity: 0; transition: all 0.12s; flex-shrink: 0;
        }
        .notif-item:hover .notif-delete { opacity: 1; }
        .notif-delete:hover { color: #ef4444; background: rgba(239,68,68,0.08); }

        .notif-empty { padding: 40px 20px; text-align: center; color: var(--ink-soft); font-size: 0.85rem; }
        .notif-empty-icon { font-size: 2.5rem; margin-bottom: 8px; opacity: 0.4; }

        @media (max-width: 480px) {
            .notif-panel { width: calc(100vw - 20px); right: -10px; }
        }
    </style>
</head>
<body>
    <div class="app">
        
        <?php echo $__env->make('components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <header class="topbar">
            <button class="btn-icon sidebar-toggle" onclick="document.querySelector('.app').classList.toggle('sidebar-open')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <h1 class="topbar-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
            <div class="topbar-actions">
                
                <div class="notif-wrap">
                    <button class="btn-icon notif-btn" onclick="toggleNotifPanel(event)" aria-label="Notifications">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        <span class="notif-count hidden" id="notifCount">0</span>
                    </button>
                    <div class="notif-panel" id="notifPanel">
                        <div class="notif-header">
                            <h3>🔔 Notifications</h3>
                            <div style="display:flex;align-items:center;gap:10px">
                                <a href="<?php echo e(route('notifications')); ?>" style="font-size:0.72rem;font-weight:600;color:var(--violet);text-decoration:none">View all</a>
                                <button class="notif-mark-all" onclick="markAllRead()">Mark all read</button>
                            </div>
                        </div>
                        <div class="notif-list" id="notifList">
                            <div class="notif-empty">
                                <div class="notif-empty-icon">🔔</div>
                                <p>Loading notifications...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn-icon dark-toggle" id="darkToggle" aria-label="Toggle dark mode" aria-pressed="false">
                    <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/></svg>
                </button>
            </div>
        </header>

        <main class="main-content">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    
    <?php echo $__env->make('components.mobile-nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script src="<?php echo e(asset('js/main.js')); ?>"></script>
    <script>
        // ===== Notifications =====
        const CSRF = '<?php echo e(csrf_token()); ?>';
        let notifOpen = false;
        let notifPollTimer = null;

        function toggleNotifPanel(e) {
            if (e) e.stopPropagation();
            notifOpen = !notifOpen;
            const panel = document.getElementById('notifPanel');
            panel.classList.toggle('open', notifOpen);
            if (notifOpen) loadNotifications();
        }

        // Close panel when clicking outside
        document.addEventListener('click', (e) => {
            const wrap = document.querySelector('.notif-wrap');
            if (notifOpen && wrap && !wrap.contains(e.target)) {
                notifOpen = false;
                document.getElementById('notifPanel').classList.remove('open');
            }
        });

        async function loadNotifications() {
            try {
                const res = await fetch('/api/notifications?limit=15', {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                });
                const data = await res.json();
                renderNotifications(data.notifications, data.unread_count);
            } catch (e) { console.error('Notif load error:', e); }
        }

        async function pollUnreadCount() {
            try {
                const res = await fetch('/api/notifications/unread-count', {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                });
                const data = await res.json();
                updateBadge(data.unread_count);
            } catch (e) {}
        }

        function updateBadge(count) {
            const badge = document.getElementById('notifCount');
            if (!badge) return;
            badge.textContent = count > 99 ? '99+' : count;
            badge.classList.toggle('hidden', count === 0);
        }

        function renderNotifications(notifications, unreadCount) {
            updateBadge(unreadCount);
            const list = document.getElementById('notifList');
            if (!notifications || notifications.length === 0) {
                list.innerHTML = '<div class="notif-empty"><div class="notif-empty-icon">📭</div><p>No notifications yet</p></div>';
                return;
            }
            list.innerHTML = notifications.map(n => `
                <div class="notif-item ${n.is_read ? '' : 'unread'}" onclick="handleNotifClick(${n.id}, '${n.link || ''}', ${n.is_read})">
                    <div class="notif-avatar" style="${n.from_avatar ? '' : 'background:linear-gradient(135deg,' + (n.from_color_1 || '#6C3CE9') + ',' + (n.from_color_2 || '#FF4D94') + ')'}">
                        ${n.from_avatar ? '<img src="' + n.from_avatar + '">' : (n.icon ? '<span class="notif-icon-emoji">' + n.icon + '</span>' : (n.from_initial || '?'))}
                    </div>
                    <div class="notif-content">
                        <p><strong>${escapeNotifHtml(n.from_name || 'System')}</strong> ${escapeNotifHtml(n.title)}</p>
                        ${n.body ? '<p style="color:var(--ink-soft);font-size:0.78rem;margin-top:2px">' + escapeNotifHtml(n.body) + '</p>' : ''}
                        <span class="notif-time">${n.created_at}</span>
                    </div>
                    <button class="notif-delete" onclick="event.stopPropagation();deleteNotif(${n.id})" title="Delete">×</button>
                </div>
            `).join('');
        }

        async function handleNotifClick(id, link, isRead) {
            if (!isRead) {
                await fetch(`/api/notifications/${id}/read`, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                });
            }
            if (link) {
                window.location.href = link;
            } else {
                loadNotifications();
            }
        }

        async function markAllRead() {
            await fetch('/api/notifications/read-all', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
            });
            loadNotifications();
        }

        async function deleteNotif(id) {
            await fetch(`/api/notifications/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
            });
            loadNotifications();
        }

        function escapeNotifHtml(t) { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }

        // Poll every 15 seconds for unread count
        document.addEventListener('DOMContentLoaded', () => {
            pollUnreadCount();
            notifPollTimer = setInterval(pollUnreadCount, 15000);
        });
    </script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\layouts\dashboard.blade.php ENDPATH**/ ?>