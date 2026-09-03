<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KalakarBharat — Get Discovered. Get Paid. Get Kaam.</title>
<meta name="description" content="KalakarBharat connects India's next-gen creators directly with startups. Build a creator card, get discovered, and get paid — no agencies, no middlemen. 4,200+ creators, ₹2.1Cr+ paid out.">
<meta name="keywords" content="creator platform India, freelance creators, hire creators India, kalakar, illustration, video editing, brand design">
<meta property="og:title" content="KalakarBharat — Get Discovered. Get Paid. Get Kaam.">
<meta property="og:description" content="India's platform for next-gen creators. Build a card, get spotted by startups, get paid through escrow. Fair 5% fee.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://kalakarbharat.in">
<meta property="og:image" content="https://kalakarbharat.in/assets/images/og-cover.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="KalakarBharat — Get Discovered. Get Paid. Get Kaam.">
<meta name="twitter:description" content="India's platform for next-gen creators. Build a card, get spotted, get paid.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://kalakarbharat.in">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/mobile.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/dark.css')); ?>">

<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect rx='20' width='100' height='100' fill='%236C3CE9'/><text x='50' y='68' text-anchor='middle' font-size='55' font-family='sans-serif' font-weight='800' fill='white'>K</text></svg>">
<style>
/* Landing-specific styles */
:root { --wrap: 1180px; }
.site-header { position: sticky; top: 0; z-index: 500; background: rgba(246,243,255,0.82); backdrop-filter: blur(12px); border-bottom: 1.5px solid var(--line); }

.header-row { display: flex; align-items: center; gap: 24px; padding: 14px 24px; max-width: var(--wrap); margin: 0 auto; }
.logo { display: flex; align-items: center; gap: 10px; }
.logo-mark { display: grid; place-items: center; width: 38px; height: 38px; border-radius: 12px; background: var(--violet); color: #fff; font-family: var(--font-display); font-weight: 800; font-size: 1.05rem; transform: rotate(-6deg); }
.logo-text { font-family: var(--font-display); font-weight: 700; font-size: 1.1rem; }
.logo-text em { font-style: normal; color: var(--pink); }
.main-nav { display: flex; gap: 26px; margin-left: 12px; flex: 1; }
.main-nav a { font-family: var(--font-mono); font-size: 0.82rem; color: var(--ink-soft); transition: color 0.2s; }
.main-nav a:hover { color: var(--violet); }
.header-actions { display: flex; gap: 10px; }
.nav-toggle { display: none; flex-direction: column; gap: 5px; padding: 8px; }
.nav-toggle span { width: 22px; height: 2px; background: var(--ink); border-radius: 2px; transition: all 0.3s ease; }
.site-header.is-open .main-nav { display: flex; flex-direction: column; position: absolute; top: 100%; left: 0; right: 0; background: rgba(246,243,255,0.98); backdrop-filter: blur(16px); padding: 20px 24px; border-bottom: 1.5px solid var(--line); box-shadow: 0 12px 40px rgba(21,12,43,0.1); gap: 16px; z-index: 100; }
.site-header.is-open .header-actions { display: flex; flex-direction: column; position: absolute; top: calc(100% + 140px); left: 0; right: 0; background: rgba(246,243,255,0.98); backdrop-filter: blur(16px); padding: 0 24px 20px; border-bottom: 1.5px solid var(--line); }
.site-header.is-open .nav-toggle span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
.site-header.is-open .nav-toggle span:nth-child(2) { opacity: 0; }
.site-header.is-open .nav-toggle span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }

/* Trust Band */
.trust-band { display: flex; justify-content: center; align-items: center; gap: 32px; padding: 20px 24px; background: var(--ink); color: var(--paper); flex-wrap: wrap; }
.trust-item { display: flex; align-items: center; gap: 8px; font-family: var(--font-mono); font-size: 0.75rem; }
.trust-item svg { width: 16px; height: 16px; color: var(--lime); flex-shrink: 0; }

/* Loading screen */
.loading-screen { position: fixed; inset: 0; z-index: 9999; background: var(--ink); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px; transition: opacity 0.5s ease, visibility 0.5s ease; }
.loading-screen.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
.loading-logo { display: flex; align-items: center; gap: 14px; }
.loading-logo .logo-mark { width: 56px; height: 56px; font-size: 1.4rem; animation: ls-mark-spin 1s cubic-bezier(0.22,1,0.36,1) forwards, ls-mark-glow 2s 1s ease-in-out infinite; }
.loading-logo .logo-text { color: var(--paper); font-size: 1.3rem; opacity: 0; animation: ls-text-in 0.6s 0.4s cubic-bezier(0.22,1,0.36,1) forwards; }
.loading-logo .logo-text em { color: var(--pink); }
.ls-bar { width: 140px; height: 3px; background: rgba(255,255,255,0.1); border-radius: 3px; overflow: hidden; opacity: 0; animation: ls-text-in 0.4s 0.8s ease forwards; }
.ls-bar::after { content: ''; display: block; width: 0; height: 100%; background: linear-gradient(90deg, var(--violet), var(--pink), var(--lime)); border-radius: 3px; animation: ls-fill 0.8s 0.9s ease forwards; }
@keyframes ls-mark-spin { 0% { opacity: 0; transform: scale(0.3) rotate(-120deg); } 100% { opacity: 1; transform: scale(1) rotate(0deg); } }
@keyframes ls-mark-glow { 0%, 100% { box-shadow: 0 0 15px 2px rgba(108,60,233,0.2); } 50% { box-shadow: 0 0 30px 8px rgba(108,60,233,0.4); } }
@keyframes ls-text-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
@keyframes ls-fill { to { width: 100%; } }

/* Scroll to top */
.scroll-top { position: fixed; bottom: 30px; right: 30px; width: 48px; height: 48px; border-radius: 50%; background: var(--violet); color: #fff; display: grid; place-items: center; cursor: pointer; border: none; opacity: 0; visibility: hidden; transform: translateY(20px); transition: all 0.3s ease; z-index: 400; box-shadow: 0 4px 20px rgba(108,60,233,0.4); }
.scroll-top.visible { opacity: 1; visibility: visible; transform: translateY(0); }
.scroll-top:hover { background: var(--violet-deep); transform: translateY(-3px); }
.scroll-top svg { width: 20px; height: 20px; }

/* Better CTA glow */
.btn-primary { position: relative; overflow: hidden; }
.btn-primary::after { content: ''; position: absolute; inset: 0; border-radius: inherit; opacity: 0; transition: opacity 0.3s; background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent); }
.btn-primary:hover::after { opacity: 1; }

/* Hero */
.hero { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 40px; align-items: center; padding: 70px 24px 60px; max-width: var(--wrap); margin: 0 auto; }
.hero-copy > * { opacity: 0; transform: translateY(24px); animation: hero-enter 0.7s cubic-bezier(0.22,1,0.36,1) forwards; }
.hero-copy > *:nth-child(1) { animation-delay: 1.6s; } .hero-copy > *:nth-child(2) { animation-delay: 1.75s; } .hero-copy > *:nth-child(3) { animation-delay: 1.9s; } .hero-copy > *:nth-child(4) { animation-delay: 2.0s; } .hero-copy > *:nth-child(5) { animation-delay: 2.15s; }
.hero-visual { opacity: 0; transform: translateX(30px); animation: hero-visual-enter 0.8s cubic-bezier(0.22,1,0.36,1) 1.8s forwards; }
@keyframes hero-enter { to { opacity: 1; transform: translateY(0); } }
@keyframes hero-visual-enter { to { opacity: 1; transform: translateX(0); } }
.eyebrow { font-family: var(--font-mono); font-size: 0.78rem; font-weight: 700; color: var(--violet); letter-spacing: 0.02em; margin: 0 0 18px; }
.hero-title { font-family: var(--font-display); font-weight: 800; font-size: clamp(2.4rem,5vw,4rem); line-height: 1.08; margin: 0 0 24px; }
.hero-sub { font-size: 1.08rem; color: var(--ink-soft); max-width: 46ch; margin: 0 0 30px; }
.hero-cta { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 40px; }
.hero-cta .btn { opacity: 0; transform: translateY(10px); animation: stat-in 0.5s cubic-bezier(0.22,1,0.36,1) forwards; }
.hero-cta .btn:nth-child(1) { animation-delay: 2.05s; }
.hero-cta .btn:nth-child(2) { animation-delay: 2.15s; }
.hl { padding: 0 8px; border-radius: 10px; display: inline-block; }
.hl-violet { background: var(--violet); color: #fff; }
.hl-pink { background: var(--pink); color: #fff; }
.hl-lime { background: var(--lime); color: var(--ink); }
.hero-stats { display: flex; gap: 34px; }
.hero-stats li { display: flex; flex-direction: column; opacity: 0; transform: translateY(12px); animation: stat-in 0.5s cubic-bezier(0.22,1,0.36,1) forwards; }
.hero-stats li:nth-child(1) { animation-delay: 2.25s; }
.hero-stats li:nth-child(2) { animation-delay: 2.35s; }
.hero-stats li:nth-child(3) { animation-delay: 2.45s; }
@keyframes stat-in { to { opacity: 1; transform: translateY(0); } }
.hero-stats strong { font-family: var(--font-display); font-weight: 700; font-size: 1.4rem; }
.hero-stats span { font-family: var(--font-mono); font-size: 0.72rem; color: var(--ink-soft); }
.hero-visual { position: relative; min-height: 460px; overflow: visible; animation: hero-visual-enter 0.8s cubic-bezier(0.22,1,0.36,1) 1.8s forwards; opacity: 0; }
@keyframes hv-bg-shift { 0%,100% { background: linear-gradient(135deg, rgba(108,60,233,0.08), rgba(255,77,148,0.08), rgba(207,255,77,0.05)); } 33% { background: linear-gradient(135deg, rgba(255,77,148,0.08), rgba(207,255,77,0.08), rgba(108,60,233,0.05)); } 66% { background: linear-gradient(135deg, rgba(207,255,77,0.08), rgba(108,60,233,0.08), rgba(255,77,148,0.05)); } }
.hero-card-wrap { position: absolute; width: 240px; transition: transform 0.15s ease-out; opacity: 0; }
.hero-card-wrap-1 { top: 18%; left: 8%; animation: hv-card-enter 0.7s 1.85s cubic-bezier(0.22,1,0.36,1) forwards; }
.hero-card-wrap-2 { top: 40%; left: 30%; animation: hv-card-enter 0.7s 2.05s cubic-bezier(0.22,1,0.36,1) forwards; }
.hero-card-wrap-3 { top: 62%; left: 14%; animation: hv-card-enter 0.7s 2.25s cubic-bezier(0.22,1,0.36,1) forwards; }
@keyframes hv-card-enter { 0% { opacity: 0; transform: scale(0.7) translateY(30px) rotate(-4deg); } 60% { opacity: 1; transform: scale(1.05) translateY(-5px) rotate(1deg); } 100% { opacity: 1; transform: scale(1) translateY(0) rotate(0); } }
.hero-card { background: var(--paper-2); border-radius: 20px; padding: 20px; box-shadow: 0 20px 50px rgba(21,12,43,0.18); border: 3px solid transparent; position: relative; transition: transform 0.3s cubic-bezier(0.22,1,0.36,1), box-shadow 0.3s ease; }
.hero-card:hover { transform: translateY(-8px) scale(1.03); box-shadow: 0 28px 60px rgba(21,12,43,0.25); }
.card-front { background: linear-gradient(var(--paper-2),var(--paper-2)) padding-box, conic-gradient(from var(--grad-angle,0deg),var(--violet),var(--pink),var(--lime),var(--coral),var(--violet)) border-box; animation: hero-card-float 5s ease-in-out infinite, rotate-gradient 4s linear infinite, hv-card-glow 3s ease-in-out infinite; }
.card-back { opacity: 1; background: linear-gradient(var(--paper-2),var(--paper-2)) padding-box, conic-gradient(from var(--grad-angle,120deg),var(--lime),var(--violet),var(--pink),var(--lime)) border-box; animation: hero-card-float 5s ease-in-out -2.5s infinite, rotate-gradient 4s linear -1s infinite, hv-card-glow 3s ease-in-out -1.5s infinite; }
@keyframes hero-card-float { 0%,100% { transform: translateY(0) rotate(0); } 25% { transform: translateY(-20px) rotate(1.5deg) scale(1.01); } 50% { transform: translateY(10px) rotate(-0.5deg) scale(0.99); } 75% { transform: translateY(-8px) rotate(-1deg); } }
@keyframes hv-card-glow { 0%,100% { box-shadow: 0 20px 50px rgba(21,12,43,0.18); } 50% { box-shadow: 0 20px 50px rgba(21,12,43,0.18), 0 0 30px rgba(108,60,233,0.12); } }
@property --grad-angle { syntax: '<angle>'; initial-value: 0deg; inherits: false; }
@keyframes rotate-gradient { to { --grad-angle: 360deg; } }

/* Hero visual glow ring */
.hero-visual::before { content: ''; position: absolute; width: 200px; height: 200px; border-radius: 50%; border: 2px solid rgba(108,60,233,0.15); top: 50%; left: 50%; transform: translate(-50%, -50%); animation: hv-ring-pulse 4s ease-in-out infinite; pointer-events: none; z-index: 0; }
.hero-visual::after { content: ''; position: absolute; width: 320px; height: 320px; border-radius: 50%; border: 1.5px solid rgba(255,77,148,0.1); top: 50%; left: 50%; transform: translate(-50%, -50%); animation: hv-ring-pulse 4s 1s ease-in-out infinite; pointer-events: none; z-index: 0; }
@keyframes hv-ring-pulse { 0%,100% { opacity: 0.3; transform: translate(-50%, -50%) scale(1); } 50% { opacity: 0.7; transform: translate(-50%, -50%) scale(1.15); } }

/* Floating sparkle dots */
.sparkle-dot { position: absolute; width: 4px; height: 4px; border-radius: 50%; pointer-events: none; z-index: 3; }
.sparkle-dot:nth-of-type(1) { background: var(--violet); top: 12%; left: 50%; animation: sparkle-float 3.5s ease-in-out infinite; }
.sparkle-dot:nth-of-type(2) { background: var(--pink); top: 70%; left: 15%; width: 3px; height: 3px; animation: sparkle-float 4s 0.5s ease-in-out infinite; }
.sparkle-dot:nth-of-type(3) { background: var(--lime); top: 25%; left: 80%; width: 5px; height: 5px; animation: sparkle-float 3s 1s ease-in-out infinite; }
.sparkle-dot:nth-of-type(4) { background: var(--violet); top: 85%; left: 75%; width: 3px; height: 3px; animation: sparkle-float 3.8s 1.5s ease-in-out infinite; }
.sparkle-dot:nth-of-type(5) { background: var(--pink); top: 55%; left: 5%; width: 4px; height: 4px; animation: sparkle-float 4.2s 0.8s ease-in-out infinite; }
@keyframes sparkle-float { 0%,100% { transform: translateY(0) scale(1); opacity: 0.5; } 50% { transform: translateY(-15px) scale(1.5); opacity: 1; } }

.hc-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
.hc-avatar { width: 44px; height: 44px; border-radius: 12px; display: block; }
.hc-level { font-family: var(--font-mono); font-size: 0.66rem; font-weight: 700; background: var(--ink); color: var(--lime); padding: 4px 9px; border-radius: 999px; }
.hc-name { font-family: var(--font-display); font-weight: 700; font-size: 1.15rem; margin: 0 0 2px; }
.hc-role { font-size: 0.82rem; color: var(--ink-soft); margin: 0 0 14px; }
.hc-stats { display: flex; gap: 10px; font-family: var(--font-mono); font-size: 0.72rem; }
.hc-stats span { background: var(--paper); border: 1.5px solid var(--line); padding: 5px 10px; border-radius: 999px; }
.chip-wrap { position: absolute; transition: transform 0.12s ease-out; z-index: 4; opacity: 0; }
.chip-wrap:nth-of-type(1) { animation: hv-chip-enter 0.6s 2.15s cubic-bezier(0.22,1,0.36,1) forwards; }
.chip-wrap:nth-of-type(2) { animation: hv-chip-enter 0.6s 2.3s cubic-bezier(0.22,1,0.36,1) forwards; }
.chip-wrap:nth-of-type(3) { animation: hv-chip-enter 0.6s 2.45s cubic-bezier(0.22,1,0.36,1) forwards; }
@keyframes hv-chip-enter { 0% { opacity: 0; transform: scale(0.3) rotate(-20deg); } 60% { opacity: 1; transform: scale(1.15) rotate(3deg); } 100% { opacity: 1; transform: scale(1) rotate(0); } }
.chip { font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; background: var(--paper-2); border: 2px solid var(--ink); padding: 8px 14px; border-radius: 999px; box-shadow: 0 8px 20px rgba(21,12,43,0.12); animation: chip-float 3s ease-in-out infinite; display: inline-block; transition: transform 0.3s cubic-bezier(0.22,1,0.36,1), box-shadow 0.3s ease; }
.chip:hover { transform: scale(1.12) !important; box-shadow: 0 12px 30px rgba(108,60,233,0.2); }
.chip-1 { --chip-rot: 6deg; } .chip-2 { --chip-rot: -5deg; animation-delay: -1s; } .chip-3 { --chip-rot: 4deg; animation-delay: -2s; }
@keyframes chip-float { 0%,100% { transform: translateY(0) rotate(var(--chip-rot,0)) scale(1); } 33% { transform: translateY(-22px) rotate(calc(var(--chip-rot,0) + 5deg)) scale(1.06); } 66% { transform: translateY(8px) rotate(calc(var(--chip-rot,0) - 3deg)) scale(0.95); } }

/* Marquee */
.marquee { overflow: hidden; background: var(--ink); padding: 16px 0; border-top: 3px solid var(--violet); border-bottom: 3px solid var(--pink); }
.marquee-track { display: flex; gap: 14px; width: max-content; animation: scroll-left 30s linear infinite; }
.marquee-track span { font-family: var(--font-display); font-weight: 600; font-size: 0.95rem; color: var(--paper); white-space: nowrap; padding: 8px 20px; border: 1.5px solid rgba(255,255,255,0.25); border-radius: 999px; }
.marquee-track span:nth-child(3n+1) { color: var(--lime); border-color: var(--lime); }
.marquee-track span:nth-child(3n+2) { color: var(--pink); border-color: var(--pink); }
@keyframes scroll-left { from { transform: translateX(0); } to { transform: translateX(-50%); } }

/* Sections */
main section { padding: 90px 24px; max-width: var(--wrap); margin: 0 auto; }
.section-eyebrow { font-family: var(--font-mono); font-size: 0.78rem; font-weight: 700; color: var(--violet); margin: 0 0 10px; }
.section-title { font-family: var(--font-display); font-weight: 700; font-size: clamp(1.8rem,3.4vw,2.7rem); margin: 0 0 20px; max-width: 22ch; }
.how-steps { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; margin-top: 40px; }
.how-card { background: var(--paper-2); border-radius: var(--radius); padding: 28px; border: 2px solid var(--ink); box-shadow: 6px 6px 0 var(--ink); transition: transform 0.1s ease-out, box-shadow 0.4s ease, border-color 0.4s ease; position: relative; overflow: hidden; transform-style: preserve-3d; will-change: transform; cursor: default; }
.how-card::before { content: ''; position: absolute; inset: 0; border-radius: inherit; opacity: 0; transition: opacity 0.4s ease; z-index: 0; }
.how-card:nth-child(1)::before { background: radial-gradient(circle at 50% 50%, rgba(108,60,233,0.12) 0%, transparent 70%); }
.how-card:nth-child(2)::before { background: radial-gradient(circle at 50% 50%, rgba(255,77,148,0.12) 0%, transparent 70%); }
.how-card:nth-child(3)::before { background: radial-gradient(circle at 50% 50%, rgba(207,255,77,0.15) 0%, transparent 70%); }
.how-card:hover::before { opacity: 1; }
.how-card:hover { border-color: var(--violet); }
.how-card:nth-child(1) { background: #fff; } .how-card:nth-child(2) { background: #FFF0F7; } .how-card:nth-child(3) { background: #F3FFDE; }
.how-card:nth-child(2):hover { border-color: var(--pink); }
.how-card:nth-child(3):hover { border-color: var(--lime); }
.how-num { font-family: var(--font-display); font-weight: 800; color: var(--violet); font-size: 1.6rem; margin-bottom: 14px; display: inline-block; transition: transform 0.3s ease, color 0.3s ease, text-shadow 0.3s ease; position: relative; z-index: 1; }
.how-card:hover .how-num { transform: scale(1.2) translateY(-2px); text-shadow: 0 0 20px rgba(108,60,233,0.3); }
.how-card:nth-child(2) .how-num { color: var(--pink); }
.how-card:nth-child(2):hover .how-num { text-shadow: 0 0 20px rgba(255,77,148,0.3); }
.how-card:nth-child(3) .how-num { color: var(--ink); }
.how-card:nth-child(3):hover .how-num { text-shadow: 0 0 20px rgba(207,255,77,0.5); }
.how-card h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.1rem; margin: 0 0 8px; transition: transform 0.3s ease; position: relative; z-index: 1; }
.how-card:hover h3 { transform: translateX(4px); }
.how-card p { color: var(--ink-soft); font-size: 0.9rem; position: relative; z-index: 1; transition: color 0.3s ease; }
.how-card:hover p { color: var(--ink); }
.how-card .how-glow { position: absolute; width: 200px; height: 200px; border-radius: 50%; pointer-events: none; opacity: 0; transition: opacity 0.4s ease; z-index: 0; filter: blur(40px); }
.how-card:hover .how-glow { opacity: 0.6; }
.how-card:nth-child(1) .how-glow { background: var(--violet); }
.how-card:nth-child(2) .how-glow { background: var(--pink); }
.how-card:nth-child(3) .how-glow { background: var(--lime); }
.kalakar-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(240px,1fr)); gap: 20px; margin-top: 30px; perspective: 1000px; }
.kalakar-card { border-radius: 16px; padding: 3px; opacity: 0; transform: translateY(18px); transition: opacity 0.6s, transform 0.15s; will-change: transform; }
.kalakar-card.is-visible { opacity: 1; transform: translateY(0); }
.kk-inner { background: var(--paper-2); border-radius: 14px; padding: 18px; height: 100%; }
.kalakar-thumb { height: 110px; border-radius: 10px; margin-bottom: 12px; position: relative; }
.kalakar-badge { position: absolute; top: 8px; right: 8px; background: var(--ink); color: var(--lime); font-family: var(--font-mono); font-size: 0.6rem; font-weight: 700; padding: 3px 8px; border-radius: 999px; }
.kalakar-card h3 { font-family: var(--font-display); font-weight: 700; font-size: 1rem; margin: 0 0 2px; }
.kalakar-card .kk-role { font-size: 0.8rem; color: var(--ink-soft); margin: 0 0 10px; }
.kk-stats { display: flex; gap: 8px; font-family: var(--font-mono); font-size: 0.68rem; }
.kk-stats span { background: var(--paper); border: 1.5px solid var(--line); padding: 4px 9px; border-radius: 999px; }
.split { display: grid; grid-template-columns: 1fr 1fr; }
.split-panel { padding: 90px 48px; }
.split-inner { max-width: 420px; }
.panel-startups { background: var(--ink); color: var(--paper); }
.panel-kalakars { background: var(--lime); color: var(--ink); }
.split-panel h2 { font-family: var(--font-display); font-weight: 700; font-size: clamp(1.7rem,2.8vw,2.2rem); line-height: 1.15; margin: 0 0 18px; }
.split-copy { margin: 0 0 22px; }
.split-copy-light { color: rgba(246,243,255,0.78); }
.split-copy-dark { color: rgba(21,12,43,0.72); }
.split-list { margin: 0 0 30px; display: flex; flex-direction: column; gap: 10px; }
.split-list li { font-family: var(--font-mono); font-size: 0.85rem; padding-left: 22px; position: relative; }
.split-list li::before { content: "→"; position: absolute; left: 0; color: var(--pink); }
.split-list-dark li::before { color: var(--violet-deep); }
.chat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 40px; }
.chat-bubble { border-radius: 20px; padding: 20px 22px; border: 2px solid var(--ink); max-width: 90%; }
.chat-bubble p { margin: 0 0 10px; font-size: 0.95rem; line-height: 1.5; }
.chat-name { font-family: var(--font-mono); font-size: 0.72rem; color: var(--ink-soft); }
.bubble-left { background: #fff; border-bottom-left-radius: 4px; justify-self: start; }
.bubble-right { background: var(--violet); color: #fff; border-bottom-right-radius: 4px; justify-self: end; border-color: var(--violet); }
.bubble-right .chat-name { color: rgba(255,255,255,0.75); }
.cta-band { background: var(--ink); color: var(--paper); max-width: none; margin: 0; width: 100%; }
.cta-inner { text-align: center; padding: 90px 24px; max-width: var(--wrap); margin: 0 auto; }
.cta-band h2 { font-family: var(--font-display); font-weight: 800; font-size: clamp(1.8rem,4vw,3rem); max-width: 20ch; margin: 0 auto 34px; }
.cta-band .hero-cta { justify-content: center; margin-bottom: 0; }
.site-footer { background: var(--ink); color: var(--paper); padding: 64px 24px 24px; }
.footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1fr; gap: 40px; max-width: var(--wrap); margin: 0 auto; }
.footer-brand p { color: rgba(246,243,255,0.65); margin: 14px 0 20px; max-width: 30ch; }
.footer-col h4 { font-family: var(--font-display); font-size: 0.85rem; color: var(--pink); margin: 0 0 16px; font-weight: 700; }
.footer-col a { display: block; color: rgba(246,243,255,0.72); margin-bottom: 10px; font-size: 0.9rem; }
.footer-col a:hover { color: var(--paper); }
.footer-bottom { border-top: 1px solid rgba(246,243,255,0.15); margin-top: 50px; padding-top: 20px; font-family: var(--font-mono); font-size: 0.72rem; color: rgba(246,243,255,0.5); max-width: var(--wrap); margin-left: auto; margin-right: auto; }
.reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.7s, transform 0.7s; }
.reveal.is-visible { opacity: 1; transform: translateY(0); }
.animated-bg { position: fixed; top: -20%; left: -20%; width: 140%; height: 140%; z-index: -3; pointer-events: none; background: conic-gradient(from 0deg, var(--violet), var(--pink), var(--lime), var(--coral), var(--violet)); animation: spin-gradient 12s linear infinite; opacity: 0.15; filter: blur(60px); }
@keyframes spin-gradient { to { transform: rotate(360deg); } }
.orb-field { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -2; pointer-events: none; overflow: hidden; }
.orb { position: absolute; border-radius: 50%; filter: blur(60px); animation: orb-bounce 8s ease-in-out infinite alternate; }
.orb:nth-child(1) { width: 350px; height: 350px; background: var(--violet); top: 5%; left: 5%; opacity: 0.5; }
.orb:nth-child(2) { width: 300px; height: 300px; background: var(--pink); top: 15%; right: 5%; opacity: 0.45; animation-delay: -2s; }
.orb:nth-child(3) { width: 280px; height: 280px; background: var(--lime); bottom: 15%; left: 15%; opacity: 0.4; animation-delay: -4s; }
.orb:nth-child(4) { width: 260px; height: 260px; background: var(--coral); top: 50%; left: 45%; opacity: 0.35; animation-delay: -6s; }
@keyframes orb-bounce { 0% { transform: translate(0,0) scale(1); } 25% { transform: translate(80px,-60px) scale(1.15); } 50% { transform: translate(-60px,80px) scale(0.9); } 75% { transform: translate(50px,40px) scale(1.1); } 100% { transform: translate(-30px,-50px) scale(0.95); } }

/* ==========================================================
   CONTINUOUS ANIMATIONS — Always Moving, Always Alive
   ========================================================== */

/* Floating particles container */
.particles-field { position: fixed; inset: 0; z-index: -1; pointer-events: none; overflow: hidden; }
.particle { position: absolute; border-radius: 50%; pointer-events: none; will-change: transform, opacity; }

/* Cursor glow follower */
.cursor-glow { position: fixed; width: 300px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(108,60,233,0.12) 0%, transparent 70%); pointer-events: none; z-index: -1; transform: translate(-50%, -50%); will-change: transform; transition: opacity 0.3s; opacity: 0; }
.cursor-glow.active { opacity: 1; }

/* Morphing blobs in hero */
.morph-blob { position: absolute; border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; pointer-events: none; z-index: 0; animation: morph-float 8s ease-in-out infinite; }
.morph-blob-1 { width: 180px; height: 180px; background: linear-gradient(135deg, rgba(108,60,233,0.15), rgba(255,77,148,0.1)); top: 5%; right: 10%; animation-duration: 8s; }
.morph-blob-2 { width: 140px; height: 140px; background: linear-gradient(135deg, rgba(207,255,77,0.12), rgba(108,60,233,0.08)); bottom: 15%; left: 5%; animation-duration: 10s; animation-delay: -3s; }
.morph-blob-3 { width: 120px; height: 120px; background: linear-gradient(135deg, rgba(255,77,148,0.1), rgba(207,255,77,0.08)); top: 60%; right: 20%; animation-duration: 12s; animation-delay: -5s; }
@keyframes morph-float {
  0%, 100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; transform: translate(0,0) rotate(0deg) scale(1); }
  25% { border-radius: 58% 42% 32% 68% / 62% 28% 72% 38%; transform: translate(20px, -30px) rotate(45deg) scale(1.08); }
  50% { border-radius: 42% 58% 68% 32% / 38% 72% 28% 62%; transform: translate(-15px, 25px) rotate(90deg) scale(0.95); }
  75% { border-radius: 68% 32% 42% 58% / 28% 62% 38% 72%; transform: translate(10px, 15px) rotate(135deg) scale(1.05); }
}

/* Floating decorative shapes */
.floating-deco { position: fixed; pointer-events: none; z-index: -1; opacity: 0.08; }
.deco-ring { width: 200px; height: 200px; border: 3px solid var(--violet); border-radius: 50%; animation: deco-orbit 20s linear infinite; }
.deco-ring-2 { width: 150px; height: 150px; border: 2px solid var(--pink); border-radius: 50%; animation: deco-orbit 15s linear infinite reverse; top: 30%; right: 5%; }
.deco-square { width: 60px; height: 60px; border: 2px solid var(--lime); animation: deco-tumble 12s ease-in-out infinite; bottom: 20%; left: 8%; }
.deco-triangle { width: 0; height: 0; border-left: 25px solid transparent; border-right: 25px solid transparent; border-bottom: 43px solid rgba(255,77,148,0.5); animation: deco-float-y 6s ease-in-out infinite; top: 60%; right: 15%; }
@keyframes deco-orbit { from { transform: rotate(0deg) translateX(40px) rotate(0deg); } to { transform: rotate(360deg) translateX(40px) rotate(-360deg); } }
@keyframes deco-tumble { 0%, 100% { transform: rotate(0deg) scale(1); } 50% { transform: rotate(180deg) scale(1.2); } }
@keyframes deco-float-y { 0%, 100% { transform: translateY(0) rotate(0); } 50% { transform: translateY(-30px) rotate(10deg); } }

/* Energy rings around hero visual */
.energy-ring { position: absolute; border-radius: 50%; border: 1.5px solid; pointer-events: none; z-index: 1; }
.energy-ring-1 { width: 250px; height: 250px; border-color: rgba(108,60,233,0.2); top: 50%; left: 50%; transform: translate(-50%, -50%); animation: ring-pulse 3s ease-in-out infinite; }
.energy-ring-2 { width: 350px; height: 350px; border-color: rgba(255,77,148,0.15); top: 50%; left: 50%; transform: translate(-50%, -50%); animation: ring-pulse 3s 0.5s ease-in-out infinite; }
.energy-ring-3 { width: 440px; height: 440px; border-color: rgba(207,255,77,0.1); top: 50%; left: 50%; transform: translate(-50%, -50%); animation: ring-pulse 3s 1s ease-in-out infinite; }
@keyframes ring-pulse {
  0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.3; }
  50% { transform: translate(-50%, -50%) scale(1.12); opacity: 0.8; }
}

/* Hero cards keep float + gradient spin (original CSS handles it) */

/* Glow pulse on stat numbers */
.hero-stats strong { animation: stat-glow 2.5s ease-in-out infinite; }
.hero-stats li:nth-child(1) strong { animation-delay: 0s; }
.hero-stats li:nth-child(2) strong { animation-delay: 0.8s; }
.hero-stats li:nth-child(3) strong { animation-delay: 1.6s; }
@keyframes stat-glow {
  0%, 100% { text-shadow: 0 0 0 transparent; }
  50% { text-shadow: 0 0 18px rgba(108,60,233,0.25); }
}

/* CTA buttons: continuous subtle glow breathing */
.hero-cta .btn-primary { animation: btn-breathe 3s ease-in-out infinite; }
@keyframes btn-breathe {
  0%, 100% { box-shadow: 0 4px 20px rgba(108,60,233,0.25); }
  50% { box-shadow: 0 4px 35px rgba(108,60,233,0.45), 0 0 60px rgba(108,60,233,0.1); }
}

/* Marquee continuous scroll (already has animation, enhance) */
.marquee-track { animation: scroll-left 25s linear infinite; }
.marquee:hover .marquee-track { animation-play-state: paused; }



/* Continuous section wave divider */
.wave-divider { width: 100%; overflow: hidden; line-height: 0; }
.wave-divider svg { display: block; width: 100%; height: 40px; }
.wave-divider path { animation: wave-flow 8s ease-in-out infinite; }
@keyframes wave-flow {
  0%, 100% { d: path('M0,20 Q250,0 500,20 T1000,20 T1500,20 V40 H0 Z'); }
  50% { d: path('M0,20 Q250,40 500,20 T1000,20 T1500,20 V40 H0 Z'); }
}

/* Chat bubble continuous typing indicator */
.chat-bubble p { position: relative; }
.bubble-left { animation: bubble-float-left 4s ease-in-out infinite; }
.bubble-right { animation: bubble-float-right 4s ease-in-out infinite; }
@keyframes bubble-float-left { 0%, 100% { transform: translateX(0); } 50% { transform: translateX(4px); } }
@keyframes bubble-float-right { 0%, 100% { transform: translateX(0); } 50% { transform: translateX(-4px); } }

/* CTA band: continuous background shift */
.cta-band {
  background: linear-gradient(135deg, var(--ink) 0%, #1a0f3d 30%, var(--ink) 60%, #2a0a3d 100%);
  background-size: 200% 200%;
  animation: cta-bg-shift 8s ease-in-out infinite;
}
@keyframes cta-bg-shift {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}

/* Trust band items: continuous subtle bounce */
.trust-item {
  animation: trust-bounce 3s ease-in-out infinite;
}
.trust-item:nth-child(1) { animation-delay: 0s; }
.trust-item:nth-child(2) { animation-delay: 0.7s; }
.trust-item:nth-child(3) { animation-delay: 1.4s; }
.trust-item:nth-child(4) { animation-delay: 2.1s; }
@keyframes trust-bounce {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-3px); }
}

/* Logo mark: continuous gentle rotation on hover */
.logo:hover .logo-mark {
  animation: logo-dance 0.6s cubic-bezier(0.22,1,0.36,1);
}
@keyframes logo-dance {
  0% { transform: rotate(0) scale(1); }
  25% { transform: rotate(-15deg) scale(1.1); }
  50% { transform: rotate(10deg) scale(1.05); }
  100% { transform: rotate(0) scale(1); }
}

/* Kalakar card gradient border continuous spin */
@property --kalakar-angle { syntax: '<angle>'; initial-value: 0deg; inherits: false; }
.kalakar-card {
  --kalakar-angle: 0deg;
  background: conic-gradient(from var(--kalakar-angle), var(--violet), var(--pink), var(--lime), var(--violet));
  animation: kalakar-border-spin 5s linear infinite;
}
@keyframes kalakar-border-spin { to { --kalakar-angle: 360deg; } }
.kalakar-card .kk-inner { background: var(--paper-2); border-radius: 14px; }

/* Footer links continuous glow */
.footer-col a:hover {
  animation: footer-link-glow 0.4s ease forwards;
}
@keyframes footer-link-glow {
  to { text-shadow: 0 0 12px rgba(255,255,255,0.2); }
}

/* Section divider animated dots */
.section-dots { display: flex; justify-content: center; gap: 8px; padding: 40px 0; }
.section-dots span {
  width: 6px; height: 6px; border-radius: 50%; background: var(--violet); opacity: 0.3;
  animation: dot-pulse 1.5s ease-in-out infinite;
}
.section-dots span:nth-child(2) { animation-delay: 0.2s; background: var(--pink); }
.section-dots span:nth-child(3) { animation-delay: 0.4s; background: var(--lime); }
@keyframes dot-pulse {
  0%, 100% { transform: scale(1); opacity: 0.3; }
  50% { transform: scale(1.6); opacity: 1; }
}

/* Scroll-linked parallax helper */
[data-parallax] { will-change: transform; }
</style>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "KalakarBharat",
  "url": "https://kalakarbharat.in",
  "description": "India's platform connecting young creators with startups. Build a card, get discovered, get paid.",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://kalakarbharat.in/crafts.html?q={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "KalakarBharat",
  "url": "https://kalakarbharat.in",
  "logo": "https://kalakarbharat.in/assets/images/logo.png",
  "sameAs": [
    "https://instagram.com/kalakarbharat",
    "https://linkedin.com/company/kalakarbharat",
    "https://twitter.com/kalakarbharat"
  ],
  "contactPoint": {
    "@type": "ContactPoint",
    "contactType": "customer support",
    "email": "hello@kalakarbharat.in"
  }
}
</script>
</head>
<body>
<a href="#main-content" class="skip-link">Skip to content</a>
<div class="page-transition" id="pageTransition"><div class="pt-particle"></div><div class="pt-particle"></div><div class="pt-particle"></div><div class="pt-particle"></div><div class="pt-particle"></div><div class="pt-particle"></div><span class="logo-mark">K</span><div class="pt-text"><span class="logo-text">Kalakar<em>Bharat</em></span></div><div class="pt-shimmer"></div></div>
<div id="loadingScreen"></div>
<div id="scrollToTop"></div>
<div class="animated-bg"></div>
<div class="orb-field"><div class="orb"></div><div class="orb"></div><div class="orb"></div><div class="orb"></div></div>
<div class="particles-field" id="particlesField"></div>
<div class="cursor-glow" id="cursorGlow"></div>
<div class="floating-deco deco-ring" style="top:10%;left:5%"></div>
<div class="floating-deco deco-ring-2"></div>
<div class="floating-deco deco-square"></div>
<div class="floating-deco deco-triangle"></div>

<div id="siteHeader"></div>

<main id="main-content">
  <section class="hero">
    <div class="hero-copy">
      <p class="eyebrow">✦ for india's next-gen creators</p>
      <h1 class="hero-title">Get <span class="hl hl-violet">discovered.</span><br>Get <span class="hl hl-pink">paid.</span><br>Get <span class="hl hl-lime">kaam.</span></h1>
      <p class="hero-sub">Illustrator, editor, designer, meme-maker, motion nerd — whatever your craft, startups are hiring for it right now. Build a creator card, get spotted, skip the agency middlemen entirely.</p>
      <div class="hero-cta"><a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg">Create your card</a><a href="<?php echo e(route('register')); ?>" class="btn btn-ghost btn-lg">Post a kaam</a></div>
      <ul class="hero-stats"><li><strong>4,200+</strong><span>creators live</span></li><li><strong>₹2.1Cr+</strong><span>paid out</span></li><li><strong>18–29</strong><span>avg. creator age</span></li></ul>
    </div>
    <div class="hero-visual" aria-hidden="true">
      <div class="morph-blob morph-blob-1"></div>
      <div class="morph-blob morph-blob-2"></div>
      <div class="morph-blob morph-blob-3"></div>
      <div class="energy-ring energy-ring-1"></div>
      <div class="energy-ring energy-ring-2"></div>
      <div class="energy-ring energy-ring-3"></div>
      <div class="hero-card-wrap hero-card-wrap-1" data-speed="1.5"><div class="hero-card card-front tilt-card"><div class="hc-top"><span class="hc-avatar" style="background:linear-gradient(135deg,#FF4D94,#6C3CE9)"></span><span class="hc-level">LV 12</span></div><p class="hc-name">Ritu D.</p><p class="hc-role">Illustrator · Pune</p><div class="hc-stats"><span>42 kaam</span><span>4.9★</span></div></div></div>
      <div class="hero-card-wrap hero-card-wrap-2" data-speed="2.5"><div class="hero-card card-back tilt-card"><div class="hc-top"><span class="hc-avatar" style="background:linear-gradient(135deg,#CFFF4D,#6C3CE9)"></span><span class="hc-level">LV 9</span></div><p class="hc-name">Anmol S.</p><p class="hc-role">Video Editor · Indore</p><div class="hc-stats"><span>31 kaam</span><span>4.8★</span></div></div></div>
      <div class="hero-card-wrap hero-card-wrap-3" data-speed="1.8"><div class="hero-card card-front tilt-card"><div class="hc-top"><span class="hc-avatar" style="background:linear-gradient(135deg,#6C3CE9,#FF7A45)"></span><span class="hc-level">LV 15</span></div><p class="hc-name">Kavya N.</p><p class="hc-role">Brand Designer · Kochi</p><div class="hc-stats"><span>58 kaam</span><span>5.0★</span></div></div></div>
      <div class="chip-wrap" data-speed="3" style="top:4%;right:6%"><span class="chip chip-1">🎨 Illustration</span></div>
      <div class="chip-wrap" data-speed="4" style="bottom:12%;left:0"><span class="chip chip-2">🎬 Video Edit</span></div>
      <div class="chip-wrap" data-speed="2" style="bottom:2%;right:14%"><span class="chip chip-3">✨ Brand ID</span></div>
      <span class="sparkle-dot"></span><span class="sparkle-dot"></span><span class="sparkle-dot"></span><span class="sparkle-dot"></span><span class="sparkle-dot"></span>
    </div>
  </section>

  <div class="section-dots"><span></span><span></span><span></span></div>
<div class="trust-band">
  <span class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg> Escrow protected payments</span>
  <span class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Verified creators</span>
  <span class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg> 5% flat fee only</span>
  <span class="trust-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> 48hr avg response</span>
</div>
<div class="marquee"><div class="marquee-track"><span>Illustration</span><span>Video Editing</span><span>Brand Identity</span><span>Photography</span><span>Content Writing</span><span>Music &amp; Audio</span><span>Animation</span><span>UI/UX</span><span>Meme-making</span><span>Reels Editing</span><span>Illustration</span><span>Video Editing</span><span>Brand Identity</span><span>Photography</span><span>Content Writing</span><span>Music &amp; Audio</span><span>Animation</span><span>UI/UX</span><span>Meme-making</span><span>Reels Editing</span></div></div>

  <div class="section-dots"><span></span><span></span><span></span></div>
<section><p class="section-eyebrow reveal">how it works</p><h2 class="section-title reveal">From <span class="hl hl-violet">sign-up</span> to <span class="hl hl-pink">shipped.</span></h2>
    <div class="how-steps"><div class="how-card reveal" data-tilt><div class="how-glow"></div><span class="how-num">01</span><h3>Drop your card</h3><p>Sign up, add your best work, pick your crafts. Takes five minutes, looks better than a resume.</p></div><div class="how-card reveal" data-tilt><div class="how-glow"></div><span class="how-num">02</span><h3>Get spotted</h3><p>Startups browse creator cards by craft, style and city — real portfolios, not stock ratings.</p></div><div class="how-card reveal" data-tilt><div class="how-glow"></div><span class="how-num">03</span><h3>Get paid</h3><p>Chat directly, agree your own terms, ship the kaam, and cash out through escrow. No chasing invoices.</p></div></div>
  </section>

  <div class="section-dots"><span></span><span></span><span></span></div>
<section><p class="section-eyebrow reveal">creator cards</p><h2 class="section-title reveal">Collect the <span class="hl hl-violet">talent.</span></h2><div class="kalakar-grid" id="kalakarGrid"></div><div style="text-align:center;margin-top:30px"><a href="<?php echo e(route('register')); ?>" class="btn btn-ghost reveal">View all creators →</a></div></section>

  <div class="section-dots"><span></span><span></span><span></span></div>
<section class="split"><div class="split-panel panel-startups"><div class="split-inner reveal"><p class="section-eyebrow" style="color:var(--lime)">for startups</p><h2>Hire the creator,<br>skip the agency.</h2><p class="split-copy split-copy-light">Post real briefs and hear back from creators who actually want the kaam. Escrow keeps budgets safe both ways.</p><ul class="split-list"><li>Post unlimited kaam, free</li><li>Filter by craft, city &amp; budget</li><li>Pay only when work is approved</li></ul><a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg">Post your first kaam</a></div></div><div class="split-panel panel-kalakars"><div class="split-inner reveal"><p class="section-eyebrow" style="opacity:0.65">for kalakars</p><h2>Your portfolio,<br>in front of real work.</h2><p class="split-copy split-copy-dark">Build a card that shows your craft, not your follower count. Keep every rupee minus a fair 5% platform fee.</p><ul class="split-list split-list-dark"><li>Free to create your card</li><li>Direct chat, no bidding wars</li><li>Get paid straight to your account</li></ul><a href="<?php echo e(route('register')); ?>" class="btn btn-ghost btn-lg">Create your card</a></div></div></section>

  <div class="section-dots"><span></span><span></span><span></span></div>
<section><p class="section-eyebrow reveal">real dms, real kaam</p><h2 class="section-title reveal">What creators are <span class="hl hl-pink">saying.</span></h2>
    <div class="chat-grid"><div class="chat-bubble bubble-left reveal"><p>found an illustrator in Kochi within a day. she understood our brand faster than any agency we'd briefed before 🙌</p><span class="chat-name">— Meera K., Founder</span></div><div class="chat-bubble bubble-right reveal"><p>had 3 replies to my first listing by evening. this is the fastest I've ever gone from "posted" to "paid" lol</p><span class="chat-name">— Farhan A., Video Editor</span></div><div class="chat-bubble bubble-left reveal"><p>escrow made it easy to trust a creator I'd never met. kaam done, payment released, zero back and forth</p><span class="chat-name">— Devika R., Ops Lead</span></div><div class="chat-bubble bubble-right reveal"><p>my "creator card" honestly looks better than my portfolio site. and it's the thing that got me hired lol</p><span class="chat-name">— Ayesha K., Animator</span></div></div>
  </section>

  <div class="section-dots"><span></span><span></span><span></span></div>
<section class="cta-band"><div class="cta-inner reveal"><h2>Your next kaam is one card away.</h2><div class="hero-cta"><a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg">Create your card</a><a href="<?php echo e(route('register')); ?>" class="btn btn-ghost btn-lg" style="border-color:rgba(255,255,255,0.3);color:#fff">Post a kaam</a></div></div></section>
</main>

<div id="siteFooter"></div>

<script src="<?php echo e(asset('js/main.js')); ?>"></script>
<script src="<?php echo e(asset('js/components.js')); ?>"></script>
<script>
// How-card 3D magnetic tilt effect
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-tilt]').forEach(card => {
    const glow = card.querySelector('.how-glow');
    const maxTilt = 12;
    const maxShift = 15;
    let bounds;

    card.addEventListener('mouseenter', () => {
      bounds = card.getBoundingClientRect();
    });

    card.addEventListener('mousemove', (e) => {
      if (!bounds) return;
      const x = e.clientX - bounds.left;
      const y = e.clientY - bounds.top;
      const xPercent = x / bounds.width;
      const yPercent = y / bounds.height;

      const tiltX = (0.5 - yPercent) * maxTilt;
      const tiltY = (xPercent - 0.5) * maxTilt;

      card.style.transform = `perspective(800px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) scale3d(1.04,1.04,1.04)`;
      card.style.boxShadow = `${-tiltY * 1.5}px ${tiltX * 1.5}px 30px rgba(21,12,43,0.18)`;

      if (glow) {
        glow.style.left = `${x - 100}px`;
        glow.style.top = `${y - 100}px`;
        glow.style.opacity = '0.6';
      }
    });

    card.addEventListener('mouseleave', () => {
      card.style.transform = 'perspective(800px) rotateX(0deg) rotateY(0deg) scale3d(1,1,1)';
      card.style.boxShadow = '6px 6px 0 var(--ink)';
      if (glow) glow.style.opacity = '0';
    });
  });
});

// Render kalakar cards on landing page
document.addEventListener('DOMContentLoaded', () => {
  const grid = document.getElementById('kalakarGrid');
  if (grid && typeof CREATORS !== 'undefined') {
    grid.innerHTML = CREATORS.slice(0, 6).map(k => `
      <article class="kalakar-card tilt-card" style="background:linear-gradient(135deg,${k.avatar[0]},${k.avatar[1]})">
        <div class="kk-inner"><div class="kalakar-thumb" style="background:linear-gradient(135deg,${k.avatar[0]},${k.avatar[1]})"><span class="kalakar-badge">LV ${k.level}</span></div><h3>${k.name}</h3><p class="kk-role">${k.role} · ${k.city}</p><div class="kk-stats"><span>${k.kaam} kaam</span><span>${k.rating}★</span></div></div>
      </article>`).join('');
    if ('IntersectionObserver' in window) {
      const obs = new IntersectionObserver(entries => { entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('is-visible'); obs.unobserve(e.target); } }); }, { threshold: 0.12 });
      grid.querySelectorAll('.kalakar-card').forEach(c => obs.observe(c));
    }
  }
});
</script>
</body>
</html>
<?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views/pages/landing/index.blade.php ENDPATH**/ ?>