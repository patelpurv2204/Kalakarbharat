<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KalakarBharat')</title>
    <script>
        try { var t = localStorage.getItem('kb-theme'); if (t) document.documentElement.setAttribute('data-theme', t); } catch (e) {}
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect rx='20' width='100' height='100' fill='%236C3CE9'/><text x='50' y='68' text-anchor='middle' font-size='55' font-family='sans-serif' font-weight='800' fill='white'>K</text></svg>">
    @if (file_exists(public_path('build/manifest.json')))
        @vite('resources/js/app.js')
    @endif
    <style>
        .kb-toasts { position: fixed; right: 18px; bottom: 18px; z-index: 9999; display: grid; gap: 10px; max-width: 340px; }
        .kb-toast { background: var(--paper, #fff); color: var(--ink, #231b3d); border: 1px solid var(--line, #e5e0f5); border-left: 4px solid var(--violet, #6c3ce9); border-radius: 12px; padding: 12px 14px; box-shadow: 0 18px 40px rgba(35, 27, 61, 0.18); cursor: pointer; animation: kb-toast-in 0.22s ease-out; }
        .kb-toast strong { display: block; font-size: 0.86rem; margin-bottom: 3px; }
        .kb-toast p { margin: 0; font-size: 0.78rem; color: var(--ink-soft, #6b6484); line-height: 1.45; }
        .kb-reduced-motion .kb-toast { animation: none; }
        .notif-panel[hidden] { display: none !important; }
        @keyframes kb-toast-in { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 640px) { .kb-toasts { left: 12px; right: 12px; max-width: none; } }
    </style>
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
                @include('components.application-notifications')
            </div>
        </header>

        <main class="main">
            <div class="container">
                @auth
                    @unless(auth()->user()->hasVerifiedEmail())
                        <div class="alert verify-banner">
                            <div class="verify-banner-text">
                                <strong>Confirm your email to unlock everything.</strong>
                                <span>We sent a verification link to {{ auth()->user()->email }}. Check your inbox (and spam), or send it again.</span>
                            </div>
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">Resend link</button>
                            </form>
                        </div>
                    @endunless
                @endauth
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
            window.kbRealtime = {
                enabled: {{ config('broadcasting.default') === 'reverb' ? 'true' : 'false' }},
                key: @json(config('broadcasting.connections.reverb.key')),
                host: @json(config('broadcasting.connections.reverb.options.host')),
                port: {{ (int) config('broadcasting.connections.reverb.options.port', 8080) }},
                scheme: @json(config('broadcasting.connections.reverb.options.scheme', 'http')),
                channels: @json($kbRealtimeChannels ?? []),
            };
        </script>
        <script src="{{ asset('js/notifications.js') }}?v={{ filemtime(public_path('js/notifications.js')) }}"></script>
        <script src="{{ asset('js/dashboard.js') }}"></script>
        @yield('scripts')
    </body>
</html>
