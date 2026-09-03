/* ==========================================================
   KalakarBharat — Shared Components (JS injection)
   Include this script on every page. It replaces placeholder
   divs with the real header, footer, loading screen, etc.

   Required placeholders in each page's <body>:
     <div id="siteHeader"></div>      — injected before <main>
     <div id="siteFooter"></div>      — injected after </main>
     <div id="loadingScreen"></div>   — loading overlay
     <div id="scrollToTop"></div>     — scroll-to-top button
   ========================================================== */
(function () {
  'use strict';

  /* ---------- helpers ---------- */
  const $ = (sel, ctx) => (ctx || document).querySelector(sel);
  const page = location.pathname.split('/').pop() || '/';
  const isActive = (href) => {
    const target = href.split('/').pop();
    return target === page ? ' is-active' : '';
  };

  /* ---------- dark mode (before anything renders) ---------- */
  const html = document.documentElement;
  const saved = localStorage.getItem('kb-theme');
  if (saved) html.setAttribute('data-theme', saved);
  else if (window.matchMedia('(prefers-color-scheme: dark)').matches)
    html.setAttribute('data-theme', 'dark');

  /* ---------- header ---------- */
  const headerHTML = `
<header class="site-header" id="top">
  <div class="header-row">
    <a class="logo" href="/"><span class="logo-mark">K</span><span class="logo-text">Kalakar<em>Bharat</em></span></a>
    <nav class="main-nav">
      <a href="/crafts"${isActive('/crafts')}>Crafts</a>
      <a href="/how-it-works"${isActive('/how-it-works')}>How it works</a>
      <a href="/about"${isActive('/about')}>About</a>
      <a href="/stories"${isActive('/stories')}>Stories</a>
    </nav>
    <button class="dark-toggle" id="darkToggle" aria-label="Toggle dark mode">
      <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
    </button>
    <div class="header-actions" id="headerActions">
      <a class="btn btn-ghost" href="/login">Log in</a>
      <a class="btn btn-primary" href="/register">Join free</a>
    </div>
    <button class="nav-toggle" id="navToggle"><span></span><span></span><span></span></button>
  </div>
</header>`;

  /* ---------- footer ---------- */
  const footerHTML = `
<footer class="site-footer">
  <div class="footer-grid">
    <div class="footer-brand">
      <a class="logo" href="/"><span class="logo-mark" style="background:var(--lime);color:var(--ink)">K</span><span class="logo-text">Kalakar<em>Bharat</em></span></a>
      <p>Real kaam for India's next-gen creators.</p>
    </div>
    <div class="footer-col">
      <h4>Platform</h4>
      <a href="/crafts">Crafts</a>
      <a href="/how-it-works">How it works</a>
      <a href="/brand/discover">Creator cards</a>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <a href="/about">About</a>
      <a href="#">Trust &amp; escrow</a>
      <a href="#">Careers</a>
    </div>
    <div class="footer-col">
      <h4>Follow</h4>
      <a href="#">Instagram</a>
      <a href="#">LinkedIn</a>
      <a href="#">X / Twitter</a>
    </div>
  </div>
  <div class="footer-bottom"><p>&copy; <span id="year"></span> KalakarBharat. Made for kalakars, everywhere.</p></div>
</footer>`;

  /* ---------- loading screen ---------- */
  const loadingHTML = `
<div class="loading-logo"><span class="logo-mark">K</span><span class="logo-text">Kalakar<em>Bharat</em></span></div>
<div class="ls-bar"></div>`;

  /* ---------- scroll-to-top ---------- */
  const scrollTopHTML = `
<button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
</button>`;

  /* ---------- inject ---------- */
  const inject = (id, html) => {
    const el = document.getElementById(id);
    if (el) el.innerHTML = html;
  };
  inject('siteHeader', headerHTML);
  inject('siteFooter', footerHTML);
  inject('loadingScreen', loadingHTML);
  inject('scrollToTop', scrollTopHTML);

  // Add loading-screen class to the wrapper so it gets fixed positioning
  const lsWrapper = document.getElementById('loadingScreen');
  if (lsWrapper) lsWrapper.classList.add('loading-screen');

  /* ---------- post-inject wiring ---------- */

  // Dark mode toggle
  const toggle = document.getElementById('darkToggle');
  if (toggle) {
    toggle.addEventListener('click', () => {
      const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      html.setAttribute('data-theme', next);
      localStorage.setItem('kb-theme', next);
    });
  }

  // Loading screen dismiss
  setTimeout(() => {
    const ls = document.getElementById('loadingScreen');
    if (ls) ls.classList.add('hidden');
  }, 1500);
  // Safety fallback
  setTimeout(() => {
    const ls = document.getElementById('loadingScreen');
    if (ls && !ls.classList.contains('hidden')) ls.classList.add('hidden');
  }, 4000);

  // Scroll to top
  const scrollBtn = document.getElementById('scrollTop');
  if (scrollBtn) {
    window.addEventListener('scroll', () => {
      scrollBtn.classList.toggle('visible', window.scrollY > 500);
    }, { passive: true });
    scrollBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Mobile nav toggle
  const navToggle = document.getElementById('navToggle');
  const header = document.querySelector('.site-header');
  if (navToggle && header) {
    navToggle.addEventListener('click', () => header.classList.toggle('is-open'));
  }

  // Footer year
  const yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  // Auth-aware header actions
  const actionsEl = document.getElementById('headerActions');
  if (actionsEl) {
    try {
      const user = JSON.parse(localStorage.getItem('kalakar_user'));
      if (user) {
        const route =
          user.role === 'brand' ? '/brand/dashboard' :
          user.role === 'admin' ? '/admin/dashboard' :
          '/creator/dashboard';
        actionsEl.innerHTML = '<a class="btn btn-ghost" href="' + route + '">My Dashboard</a>';
      }
    } catch {}
  }

  // Scroll reveal observer
  if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver(
      (entries) => entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('is-visible'); obs.unobserve(e.target); }
      }),
      { threshold: 0.12 }
    );
    document.querySelectorAll('.reveal').forEach((el) => obs.observe(el));
  }
})();
