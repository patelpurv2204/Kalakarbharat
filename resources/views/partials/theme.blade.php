{{--
    Colour theme: one initialiser for every layout.

    Loaded in <head> so the saved theme is applied before the first paint.
    The toggle is handled once, by delegation, so a page can never end up
    with two click listeners fighting each other (which flipped the theme
    twice per click and made the button look dead).
--}}
<script>
(function () {
  var root = document.documentElement;

  function readStored() {
    try {
      var saved = localStorage.getItem('kb-theme');
      if (saved === 'dark' || saved === 'light') return saved;
    } catch (e) {}
    return null;
  }

  function readCookie() {
    var match = document.cookie.match(/(?:^|;\s*)kb-theme=(dark|light)/);
    return match ? match[1] : null;
  }

  function systemTheme() {
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function syncButtons(theme) {
    document.querySelectorAll('.dark-toggle').forEach(function (btn) {
      btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
      btn.setAttribute('title', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
    });
  }

  function apply(theme) {
    root.setAttribute('data-theme', theme);
    root.style.colorScheme = theme;
    syncButtons(theme);
    return theme;
  }

  function persist(theme) {
    try { localStorage.setItem('kb-theme', theme); } catch (e) {}
    // The cookie lets Blade render the right theme on the next request,
    // so there is no light flash while the page loads.
    document.cookie = 'kb-theme=' + theme + '; path=/; max-age=31536000; SameSite=Lax';
  }

  window.toggleDarkMode = function () {
    var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    persist(apply(next));
    return next;
  };

  // Saved choice → cookie (server-rendered) → operating-system preference.
  apply(readStored() || readCookie() || systemTheme());

  document.addEventListener('DOMContentLoaded', function () {
    syncButtons(root.getAttribute('data-theme'));
  });

  // Follow the OS while the user has not made an explicit choice.
  if (window.matchMedia) {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (event) {
      if (!readStored()) apply(event.matches ? 'dark' : 'light');
    });
  }

  // One delegated handler for every toggle on the page.
  document.addEventListener('click', function (event) {
    var btn = event.target.closest ? event.target.closest('.dark-toggle') : null;
    if (!btn) return;
    event.preventDefault();
    window.toggleDarkMode();
  });
})();
</script>
