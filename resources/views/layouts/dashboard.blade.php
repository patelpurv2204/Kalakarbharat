<!DOCTYPE html>
<html lang="en" data-theme="{{ session('theme', 'light') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KalakarBharat')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect rx='20' width='100' height='100' fill='%236C3CE9'/><text x='50' y='68' text-anchor='middle' font-size='55' font-family='sans-serif' font-weight='800' fill='white'>K</text></svg>">
    @yield('head')
</head>
<body>
    <div class="app">
        {{-- Sidebar --}}
        @include('components.sidebar')

        <header class="topbar">
            <button class="btn-icon sidebar-toggle" onclick="document.querySelector('.app').classList.toggle('sidebar-open')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
            <div class="topbar-actions">
                <button class="btn-icon notification-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="notification-dot"></span>
                </button>
                <button class="btn-icon dark-toggle" id="darkToggle" onclick="toggleDarkMode()" aria-label="Toggle dark mode">
                    <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/></svg>
                </button>
            </div>
        </header>

        <main class="main-content">
            @yield('content')
        </main>
    </div>

    {{-- Mobile Bottom Nav --}}
    @include('components.mobile-nav')

    <script src="{{ asset('js/main.js') }}"></script>
    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('kb-theme', next);
        }
        // Restore theme
        (function() {
            const saved = localStorage.getItem('kb-theme');
            if (saved) document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>
    @yield('scripts')
</body>
</html>
