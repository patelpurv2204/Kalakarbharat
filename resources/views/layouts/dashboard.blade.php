<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KalakarBharat')</title>
    <script>
        try { var t = localStorage.getItem('kb-theme'); if (t) document.documentElement.setAttribute('data-theme', t); } catch (e) {}
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect rx='20' width='100' height='100' fill='%236C3CE9'/><text x='50' y='68' text-anchor='middle' font-size='55' font-family='sans-serif' font-weight='800' fill='white'>K</text></svg>">
    @yield('head')
</head>
<body>
    <div class="app">
        @include('components.sidebar')
        <div class="overlay" onclick="toggleSidebar(false)"></div>

        <header class="topbar">
            <button class="icon-btn menu-btn" onclick="toggleSidebar()" aria-label="Open menu"><x-icon name="menu" /></button>
            <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
            <button class="icon-btn theme-btn" onclick="toggleTheme()" aria-label="Toggle dark mode">
                <x-icon name="moon" class="icon-moon" />
                <x-icon name="sun" class="icon-sun" />
            </button>
            <div id="notifSwitcher" class="notif-switch">
                @include('components.notif-head', ['recent' => 5])
            </div>
        </header>

        <main class="main">
            <div class="container">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @include('components.mobile-nav')

            <script>
            window.kbNotif = window.kbNotif || {};
            window.kbNotif.unread = function () {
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
            };
            window.kbNotif.unread();
        </script>
        <script src="{{ asset('js/dashboard.js') }}"></script>
        @yield('scripts')
    </body>
</html>
