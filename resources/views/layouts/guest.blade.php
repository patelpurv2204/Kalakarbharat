<!DOCTYPE html>
@php
    $theme = in_array(request()->cookie('kb-theme'), ['dark', 'light'], true)
        ? request()->cookie('kb-theme')
        : 'light';
@endphp
<html lang="en" data-theme="{{ $theme }}">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
@include('partials.theme')
<title>@yield('title', 'KalakarBharat — Get Discovered. Get Paid. Get Kaam.')</title>
<meta name="description" content="@yield('description', 'KalakarBharat connects India'.'s next-gen creators directly with startups.')">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
<link rel="stylesheet" href="{{ asset('css/mobile.css') }}?v={{ filemtime(public_path('css/mobile.css')) }}">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect rx='20' width='100' height='100' fill='%236C3CE9'/><text x='50' y='68' text-anchor='middle' font-size='55' font-family='sans-serif' font-weight='800' fill='white'>K</text></svg>">
@yield('head')
@stack('head')
{{-- Dark theme loads last so page-specific styles cannot override its tokens. --}}
<link rel="stylesheet" href="{{ asset('css/dark.css') }}?v={{ filemtime(public_path('css/dark.css')) }}">
</head>
<body>
<header class="site-header" id="top">
  <div class="header-row">
    <a class="logo" href="{{ route('home') }}"><span class="logo-mark">K</span><span class="logo-text">Kalakar<em>Bharat</em></span></a>
    <nav class="main-nav">
      <a href="{{ route('crafts') }}" class="{{ request()->routeIs('crafts') ? 'is-active' : '' }}">Crafts</a>
      <a href="{{ route('how-it-works') }}" class="{{ request()->routeIs('how-it-works') ? 'is-active' : '' }}">How it works</a>
      <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'is-active' : '' }}">About</a>
      <a href="{{ route('stories') }}" class="{{ request()->routeIs('stories') ? 'is-active' : '' }}">Stories</a>
    </nav>
    <button class="dark-toggle" id="darkToggle" aria-label="Toggle dark mode">
      <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
    </button>
    <div class="header-actions" id="headerActions">
      @php $u = auth()->user(); @endphp
      @if($u)
        <a class="btn btn-primary" href="{{ $u->role === 'creator' ? route('creator.dashboard') : ($u->role === 'brand' ? route('brand.dashboard') : route('admin.dashboard')) }}">Dashboard</a>
      @else
        <a class="btn btn-ghost" href="{{ route('login') }}">Log in</a>
        <a class="btn btn-primary" href="{{ route('register') }}">Join free</a>
      @endif
    </div>
    <button class="nav-toggle" id="navToggle"><span></span><span></span><span></span></button>
  </div>
</header>

<main>
  @yield('content')
</main>

<footer class="site-footer">
  <div class="footer-grid">
    <div class="footer-brand">
      <a class="logo" href="{{ route('home') }}"><span class="logo-mark" style="background:var(--lime);color:var(--ink)">K</span><span class="logo-text">Kalakar<em>Bharat</em></span></a>
      <p>Real kaam for India's next-gen creators.</p>
    </div>
    <div class="footer-col">
      <h4>Platform</h4>
      <a href="{{ route('crafts') }}">Crafts</a>
      <a href="{{ route('how-it-works') }}">How it works</a>
      <a href="{{ route('about') }}">About</a>
      <a href="{{ route('stories') }}">Stories</a>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <a href="{{ route('about') }}">About</a>
      <a href="{{ route('terms') }}">Terms of Service</a>
      <a href="{{ route('privacy') }}">Privacy Policy</a>
    </div>
    <div class="footer-col">
      <h4>For Startups</h4>
      <a href="{{ route('register') }}">Post a Kaam</a>
      <a href="{{ route('how-it-works') }}">How it works</a>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; {{ date('Y') }} KalakarBharat. Built for India's creator economy.</p>
    <p class="footer-credit"><a href="{{ route('credits') }}">Photo credits</a></p>
  </div>
</footer>

<button class="scroll-top" id="scrollTop" aria-label="Scroll to top"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg></button>

<script>
(function() {
  // Nav toggle
  document.getElementById('navToggle')?.addEventListener('click', () => {
    document.querySelector('.site-header').classList.toggle('is-open');
  });

  // Scroll to top
  const st = document.getElementById('scrollTop');
  if (st) {
    window.addEventListener('scroll', () => {
      st.classList.toggle('visible', window.scrollY > 300);
    });
    st.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // Close nav on link click
  document.querySelectorAll('.main-nav a').forEach(link => {
    link.addEventListener('click', () => document.querySelector('.site-header')?.classList.remove('is-open'));
  });
})();
</script>
@yield('scripts')
@stack('scripts')
<script src="{{ asset('js/viral-scroll.js') }}"></script>
</body>
</html>
