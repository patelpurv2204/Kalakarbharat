// ==========================================================
// KalakarBharat — Live notifications
// Echo (Reverb websockets) when available, polling every 25s
// otherwise, with catch-up by id after a reconnect. Both paths
// feed the same dedupe-by-id renderer.
// ==========================================================
(function () {
  'use strict';

  var POLL_MS = 25000;

  document.addEventListener('DOMContentLoaded', function () {
    var bar = document.getElementById('notifBar');
    if (!bar) return;

    var button = document.getElementById('notifButton');
    var panel = document.getElementById('notifPanel');
    var list = document.getElementById('notifList');
    var countEl = document.getElementById('notifCount');
    var unreadMeta = document.getElementById('notifUnreadMeta');
    var soundBtn = document.getElementById('notifSoundToggle');
    var markAllBtn = document.getElementById('notifMarkAll');
    var toastHost = document.getElementById('kbToasts');

    if (!button || !panel || !list) return;

    var config = window.kbRealtime || {};
    var indexUrl = bar.dataset.indexUrl;
    var unreadUrl = bar.dataset.unreadUrl;
    var readAllUrl = bar.dataset.readAllUrl;
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    var unread = parseInt(bar.dataset.unread || '0', 10) || 0;
    var lastId = 0;
    var seenIds = {};
    var recentToasts = {};
    var connected = false;
    var pollTimer = null;
    var baseTitle = document.title.replace(/^\(\d+\)\s*/, '');
    var prm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var soundOn;
    try {
      var storedSound = localStorage.getItem('kb-notif-sound');
      soundOn = storedSound === null ? bar.dataset.sound === '1' : storedSound === '1';
    } catch (e) { soundOn = bar.dataset.sound === '1'; }

    // Existing server-rendered rows count as already seen (no toast storm).
    list.querySelectorAll('[data-id]').forEach(function (row) {
      var id = parseInt(row.getAttribute('data-id'), 10);
      if (id) { seenIds[id] = true; if (id > lastId) lastId = id; }
    });

    // ---------- helpers ----------

    function post(url, body) {
      return fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify(body || {})
      });
    }

    function del(url) {
      return fetch(url, {
        method: 'DELETE',
        credentials: 'same-origin',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrf
        }
      });
    }

    function broadcast(detail) {
      try {
        if (window.BroadcastChannel) {
          var channel = new BroadcastChannel('kb-notifications');
          channel.postMessage(detail);
          channel.close();
        }
      } catch (e) {}
      try {
        localStorage.setItem('kb-notif-sync', JSON.stringify({ t: Date.now(), unread: unread, lastId: lastId }));
      } catch (e) {}
    }

    function applyUnread(next) {
      unread = Math.max(0, parseInt(next, 10) || 0);
      if (countEl) {
        countEl.textContent = unread > 99 ? '99+' : String(unread);
        countEl.hidden = unread === 0;
      }
      if (unreadMeta) unreadMeta.textContent = unread + ' unread';
      button.setAttribute('aria-label', 'Notifications, ' + unread + ' unread');
      document.title = unread > 0 ? '(' + unread + ') ' + baseTitle : baseTitle;
    }

    function beep() {
      if (!soundOn) return;
      try {
        var Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return;
        var ctx = new Ctx();
        var osc = ctx.createOscillator();
        var gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.value = 880;
        gain.gain.value = 0.05;
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start();
        gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.16);
        osc.stop(ctx.currentTime + 0.18);
      } catch (e) {}
    }

    function rowFor(item, isNew) {
      var row = document.createElement('div');
      row.className = 'notif-row' + (item.is_read ? ' read' : '') + (isNew ? '' : '');
      row.setAttribute('data-id', item.id);
      if (item.group_key) row.setAttribute('data-group', item.group_key);
      row.setAttribute('role', 'listitem');

      var initial = item.from_initial || (item.from_name ? item.from_name.charAt(0) : 'K');
      var colors = (item.from_color_1 || '#6c3ce9') + ',' + (item.from_color_2 || '#ec4899');
      var body = document.createElement('div');
      body.className = 'notif-body';
      body.innerHTML =
        '<div class="notif-row-head"><span class="notif-title"></span>' +
        (item.is_read ? '' : '<span class="notif-unread" aria-label="Unread"></span>') + '</div>' +
        '<p class="notif-desc"></p>' +
        '<div class="notif-row-foot"><span class="notif-time"></span>' +
        (item.link ? '<a class="notif-open" href="' + item.link + '" data-open-id="' + item.id + '" style="color:var(--accent);text-decoration:none">Open →</a>' : '') +
        '<button type="button" class="notif-mark" data-read-id="' + item.id + '" style="background:none;border:1px solid var(--line);border-radius:6px;padding:1px 6px;font-size:0.68rem;color:var(--ink-soft);cursor:pointer">Mark read</button>' +
        '<button type="button" class="notif-mark" data-delete-id="' + item.id + '" style="background:none;border:1px solid var(--line);border-radius:6px;padding:1px 6px;font-size:0.68rem;color:var(--danger);cursor:pointer">Delete</button>' +
        '</div>';

      body.querySelector('.notif-title').textContent = item.title || '';
      body.querySelector('.notif-desc').textContent = item.body || '';
      body.querySelector('.notif-time').textContent = item.created_at || 'just now';

      var avatar = document.createElement('div');
      avatar.className = 'notif-avatar';
      avatar.style.cssText = 'background:linear-gradient(135deg,' + colors + ');color:#fff;font-weight:700;font-size:0.7rem;border-radius:50%;display:grid;place-items:center;width:26px;height:26px;flex-shrink:0';
      avatar.textContent = item.icon || initial;

      row.appendChild(avatar);
      row.appendChild(body);
      return row;
    }

    function showToast(item) {
      if (!toastHost) return;

      var key = item.group_key || String(item.id);
      var now = Date.now();
      if (recentToasts[key] && now - recentToasts[key] < 60000) return;
      recentToasts[key] = now;

      var toast = document.createElement('div');
      toast.className = 'kb-toast';
      toast.setAttribute('role', 'status');
      toast.tabIndex = 0;

      var title = document.createElement('strong');
      title.textContent = (item.icon ? item.icon + ' ' : '') + (item.title || 'New notification');
      var body = document.createElement('p');
      body.textContent = item.body || '';
      toast.appendChild(title);
      toast.appendChild(body);

      function open() {
        if (item.link) {
          if (item.id) post('/api/notifications/' + item.id + '/read').catch(function () {});
          window.location.href = item.link;
        }
      }

      toast.addEventListener('click', open);
      toast.addEventListener('keydown', function (e) { if (e.key === 'Enter') open(); });

      toastHost.appendChild(toast);
      beep();

      setTimeout(function () { toast.remove(); }, 7000);
    }

    function upsert(item, opts) {
      opts = opts || {};
      if (!item || !item.id) return;
      if (seenIds[item.id] && !opts.force) return;
      seenIds[item.id] = true;
      if (item.id > lastId) lastId = item.id;

      // Collapse repeats of the same group into the newest row.
      if (item.group_key) {
        var existing = list.querySelector('[data-group="' + item.group_key.replace(/"/g, '\\"') + '"]');
        if (existing) {
          var existingId = parseInt(existing.getAttribute('data-id'), 10);
          if (existingId !== item.id) {
            seenIds[existingId] = true;
            existing.setAttribute('data-id', item.id);
            existing.classList.remove('read');
          }
          existing.querySelector('.notif-title').textContent = item.title || '';
          existing.querySelector('.notif-desc').textContent = item.body || '';
          if (item.id > lastId) lastId = item.id;
          if (opts.toast !== false) showToast(item);
          return;
        }
      }

      var empty = list.querySelector('.notif-empty-state');
      if (empty) empty.remove();

      list.insertBefore(rowFor(item), list.firstChild);

      if (opts.toast !== false) showToast(item);
    }

    function handlePayload(payload) {
      if (!payload || !payload.id) return;
      upsert({
        id: payload.id,
        type: payload.type,
        title: payload.title,
        body: payload.body,
        icon: payload.icon,
        link: payload.link,
        group_key: payload.group_key,
        is_read: payload.is_read,
        created_at: payload.created_at_human
      });
      if (typeof payload.unread_count === 'number') applyUnread(payload.unread_count);
      broadcast({ unread: unread, lastId: lastId });
    }

    // ---------- polling / catch-up ----------

    function fetchNew(silent) {
      var url = indexUrl + (indexUrl.indexOf('?') === -1 ? '?' : '&') + 'since_id=' + lastId + '&limit=20';
      return fetch(url, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (data) {
          if (!data) return;
          (data.notifications || []).forEach(function (n) {
            upsert(n, { toast: !silent });
          });
          if (typeof data.unread_count === 'number') applyUnread(data.unread_count);
        })
        .catch(function () {});
    }

    function startPolling() {
      if (pollTimer) return;
      pollTimer = setInterval(function () {
        if (connected) return;
        fetchNew(false);
      }, POLL_MS);
    }

    function stopPolling() {
      if (pollTimer) { clearInterval(pollTimer); pollTimer = null; }
      startPolling();
    }

    // ---------- Echo ----------

    function connectEcho(attempt) {
      attempt = attempt || 0;

      if (!window.Echo) {
        if (attempt < 40) {
          setTimeout(function () { connectEcho(attempt + 1); }, 250);
        }
        return;
      }

      var channels = (config.channels || []).slice();
      if (!channels.length) return;

      channels.forEach(function (name) {
        var channel = window.Echo.private(name);
        channel.listen('.notification.created', handlePayload);
        channel.error(function () {});
      });

      connected = true;

      try {
        var connector = window.Echo.connector;
        if (connector && connector.pusher && connector.pusher.connection) {
          connector.pusher.connection.bind('state_change', function (states) {
            if (states.current === 'connected') {
              connected = true;
              fetchNew(true); // catch anything missed while the socket was down
            } else if (states.current === 'unavailable' || states.current === 'failed' || states.current === 'disconnected') {
              connected = false;
              startPolling();
            }
          });
        }
      } catch (e) {}

      // Sockets were already open before this script ran.
      fetchNew(true);
    }

    // ---------- interactions ----------

    function openPanel(open) {
      panel.hidden = !open;
      button.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) {
        var first = panel.querySelector('a, button');
        if (first) first.focus();
        fetchNew(true);
      }
    }

    button.addEventListener('click', function (e) {
      e.stopPropagation();
      openPanel(panel.hidden);
    });

    document.addEventListener('click', function (e) {
      if (!bar.contains(e.target)) openPanel(false);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !panel.hidden) {
        openPanel(false);
        button.focus();
      }
    });

    // Keep tab/arrow key navigation inside the panel simple and predictable.
    panel.addEventListener('keydown', function (e) {
      if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
      var focusables = Array.prototype.slice.call(panel.querySelectorAll('a[href], button:not([disabled])'));
      var index = focusables.indexOf(document.activeElement);
      if (index === -1) return;
      e.preventDefault();
      var next = e.key === 'ArrowDown' ? index + 1 : index - 1;
      if (focusables[next]) focusables[next].focus();
    });

    bar.addEventListener('click', function (e) {
      var readId = e.target.getAttribute && e.target.getAttribute('data-read-id');
      var deleteId = e.target.getAttribute && e.target.getAttribute('data-delete-id');
      var openId = e.target.getAttribute && e.target.getAttribute('data-open-id');

      if (readId) {
        e.preventDefault();
        post('/api/notifications/' + readId + '/read')
          .then(function (r) { return r.json(); })
          .then(function (data) {
            var row = list.querySelector('[data-id="' + readId + '"]');
            if (row) { row.classList.add('read'); var dot = row.querySelector('.notif-unread'); if (dot) dot.remove(); }
            applyUnread(data.unread_count);
            broadcast({ unread: unread, lastId: lastId });
          })
          .catch(function () {});
      }

      if (deleteId) {
        e.preventDefault();
        del('/api/notifications/' + deleteId)
          .then(function (r) { return r.json(); })
          .then(function (data) {
            var row = list.querySelector('[data-id="' + deleteId + '"]');
            if (row) row.remove();
            if (!list.querySelector('[data-id]')) {
              list.innerHTML = '<div class="notif-empty-state" id="notifEmpty"><p>No notifications yet.</p></div>';
            }
            applyUnread(data.unread_count);
            broadcast({ unread: unread, lastId: lastId });
          })
          .catch(function () {});
      }

      if (openId) {
        post('/api/notifications/' + openId + '/read').catch(function () {});
      }
    });

    if (markAllBtn) {
      markAllBtn.addEventListener('click', function () {
        post(readAllUrl)
          .then(function (r) { return r.json(); })
          .then(function () {
            list.querySelectorAll('.notif-row').forEach(function (row) {
              row.classList.add('read');
              var dot = row.querySelector('.notif-unread');
              if (dot) dot.remove();
            });
            applyUnread(0);
            broadcast({ unread: 0, lastId: lastId });
          })
          .catch(function () {});
      });
    }

    if (soundBtn) {
      soundBtn.setAttribute('aria-pressed', soundOn ? 'true' : 'false');
      soundBtn.style.opacity = soundOn ? '1' : '0.55';
      soundBtn.addEventListener('click', function () {
        soundOn = !soundOn;
        try { localStorage.setItem('kb-notif-sound', soundOn ? '1' : '0'); } catch (e) {}
        soundBtn.setAttribute('aria-pressed', soundOn ? 'true' : 'false');
        soundBtn.style.opacity = soundOn ? '1' : '0.55';
        if (soundOn) beep();
      });
    }

    // ---------- cross-tab sync ----------

    try {
      if (window.BroadcastChannel) {
        var syncChannel = new BroadcastChannel('kb-notifications');
        syncChannel.addEventListener('message', function (event) {
          var data = event.data || {};
          if (typeof data.unread === 'number') applyUnread(data.unread);
          if (data.reload) fetchNew(true);
        });
      }
    } catch (e) {}

    window.addEventListener('storage', function (event) {
      if (event.key !== 'kb-notif-sync' || !event.newValue) return;
      try {
        var data = JSON.parse(event.newValue);
        if (typeof data.unread === 'number') applyUnread(data.unread);
        if (data.lastId && data.lastId > lastId) lastId = data.lastId;
      } catch (e) {}
    });

    // ---------- boot ----------

    applyUnread(unread);
    startPolling();
    connectEcho();

    // Pages that show a list should refresh it when the tab comes back.
    document.addEventListener('visibilitychange', function () {
      if (!document.hidden) fetchNew(true);
    });

    if (prm) {
      // Reduced motion: toasts still appear, just without the slide animation.
      document.documentElement.classList.add('kb-reduced-motion');
    }
  });
})();
