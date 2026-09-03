// ==========================================================
// KalakarBharat — Mock Data
// ==========================================================
const CREATORS = [
  { id: 1, name: 'Ritu Deshpande', email: 'ritu@creator.in', role: 'illustration', city: 'Pune', craft: 'illustration', kaam: 42, rating: 4.9, earnings: 285000, avatar: ['#6C3CE9','#FF4D94'], level: 12, bio: 'Award-winning illustrator specializing in brand characters and editorial illustration.', skills: ['Character Design', 'Editorial', 'Brand Identity'], joined: '2024-03-15', status: 'active', completionRate: 96, responseTime: '< 2hr' },
  { id: 2, name: 'Anmol Sethi', email: 'anmol@creator.in', role: 'video', city: 'Indore', craft: 'video', kaam: 31, rating: 4.8, earnings: 198000, avatar: ['#CFFF4D','#6C3CE9'], level: 9, bio: 'Motion graphics and video editing wizard.', skills: ['After Effects', 'Premiere Pro', 'Motion Graphics'], joined: '2024-05-20', status: 'active', completionRate: 92, responseTime: '< 4hr' },
  { id: 3, name: 'Kavya Nair', email: 'kavya@creator.in', role: 'design', city: 'Kochi', craft: 'design', kaam: 58, rating: 5.0, earnings: 412000, avatar: ['#FF4D94','#FF7A45'], level: 15, bio: 'Brand identity and visual design specialist.', skills: ['Brand Identity', 'UI Design', 'Print Design'], joined: '2023-11-08', status: 'active', completionRate: 99, responseTime: '< 1hr' },
  { id: 4, name: 'Farhan Ali', email: 'farhan@creator.in', role: 'writing', city: 'Lucknow', craft: 'writing', kaam: 24, rating: 4.7, earnings: 142000, avatar: ['#6C3CE9','#CFFF4D'], level: 7, bio: 'Creative copywriter with a knack for punchy brand voices.', skills: ['Brand Voice', 'Ad Copy', 'Content Strategy'], joined: '2024-07-01', status: 'active', completionRate: 88, responseTime: '< 6hr' },
  { id: 5, name: 'Sneha Kulkarni', email: 'sneha@creator.in', role: 'photo', city: 'Nagpur', craft: 'photo', kaam: 37, rating: 4.9, earnings: 267000, avatar: ['#FF7A45','#6C3CE9'], level: 11, bio: 'Product and lifestyle photographer.', skills: ['Product Photography', 'Lifestyle', 'Retouching'], joined: '2024-01-12', status: 'active', completionRate: 94, responseTime: '< 3hr' },
  { id: 6, name: 'Rohan Bose', email: 'rohan@creator.in', role: 'audio', city: 'Kolkata', craft: 'audio', kaam: 19, rating: 4.6, earnings: 98000, avatar: ['#CFFF4D','#FF4D94'], level: 6, bio: 'Jingles, background scores, and podcast intros.', skills: ['Jingles', 'Background Score', 'Sound Design'], joined: '2024-08-15', status: 'active', completionRate: 85, responseTime: '< 8hr' },
  { id: 7, name: 'Ayesha Khan', email: 'ayesha@creator.in', role: 'animation', city: 'Hyderabad', craft: 'animation', kaam: 46, rating: 4.9, earnings: 356000, avatar: ['#FF4D94','#6C3CE9'], level: 13, bio: 'Explainer videos and character animation.', skills: ['Explainer Videos', 'Character Animation', 'SVG Animation'], joined: '2023-12-05', status: 'active', completionRate: 97, responseTime: '< 2hr' },
  { id: 8, name: 'Vikram Solanki', email: 'vikram@creator.in', role: 'uiux', city: 'Ahmedabad', craft: 'uiux', kaam: 63, rating: 5.0, earnings: 489000, avatar: ['#6C3CE9','#FF7A45'], level: 16, bio: 'Full-stack product design.', skills: ['Figma', 'Prototyping', 'User Research'], joined: '2023-09-20', status: 'active', completionRate: 98, responseTime: '< 1hr' },
  { id: 9, name: 'Ira Menon', email: 'ira@creator.in', role: 'brand', city: 'Bengaluru', craft: 'brand', kaam: 51, rating: 4.8, earnings: 378000, avatar: ['#FF7A45','#CFFF4D'], level: 14, bio: 'Full brand identity packages.', skills: ['Logo Design', 'Brand Guidelines', 'Style Systems'], joined: '2024-02-10', status: 'active', completionRate: 95, responseTime: '< 3hr' },
  { id: 10, name: 'Devansh Rao', email: 'devansh@creator.in', role: 'social', city: 'Jaipur', craft: 'social', kaam: 28, rating: 4.7, earnings: 167000, avatar: ['#CFFF4D','#6C3CE9'], level: 8, bio: 'Scroll-stopping social media templates.', skills: ['Instagram Carousels', 'Reels Covers', 'Story Templates'], joined: '2024-06-01', status: 'active', completionRate: 90, responseTime: '< 4hr' },
];
const CAMPAIGNS = [
  { id: 1, title: 'Brand Identity for FinLeap', startup: 'FinLeap', startupId: 1, budget: 45000, craft: 'brand', deadline: '2026-09-15', status: 'open', applicants: 8, description: 'Need a complete brand identity for our fintech startup — logo, colors, typography, and a 12-page brand guideline.', tags: ['Logo', 'Brand Guidelines', 'Typography'], deliverables: ['Logo (primary + variations)', 'Color palette', 'Typography system', '12-page brand guideline PDF', 'Social media templates'] },
  { id: 2, title: 'Explainer Video for HealthSync', startup: 'HealthSync', startupId: 2, budget: 60000, craft: 'animation', deadline: '2026-09-20', status: 'open', applicants: 12, description: '60-second animated explainer video for our health tracking app.', tags: ['2D Animation', 'Explainer', 'Voiceover'], deliverables: ['60-sec animated video', 'Script review', 'Two revision rounds'] },
  { id: 3, title: 'Social Media Kit for BrewBox', startup: 'BrewBox', startupId: 3, budget: 25000, craft: 'social', deadline: '2026-09-10', status: 'in-progress', applicants: 5, assignedTo: 10, description: 'Monthly social media templates for Instagram and LinkedIn.', tags: ['Instagram', 'Templates', 'Minimal'], deliverables: ['20 post templates', '10 story templates', '5 reels covers'] },
  { id: 4, title: 'Product Photography for StyleNest', startup: 'StyleNest', startupId: 4, budget: 35000, craft: 'photo', deadline: '2026-09-12', status: 'in-progress', applicants: 3, assignedTo: 5, description: '20 product shots for our home decor e-commerce site.', tags: ['E-commerce', 'Lifestyle', 'Retouching'], deliverables: ['20 product shots (white bg)', '10 lifestyle shots', 'Full retouching'] },
  { id: 5, title: 'Website Copy for NovaPay', startup: 'NovaPay', startupId: 5, budget: 18000, craft: 'writing', deadline: '2026-09-08', status: 'completed', applicants: 6, assignedTo: 4, description: 'Landing page copy, about us page, and 5 blog posts.', tags: ['Copywriting', 'Blog', 'Landing Page'], deliverables: ['Landing page copy', 'About us page', '5 blog posts (1000 words each)'] },
  { id: 6, title: 'UI/UX Redesign for ParkEasy', startup: 'ParkEasy', startupId: 6, budget: 80000, craft: 'uiux', deadline: '2026-09-25', status: 'open', applicants: 15, description: 'Full app redesign — iOS and Android.', tags: ['Mobile App', 'Figma', 'Prototyping'], deliverables: ['Wireframes', 'Hi-fi mockups', 'Interactive prototype', 'Design system'] },
  { id: 7, title: 'Jingle for FitClub', startup: 'FitClub', startupId: 7, budget: 15000, craft: 'audio', deadline: '2026-09-18', status: 'completed', applicants: 4, assignedTo: 6, description: '30-second jingle for our fitness app intro.', tags: ['Jingle', 'Music', 'Intro'], deliverables: ['30-sec jingle', 'Background track', ' stems file'] },
  { id: 8, title: 'Illustration Set for KidsLearn', startup: 'KidsLearn', startupId: 8, budget: 55000, craft: 'illustration', deadline: '2026-09-22', status: 'open', applicants: 9, description: '30 character illustrations for our children\'s education platform.', tags: ['Character Design', 'Education', 'Colorful'], deliverables: ['30 character illustrations', 'Style guide', 'Source files'] },
  { id: 9, title: 'Motion Graphics for ZapPay', startup: 'ZapPay', startupId: 1, budget: 42000, craft: 'animation', deadline: '2026-09-28', status: 'open', applicants: 7, description: 'Animated icons and micro-interactions for our payment app.', tags: ['Lottie', 'Micro-interactions', 'Icons'], deliverables: ['15 animated icons', '5 micro-interactions', 'Lottie files'] },
  { id: 10, title: 'Brand Refresh for TeaChai', startup: 'TeaChai', startupId: 3, budget: 32000, craft: 'brand', deadline: '2026-10-01', status: 'open', applicants: 4, description: 'Update our existing brand identity for a more modern feel.', tags: ['Rebrand', 'Modern', 'Minimal'], deliverables: ['Updated logo', 'New color palette', 'Brand guidelines v2'] },
];
const APPLICATIONS = [
  { id: 1, campaignId: 1, creatorId: 9, status: 'pending', appliedAt: '2026-08-25', message: 'Ira here — I\'d love to work on this!', portfolio: 'Brand guidelines for FinNovate, logo system for PaySimple' },
  { id: 2, campaignId: 1, creatorId: 3, status: 'pending', appliedAt: '2026-08-24', message: 'Hi FinLeap! I\'m Kavya.', portfolio: 'Brand identity for Zerodha, visual system for Razorpay' },
  { id: 3, campaignId: 3, creatorId: 10, status: 'accepted', appliedAt: '2026-08-20', message: 'Hey BrewBox! I love your brand aesthetic.', portfolio: 'Social kits for Cred, Groww, PhonePe' },
  { id: 4, campaignId: 4, creatorId: 5, status: 'accepted', appliedAt: '2026-08-18', message: 'Sneha here — product photography is my specialty.', portfolio: 'Product shots for Urban Ladder, Pepperfry' },
  { id: 5, campaignId: 5, creatorId: 4, status: 'completed', appliedAt: '2026-08-15', message: 'Hi NovaPay! I can write copy that converts.', portfolio: 'Website copy for PhonePe, blog series for Groww' },
  { id: 6, campaignId: 2, creatorId: 7, status: 'pending', appliedAt: '2026-08-26', message: 'Ayesha here! Explainer videos are my bread and butter.', portfolio: 'Explainer for Practo, health app promo for 1mg' },
  { id: 7, campaignId: 7, creatorId: 6, status: 'completed', appliedAt: '2026-08-10', message: 'Hey FitClub! I produce energetic, motivating tracks.', portfolio: 'Jingle for Cult.fit, bgm for Cult Sport' },
  { id: 8, campaignId: 6, creatorId: 8, status: 'pending', appliedAt: '2026-08-27', message: 'Vikram here — I\'d love to redesign ParkEasy.', portfolio: 'App redesign for Ola, ixigo, Zomato' },
];
const PROJECTS = [
  { id: 1, campaignId: 5, creatorId: 4, startupId: 5, status: 'completed', startDate: '2026-08-16', endDate: '2026-09-05', milestones: [
    { name: 'First draft of landing page copy', status: 'completed', dueDate: '2026-08-22' },
    { name: 'About us page + revisions', status: 'completed', dueDate: '2026-08-28' },
    { name: 'Blog posts 1-3', status: 'completed', dueDate: '2026-09-01' },
    { name: 'Blog posts 4-5 + final review', status: 'completed', dueDate: '2026-09-05' },
  ]},
  { id: 2, campaignId: 7, creatorId: 6, startupId: 7, status: 'completed', startDate: '2026-08-11', endDate: '2026-08-28', milestones: [
    { name: 'Initial concept + mood board', status: 'completed', dueDate: '2026-08-15' },
    { name: 'First draft jingle', status: 'completed', dueDate: '2026-08-20' },
    { name: 'Final mix + stems', status: 'completed', dueDate: '2026-08-28' },
  ]},
  { id: 3, campaignId: 3, creatorId: 10, startupId: 3, status: 'in-progress', startDate: '2026-08-21', endDate: '2026-09-10', milestones: [
    { name: 'Mood board + style direction', status: 'completed', dueDate: '2026-08-25' },
    { name: 'Post templates (first 10)', status: 'completed', dueDate: '2026-09-01' },
    { name: 'Story templates + reels covers', status: 'in-progress', dueDate: '2026-09-06' },
    { name: 'Final delivery + source files', status: 'pending', dueDate: '2026-09-10' },
  ]},
  { id: 4, campaignId: 4, creatorId: 5, startupId: 4, status: 'in-progress', startDate: '2026-08-19', endDate: '2026-09-12', milestones: [
    { name: 'Shot list + planning', status: 'completed', dueDate: '2026-08-22' },
    { name: 'White bg product shots (20)', status: 'in-progress', dueDate: '2026-09-01' },
    { name: 'Lifestyle shots (10)', status: 'pending', dueDate: '2026-09-08' },
    { name: 'Retouching + final delivery', status: 'pending', dueDate: '2026-09-12' },
  ]},
];
const PAYMENTS = [
  { id: 1, campaignId: 5, creatorId: 4, startupId: 5, amount: 18000, fee: 900, net: 17100, status: 'released', paidAt: '2026-09-06', method: 'Bank Transfer' },
  { id: 2, campaignId: 7, creatorId: 6, startupId: 7, amount: 15000, fee: 750, net: 14250, status: 'released', paidAt: '2026-08-29', method: 'UPI' },
  { id: 3, campaignId: 3, creatorId: 10, startupId: 3, amount: 12500, fee: 625, net: 11875, status: 'escrow', paidAt: null, method: null },
  { id: 4, campaignId: 4, creatorId: 5, startupId: 4, amount: 17500, fee: 875, net: 16625, status: 'escrow', paidAt: null, method: null },
];
const MESSAGES = [
  { id: 1, from: 'FinLeap', to: 'Ritu D.', campaign: 'Brand Identity for FinLeap', messages: [
    { sender: 'them', text: 'Hey Ritu! Loved your portfolio.', time: '10:30 AM', date: '2026-08-25' },
    { sender: 'you', text: 'Hi! Yes, I\'m available.', time: '10:45 AM', date: '2026-08-25' },
    { sender: 'them', text: 'How about a call tomorrow 3pm?', time: '11:02 AM', date: '2026-08-25' },
  ], unread: 0, online: true },
  { id: 2, from: 'HealthSync', to: 'Ayesha K.', campaign: 'Explainer Video for HealthSync', messages: [
    { sender: 'them', text: 'Ayesha, we need a 60-second explainer.', time: '2:15 PM', date: '2026-08-26' },
    { sender: 'you', text: 'Definitely interested.', time: '2:30 PM', date: '2026-08-26' },
    { sender: 'them', text: 'We\'ll finalize after you share your approach.', time: '3:00 PM', date: '2026-08-26' },
  ], unread: 2, online: false },
  { id: 3, from: 'BrewBox', to: 'Devansh R.', campaign: 'Social Media Kit for BrewBox', messages: [
    { sender: 'them', text: 'Hey Devansh! Quick question.', time: '9:00 AM', date: '2026-08-22' },
    { sender: 'you', text: 'Yes! Stories, carousels, reels covers.', time: '9:12 AM', date: '2026-08-22' },
    { sender: 'them', text: 'Perfect. Let\'s get started!', time: '9:30 AM', date: '2026-08-22' },
    { sender: 'you', text: 'Ready when you are!', time: '9:35 AM', date: '2026-08-22' },
  ], unread: 0, online: true },
];
const NOTIFICATIONS = [
  { id: 1, type: 'application', text: 'New application from Ira Menon', time: '5 min ago', read: false, link: '/campaigns?id=1' },
  { id: 2, type: 'message', text: 'New message from HealthSync', time: '1 hour ago', read: false, link: '/messages' },
  { id: 3, type: 'payment', text: 'Payment of ₹17,100 released', time: '3 hours ago', read: true, link: '/creator/dashboard' },
  { id: 4, type: 'milestone', text: 'Milestone completed: "First draft jingle"', time: '1 day ago', read: true, link: '/campaigns?id=7' },
  { id: 5, type: 'hire', text: 'You\'ve been selected for Social Media Kit!', time: '2 days ago', read: true, link: '/campaigns?id=3' },
];
const REPORTS = {
  monthly: [
    { month: 'Mar', creators: 3200, brands: 380, kaam: 1420, revenue: 1240000 },
    { month: 'Apr', creators: 3450, brands: 400, kaam: 1510, revenue: 1380000 },
    { month: 'May', creators: 3600, brands: 420, kaam: 1580, revenue: 1450000 },
    { month: 'Jun', creators: 3780, brands: 445, kaam: 1650, revenue: 1520000 },
    { month: 'Jul', creators: 3950, brands: 470, kaam: 1720, revenue: 1680000 },
    { month: 'Aug', creators: 4247, brands: 512, kaam: 1847, revenue: 2100000 },
  ],
  topCrafts: [
    { craft: 'Brand Identity', count: 245, revenue: 480000 },
    { craft: 'UI/UX', count: 198, revenue: 520000 },
    { craft: 'Animation', count: 176, revenue: 390000 },
    { craft: 'Illustration', count: 165, revenue: 310000 },
    { craft: 'Video Editing', count: 152, revenue: 280000 },
  ],
  disputes: 3,
  avgResolutionTime: '2.4 days',
  escrowSuccessRate: 99.8,
};

// ==========================================================
// KalakarBharat — Auth Helpers
// ==========================================================
const Auth = {
  getUser() {
    try {
      const raw = localStorage.getItem('kalakar_user');
      return raw ? JSON.parse(raw) : null;
    } catch { return null; }
  },
  isLoggedIn() { return this.getUser() !== null; },
  getRole() { const u = this.getUser(); return u ? u.role : null; },
  getName() { const u = this.getUser(); return u ? u.name : 'Guest'; },
  getEmail() { const u = this.getUser(); return u ? u.email : ''; },

  requireAuth(allowedRoles) {
    const user = this.getUser();
    if (!user) { window.location.href = '/login'; return false; }
    if (allowedRoles && !allowedRoles.includes(user.role)) { this.redirectToDashboard(user.role); return false; }
    return true;
  },
  redirectToDashboard(role) {
    const routes = { creator: '../creator//creator/dashboard', brand: '../startup//brand/dashboard', admin: '../admin//admin/dashboard' };
    window.location.href = routes[role] || '/login';
  },
  logout() { localStorage.removeItem('kalakar_user'); window.location.href = '/'; },
  logoutFromRoot() { localStorage.removeItem('kalakar_user'); window.location.href = '/'; },
  getDashboardRoute() {
    const role = this.getRole();
    const routes = { creator: '../creator//creator/dashboard', brand: '../startup//brand/dashboard', admin: '../admin//admin/dashboard' };
    return routes[role] || '/login';
  },
  getDashboardRouteFromRoot() {
    const role = this.getRole();
    const routes = { creator: '/creator/dashboard', brand: '/brand/dashboard', admin: '/admin/dashboard' };
    return routes[role] || '/login';
  },
  updateLandingHeader() {
    const actionsEl = document.getElementById('headerActions');
    if (!actionsEl) return;
    const user = this.getUser();
    if (user) {
      actionsEl.innerHTML = `<a class="btn btn-ghost" href="${this.getDashboardRouteFromRoot()}">My Dashboard</a>`;
    } else {
      actionsEl.innerHTML = `<a class="btn btn-ghost" href="/login">Log in</a><a class="btn btn-primary" href="/register">Join free</a>`;
    }
  },
  updateLandingCTAs() {
    const user = this.getUser();
    document.querySelectorAll('.hero-cta').forEach(cta => {
      cta.querySelectorAll('a').forEach(link => {
        const href = link.getAttribute('href');
        if (!href) return;
        if (!user && href.includes('dashboard')) link.setAttribute('href', '/register');
        if (user && href.includes('register')) link.setAttribute('href', this.getDashboardRouteFromRoot());
      });
    });
  },
  updateUserUI() {
    const user = this.getUser();
    if (!user) return;
    document.querySelectorAll('.sidebar-user-name').forEach(el => el.textContent = user.name);
    const roleLabels = { creator: `Creator · ${user.craft || 'Multi-craft'}`, brand: 'Startup · Brand', admin: 'Super Admin' };
    document.querySelectorAll('.sidebar-user-role').forEach(el => el.textContent = roleLabels[user.role] || user.role);
    document.querySelectorAll('.sidebar-user .avatar-placeholder').forEach(el => {
      el.textContent = user.name.charAt(0).toUpperCase();
      if (user.role === 'admin') el.style.background = 'linear-gradient(135deg, var(--danger), var(--coral))';
      else if (user.role === 'brand') el.style.background = 'linear-gradient(135deg, var(--pink), var(--coral))';
    });
    document.querySelectorAll('.topbar-avatar').forEach(el => {
      el.textContent = user.name.charAt(0).toUpperCase();
      if (user.role === 'admin') el.style.background = 'linear-gradient(135deg, var(--danger), var(--coral))';
      else if (user.role === 'brand') el.style.background = 'linear-gradient(135deg, var(--pink), var(--coral))';
    });
    const topbarTitle = document.querySelector('.topbar-title');
    if (topbarTitle) {
      const titles = { creator: 'Creator Dashboard', brand: 'Startup Dashboard', admin: 'Admin Dashboard' };
      topbarTitle.textContent = titles[user.role] || 'Dashboard';
    }
  },
  addLogoutButton() {
    const sidebarUser = document.querySelector('.sidebar-user');
    if (!sidebarUser) return;
    const logoutBtn = document.createElement('button');
    logoutBtn.className = 'sidebar-link';
    logoutBtn.style.cssText = 'width:100%;margin-top:8px;color:rgba(255,255,255,0.5);';
    logoutBtn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg> Logout';
    logoutBtn.addEventListener('click', () => Auth.logout());
    sidebarUser.parentElement.insertBefore(logoutBtn, sidebarUser.nextSibling);
  }
};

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
  }

  // ---- Auth: Dashboard pages require auth ----
  const page = window.location.pathname;
  const isDashboardPage = page.includes('dashboard') || page.includes('profile') || page.includes('details') || page.includes('applications') || page.includes('payments') || page.includes('reports') || page.includes('manage-users') || page.includes('project-tracker') || page.includes('post-campaign') || page.includes('marketplace') || page.includes('messages') || page.includes('discovery');
  if (isDashboardPage) {
    const roleMap = {
      'creator-dashboard': ['creator'], 'creator-profile': ['creator'],
      'startup-dashboard': ['brand'], 'creator-discovery': ['brand'],
      'admin-dashboard': ['admin'], 'manage-users': ['admin'], 'reports': ['admin'],
      'applications': ['creator'], 'project-tracker': ['creator', 'brand'],
      'post-campaign': ['brand'],
      'campaign-marketplace': ['creator', 'brand', 'admin'],
      'campaign-details': ['creator', 'brand', 'admin'],
      'payments': ['creator', 'brand', 'admin'],
      'messages': ['creator', 'brand', 'admin']
    };
    let pageKey = '';
    for (const key of Object.keys(roleMap)) { if (page.includes(key)) { pageKey = key; break; } }
    if (pageKey && roleMap[pageKey]) Auth.requireAuth(roleMap[pageKey]);
    Auth.updateUserUI();
  }

  // ---- Auth: Public pages update header & CTAs ----
  const publicPages = ['/', '/about', '/crafts', '/how-it-works', '/stories'];
  const isLandingPage = page.endsWith('/') || page === '' || publicPages.some(p => page.includes(p));
  if (isLandingPage) {
    Auth.updateLandingHeader();
    Auth.updateLandingCTAs();
  }

  // ---- Continuous drifting particle field ----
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
        orbs.forEach((o, i) => { o.style.transform = 'translateY(' + (sy * 0.05 * (i + 1)) + 'px)'; });
        blobs.forEach((b, i) => { b.style.transform = 'translateY(' + (sy * 0.03 * (i + 1)) + 'px)'; });
      }, { passive: true });
    }
  }
});
