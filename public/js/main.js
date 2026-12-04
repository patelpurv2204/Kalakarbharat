// ==========================================================
// KalakarBharat — Main JS
// All page data is server-rendered from the database via
// Blade. (The old client-side mock arrays were removed.)
// ==========================================================
// ==========================================================
// KalakarBharat — Main JS (Laravel server-side auth)
// ==========================================================
// KalakarBharat — Main JS (shared across all pages)
// ==========================================================
document.addEventListener('DOMContentLoaded', () => {

  // ---- Sidebar toggle (mobile) ----
  const sidebar = document.querySelector('.sidebar');
  const sidebarToggle = document.querySelector('.sidebar-toggle');
  const sidebarOverlay = document.querySelector('.sidebar-overlay');
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => { sidebar.classList.toggle('is-open'); sidebarOverlay?.classList.toggle('is-open'); });
    sidebarOverlay?.addEventListener('click', () => { sidebar.classList.remove('is-open'); sidebarOverlay.classList.remove('is-open'); });
  }

  // ---- Active sidebar link ----
  const currentPage = window.location.pathname.split('/').pop() || '/';
  document.querySelectorAll('.sidebar-link').forEach(link => {
    const href = link.getAttribute('href');
    if (href && currentPage.includes(href.split('/').pop())) link.classList.add('active');
  });

  // ---- Notifications dropdown ----
  const notifBtn = document.querySelector('.notification-btn');
  const notifDropdown = document.querySelector('.notif-dropdown');
  if (notifBtn && notifDropdown) {
    notifBtn.addEventListener('click', (e) => { e.stopPropagation(); notifDropdown.classList.toggle('is-open'); });
    document.addEventListener('click', () => notifDropdown.classList.remove('is-open'));
  }

  // ---- Footer year ----
  const yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  // ---- Mobile nav toggle (landing page) ----
  const navToggle = document.getElementById('navToggle');
  const header = document.querySelector('.site-header');
  if (navToggle && header) {
    navToggle.addEventListener('click', () => { header.classList.toggle('is-open'); });
    document.querySelectorAll('.main-nav a').forEach(link => { link.addEventListener('click', () => header.classList.remove('is-open')); });
  }

  // ---- Scroll reveal (all animation classes) ----
  if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-visible'); obs.unobserve(e.target); } });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal, .reveal-stagger, .reveal-up, .reveal-left, .reveal-right, .reveal-scale, .reveal-rotate, .story-card, .chat-bubble, .split-inner, .step-content, .step-visual, .faq-item, .how-card, .kalakar-card, .stat-item, .value-card, .team-card, .about-grid, .creator-card').forEach(el => obs.observe(el));
  }

  // ---- Scroll progress ----
  const sp = document.getElementById('scrollProgress');
  if (sp) window.addEventListener('scroll', () => {
    const d = document.documentElement.scrollHeight - window.innerHeight;
    sp.style.width = (d > 0 ? (window.scrollY / d) * 100 : 0) + '%';
  }, { passive: true });

  // ---- Mouse orb ----
  const mo = document.getElementById('mouseOrb');
  const prm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (mo && !prm) {
    let ox = 0, oy = 0, cx = 0, cy = 0;
    document.addEventListener('mousemove', e => { cx = e.clientX; cy = e.clientY; }, { passive: true });
    (function anim() { ox += (cx - ox) * 0.12; oy += (cy - oy) * 0.12; mo.style.left = ox + 'px'; mo.style.top = oy + 'px'; requestAnimationFrame(anim); })();
  }

  // ---- Hero parallax (landing) ----
  if (!prm) {
    const heroVis = document.querySelector('.hero-visual');
    const wraps = document.querySelectorAll('.hero-card-wrap, .chip-wrap');
    if (heroVis && wraps.length) {
      heroVis.addEventListener('mousemove', e => {
        const rect = heroVis.getBoundingClientRect();
        const cx = (e.clientX - rect.left) / rect.width - 0.5;
        const cy = (e.clientY - rect.top) / rect.height - 0.5;
        wraps.forEach(w => { const s = parseFloat(w.dataset.speed) || 2; w.style.transform = `translate(${cx*s*30}px, ${cy*s*30}px)`; });
      });
      heroVis.addEventListener('mouseleave', () => { wraps.forEach(w => { w.style.transform = 'translate(0,0)'; }); });
    }
  }

  // ---- 3D tilt on cards ----
  if (!prm) {
    document.querySelectorAll('.tilt-card').forEach(el => {
      let b;
      el.addEventListener('mouseenter', () => { b = el.getBoundingClientRect(); el.style.transition = 'transform 0.1s ease-out'; });
      el.addEventListener('mousemove', e => { if (!b) b = el.getBoundingClientRect(); const x = (e.clientX-b.left)/b.width-0.5, y = (e.clientY-b.top)/b.height-0.5; el.style.transform = `perspective(700px) rotateX(${(y*-10).toFixed(2)}deg) rotateY(${(x*12).toFixed(2)}deg) translateY(-4px)`; });
      el.addEventListener('mouseleave', () => { el.style.transition = 'transform 0.4s ease'; el.style.transform = 'perspective(700px) rotateX(0) rotateY(0) translateY(0)'; setTimeout(() => { el.style.transition=''; el.style.transform=''; }, 420); });
    });
  }

  // ---- Page transition (logo animation on nav click) ----
  const ptOverlay = document.querySelector('.page-transition');
  if (ptOverlay) {
    const publicPages = ['/', '/about', '/crafts', '/how-it-works', '/stories'];
    document.querySelectorAll('a[href]').forEach(link => {
      const href = link.getAttribute('href');
      if (!href) return;
      const isTarget = publicPages.some(p => href.includes(p));
      if (!isTarget) return;
      link.addEventListener('click', e => {
        const current = window.location.pathname.split('/').pop() || '/';
        const target = href.split('/').pop();
        if (target === current || target === '') return;
        e.preventDefault();
        ptOverlay.querySelectorAll('.pt-particle').forEach((p, i) => {
          const angle = (Math.PI * 2 * i) / 6;
          const dist = 60 + Math.random() * 60;
          const tx = Math.cos(angle) * dist;
          const ty = Math.sin(angle) * dist;
          p.style.setProperty('--tx', tx + 'px');
          p.style.setProperty('--ty', ty + 'px');
          p.style.animation = 'none';
          p.offsetHeight;
          p.style.animation = '';
        });
        ptOverlay.classList.remove('exit');
        ptOverlay.classList.add('active');
        setTimeout(() => {
          ptOverlay.classList.add('exit');
          setTimeout(() => { window.location.href = href; }, 350);
        }, 700);
      });
    });
  }  // ---- Continuous drifting particle field ----
  // (was homepage-only; the #particlesField div already exists on every
  // public page, it just never had JS to populate it)
  const particleField = document.getElementById('particlesField');
  if (particleField && !prm) {
    const colors = ['#6C3CE9', '#FF4D94', '#CFFF4D', '#FF7A45', '#ffffff'];
    const PARTICLE_COUNT = 40;
    for (let i = 0; i < PARTICLE_COUNT; i++) {
      const p = document.createElement('span');
      p.classList.add('particle');
      const size = 2 + Math.random() * 5;
      const x = Math.random() * 100;
      const y = Math.random() * 100;
      const dur = 15 + Math.random() * 25;
      const delay = Math.random() * -30;
      const drift = -30 + Math.random() * 60;
      const color = colors[Math.floor(Math.random() * colors.length)];
      const opacity = 0.15 + Math.random() * 0.35;
      Object.assign(p.style, {
        width: size + 'px', height: size + 'px',
        left: x + '%', top: y + '%',
        background: color, opacity: opacity,
        animation: 'particle-drift ' + dur + 's ' + delay + 's ease-in-out infinite'
      });
      p.style.setProperty('--drift-x', drift + 'px');
      p.style.setProperty('--drift-y', (-40 - Math.random() * 80) + 'px');
      particleField.appendChild(p);
    }
    if (!document.getElementById('particle-keyframes')) {
      const style = document.createElement('style');
      style.id = 'particle-keyframes';
      style.textContent = '@keyframes particle-drift { 0% { transform: translate(0,0) scale(1); opacity: var(--o,0.25); } 25% { transform: translate(calc(var(--drift-x,20px) * 0.5), calc(var(--drift-y,-50px) * 0.5)) scale(1.3); opacity: calc(var(--o,0.25) * 1.4); } 50% { transform: translate(var(--drift-x,20px), var(--drift-y,-50px)) scale(0.8); opacity: var(--o,0.25); } 75% { transform: translate(calc(var(--drift-x,20px) * 0.3), calc(var(--drift-y,-50px) * 0.8)) scale(1.1); opacity: calc(var(--o,0.25) * 0.8); } 100% { transform: translate(0,0) scale(1); opacity: var(--o,0.25); } }';
      document.head.appendChild(style);
    }
  }

  // ---- Cursor glow follower ----
  // (was homepage-only; #cursorGlow div already exists on every public page)
  const cursorGlow = document.getElementById('cursorGlow');
  if (cursorGlow && !prm) {
    let gmx = 0, gmy = 0, gcx = 0, gcy = 0, gVisible = false;
    document.addEventListener('mousemove', e => {
      gmx = e.clientX; gmy = e.clientY;
      if (!gVisible) { gVisible = true; cursorGlow.classList.add('active'); }
    }, { passive: true });
    document.addEventListener('mouseleave', () => { gVisible = false; cursorGlow.classList.remove('active'); });
    (function animGlow() {
      gcx += (gmx - gcx) * 0.08;
      gcy += (gmy - gcy) * 0.08;
      cursorGlow.style.transform = 'translate(' + (gcx - 150) + 'px, ' + (gcy - 150) + 'px)';
      requestAnimationFrame(animGlow);
    })();
  }

  // ---- Subtle scroll parallax on decorative orbs/blobs ----
  // (was homepage-only; .orb and .morph-blob already exist on every public page)
  if (!prm) {
    const orbs = document.querySelectorAll('.orb');
    const blobs = document.querySelectorAll('.morph-blob');
    if (orbs.length || blobs.length) {
      window.addEventListener('scroll', () => {
        const sy = window.scrollY;
        orbs.forEach((o, i) => { o.style.transform = 'translateY(' + (sy * 0.015 * (i + 1)) + 'px)'; });
        blobs.forEach((b, i) => { b.style.transform = 'translateY(' + (sy * 0.008 * (i + 1)) + 'px)'; });
      }, { passive: true });
    }
  }
});
