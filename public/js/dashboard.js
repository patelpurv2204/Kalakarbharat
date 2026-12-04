// KalakarBharat — Dashboard JS (logged-in pages only)
(function () {
  var root = document.documentElement;

  // Dark / light theme
  window.toggleTheme = function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('kb-theme', next); } catch (e) {}
  };

  // Mobile sidebar
  window.toggleSidebar = function (open) {
    var app = document.querySelector('.app');
    if (!app) return;
    if (typeof open === 'boolean') app.classList.toggle('sidebar-open', open);
    else app.classList.toggle('sidebar-open');
  };
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') window.toggleSidebar(false);
  });

  document.addEventListener('DOMContentLoaded', function () {
    // Campaign craft filter
    var filters = document.querySelectorAll('[data-filter]');
    filters.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var value = btn.getAttribute('data-filter');
        filters.forEach(function (b) { b.classList.toggle('active', b === btn); });
        var shown = 0;
        document.querySelectorAll('[data-craft]').forEach(function (card) {
          var match = value === 'all' || card.getAttribute('data-craft') === value;
          card.hidden = !match;
          if (match) shown++;
        });
        var none = document.getElementById('filterEmpty');
        if (none) none.hidden = shown !== 0;
      });
    });

    // Keep chat scrolled to the newest message
    var chat = document.getElementById('chatBody');
    if (chat) chat.scrollTop = chat.scrollHeight;
  });
})();
