<?php $__env->startSection('title', 'About — KalakarBharat'); ?>

<?php $__env->startSection('content'); ?>
<style>
.about-hero { text-align: center; padding: 100px 24px 60px; }
.about-hero h1 { font-family: var(--font-display); font-weight: 800; font-size: clamp(2.2rem, 5vw, 3.5rem); margin: 0 0 20px; line-height: 1.1; }
.about-hero p { color: var(--ink-soft); max-width: 55ch; margin: 0 auto; font-size: 1.1rem; line-height: 1.7; }
.about-section { padding: 80px 24px; max-width: var(--wrap); margin: 0 auto; }
.about-section.dark { background: #150c2b; color: #f6f3ff; max-width: none; width: 100%; }
.about-section.dark .eyebrow-about { color: #ff4d94; }
.about-section.dark h2 { color: #f6f3ff; }
.about-section.dark p { color: rgba(246,243,255,0.7); }
.about-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 40px; }
.about-card { background: rgba(246,243,255,0.06); border: 1.5px solid rgba(246,243,255,0.1); border-radius: 20px; padding: 36px 28px; transition: transform 0.3s, border-color 0.4s; }
.about-card:hover { transform: translateY(-6px); }
.about-card:nth-child(1):hover { border-color: var(--violet); }
.about-card:nth-child(2):hover { border-color: var(--pink); }
.about-card:nth-child(3):hover { border-color: var(--lime); }
.about-card-icon { font-size: 2.4rem; margin-bottom: 16px; display: block; }
.about-card h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.2rem; margin: 0 0 10px; color: #f6f3ff; }
.about-card p { font-size: 0.92rem; line-height: 1.6; margin: 0; color: rgba(246,243,255,0.6); }
.stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin: 50px 0; text-align: center; }
.stats-row .stat-item h3 { font-family: var(--font-display); font-weight: 800; font-size: clamp(2rem, 3vw, 2.8rem); margin: 0 0 6px; }
.stats-row .stat-item h3.v { color: #6c3ce9; }
.stats-row .stat-item h3.p { color: #ff4d94; }
.stats-row .stat-item h3.l { color: #a8d600; }
.stats-row .stat-item h3.c { color: #ff7a45; }
.stats-row .stat-item p { font-family: var(--font-mono); font-size: 0.82rem; color: rgba(246,243,255,0.55); margin: 0; }
.mission-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; margin-top: 40px; }
.mission-text h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.5rem; margin: 0 0 14px; color: #f6f3ff; }
.mission-text p { font-size: 0.95rem; line-height: 1.7; color: rgba(246,243,255,0.65); margin: 0 0 16px; }
.mission-visual { display: flex; flex-direction: column; gap: 16px; }
.mission-badge { display: flex; align-items: center; gap: 14px; padding: 18px 22px; border-radius: 16px; background: rgba(246,243,255,0.06); border: 1.5px solid rgba(246,243,255,0.1); transition: border-color 0.3s; }
.mission-badge:hover { border-color: var(--violet); }
.mission-badge-icon { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; font-size: 1.4rem; flex-shrink: 0; }
.mission-badge:nth-child(1) .mission-badge-icon { background: rgba(108,60,233,0.15); }
.mission-badge:nth-child(2) .mission-badge-icon { background: rgba(255,77,148,0.15); }
.mission-badge:nth-child(3) .mission-badge-icon { background: rgba(207,255,77,0.15); }
.mission-badge-text p { margin: 0; font-size: 0.9rem; color: rgba(246,243,255,0.7); }
.mission-badge-text strong { color: #f6f3ff; }
.team-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 40px; }
.team-card { background: var(--paper-2); border: 2px solid var(--line); border-radius: 20px; padding: 32px 24px; text-align: center; transition: transform 0.3s, border-color 0.3s; }
.team-card:hover { transform: translateY(-6px); border-color: var(--violet); }
.team-avatar { width: 72px; height: 72px; border-radius: 50%; display: grid; place-items: center; font-size: 1.8rem; font-weight: 800; color: #fff; margin: 0 auto 16px; }
.team-card:nth-child(1) .team-avatar { background: linear-gradient(135deg, #6c3ce9, #9b6bff); }
.team-card:nth-child(2) .team-avatar { background: linear-gradient(135deg, #ff4d94, #ff7ab8); }
.team-card:nth-child(3) .team-avatar { background: linear-gradient(135deg, #cfff4d, #a8d600); color: #150c2b; }
.team-card h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.1rem; margin: 0 0 4px; }
.team-card .team-role { font-family: var(--font-mono); font-size: 0.78rem; color: var(--violet); margin: 0 0 12px; }
.team-card p { font-size: 0.88rem; color: var(--ink-soft); line-height: 1.6; margin: 0; }
.timeline { position: relative; max-width: 700px; margin: 50px auto 0; padding-left: 40px; }
.timeline::before { content: ''; position: absolute; left: 15px; top: 0; bottom: 0; width: 3px; background: linear-gradient(180deg, var(--violet), var(--pink), var(--lime)); border-radius: 3px; }
.timeline-item { position: relative; margin-bottom: 36px; }
.timeline-item::before { content: ''; position: absolute; left: -32px; top: 6px; width: 14px; height: 14px; border-radius: 50%; border: 3px solid var(--violet); background: #150c2b; }
.timeline-item:nth-child(2)::before { border-color: var(--pink); }
.timeline-item:nth-child(3)::before { border-color: var(--lime); }
.timeline-item:nth-child(4)::before { border-color: var(--coral); }
.timeline-year { font-family: var(--font-mono); font-size: 0.75rem; font-weight: 700; color: var(--violet); margin-bottom: 6px; }
.timeline-item:nth-child(2) .timeline-year { color: var(--pink); }
.timeline-item:nth-child(3) .timeline-year { color: var(--lime); }
.timeline-item:nth-child(4) .timeline-year { color: var(--coral); }
.timeline-item h4 { font-family: var(--font-display); font-weight: 700; font-size: 1.05rem; margin: 0 0 6px; }
.timeline-item p { font-size: 0.88rem; color: rgba(246,243,255,0.6); margin: 0; line-height: 1.5; }
.about-cta { background: linear-gradient(135deg, #150c2b, #1a0e3e); color: #f6f3ff; text-align: center; padding: 80px 24px; max-width: none; }
.about-cta h2 { font-family: var(--font-display); font-weight: 800; font-size: clamp(1.8rem, 4vw, 2.6rem); margin: 0 0 16px; }
.about-cta p { color: rgba(246,243,255,0.7); max-width: 48ch; margin: 0 auto 30px; font-size: 1.05rem; }
@media (max-width: 768px) {
  .about-grid, .team-grid { grid-template-columns: 1fr; }
  .stats-row { grid-template-columns: repeat(2, 1fr); }
  .mission-grid { grid-template-columns: 1fr; }
}
</style>


<div class="about-hero">
  <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:var(--violet);margin-bottom:16px">✦ our story</p>
  <h1>We're building the <span class="hl hl-violet">backbone</span> of India's <span class="hl hl-pink">creator</span> economy.</h1>
  <p>KalakarBharat connects India's next-gen creators directly with startups. No agencies, no middlemen, no chasing invoices. Just real kaam, real payments, and real careers.</p>
</div>


<section class="about-section dark">
  <div style="max-width:var(--wrap);margin:0 auto;text-align:center">
    <div class="stats-row">
      <div class="stat-item"><h3 class="v">4,200+</h3><p>Active Creators</p></div>
      <div class="stat-item"><h3 class="p">850+</h3><p>Startup Partners</p></div>
      <div class="stat-item"><h3 class="l">₹2.1Cr+</h3><p>Paid Out</p></div>
      <div class="stat-item"><h3 class="c">12,500+</h3><p>Kaam Completed</p></div>
    </div>
  </div>
</section>


<section class="about-section dark">
  <div style="max-width:var(--wrap);margin:0 auto">
    <p class="eyebrow-about" style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;margin-bottom:10px">our mission</p>
    <h2 style="font-family:var(--font-display);font-weight:700;font-size:clamp(1.8rem,3vw,2.4rem);margin:0 0 10px">Why KalakarBharat exists.</h2>
    <div class="mission-grid">
      <div class="mission-text">
        <h3>The problem</h3>
        <p>India has millions of talented young creators — illustrators, animators, designers, writers — but most of them struggle to find consistent, well-paying work. Agencies take 30-40% cuts. Freelance platforms are race-to-the-bottom bidding wars. And getting paid? Good luck chasing invoices.</p>
        <h3>Our solution</h3>
        <p>We built a platform where creators showcase their craft (not their follower count), startups discover them by skill and level, and every payment is protected by escrow. Flat 20% fee. No subscriptions. No hidden charges.</p>
      </div>
      <div class="mission-visual">
        <div class="mission-badge">
          <div class="mission-badge-icon">🎨</div>
          <div class="mission-badge-text"><p><strong>Craft-first discovery</strong> — Find creators by skill, not popularity</p></div>
        </div>
        <div class="mission-badge">
          <div class="mission-badge-icon">🔒</div>
          <div class="mission-badge-text"><p><strong>Escrow payments</strong> — Funds held safely until work is approved</p></div>
        </div>
        <div class="mission-badge">
          <div class="mission-badge-icon">📈</div>
          <div class="mission-badge-text"><p><strong>Level system</strong> — Complete kaam, earn levels, unlock better opportunities</p></div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="about-section dark">
  <div style="max-width:var(--wrap);margin:0 auto;text-align:center">
    <p class="eyebrow-about" style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;margin-bottom:10px">our journey</p>
    <h2 style="font-family:var(--font-display);font-weight:700;font-size:clamp(1.8rem,3vw,2.4rem);margin:0 0 10px">From idea to <span class="hl" style="background:#ff4d94;color:#fff">movement</span>.</h2>
    <div class="timeline">
      <div class="timeline-item">
        <div class="timeline-year">2024 — Q1</div>
        <h4>Founded KalakarBharat</h4>
        <p>Started with a simple idea: young creators deserve better than freelance platforms. Built the first version in 3 months with a team of 4.</p>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2024 — Q3</div>
        <h4>Launched Escrow Payments</h4>
        <p>Integrated escrow system so creators never have to chase invoices. First ₹10L paid out within 3 months of launch.</p>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2025 — Q1</div>
        <h4>1,000 Creators Milestone</h4>
        <p>Crossed 1,000 active creators across 12 craft categories. 200+ startups on board. Featured in YourStory and Inc42.</p>
      </div>
      <div class="timeline-item">
        <div class="timeline-year">2025 — Q3</div>
        <h4>Level System & Priority Listing</h4>
        <p>Launched the creator level system. Top creators now earn 3x more than when they joined. Crossed ₹2Cr in total payouts.</p>
      </div>
    </div>
  </div>
</section>


<section class="about-section">
  <div style="text-align:center">
    <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:var(--violet);margin-bottom:10px">the team</p>
    <h2 style="font-family:var(--font-display);font-weight:700;font-size:clamp(1.8rem,3vw,2.4rem);margin:0 0 10px">Built by people who get it.</h2>
    <p style="color:var(--ink-soft);max-width:48ch;margin:0 auto;font-size:1rem">We've been creators, freelancers, and startup founders. We know what it's like to chase invoices and beg for reviews.</p>
  </div>
  <div class="team-grid">
    <div class="team-card">
      <div class="team-avatar">A</div>
      <h3>Arjun Mehta</h3>
      <p class="team-role">Co-Founder & CEO</p>
      <p>Former freelance illustrator. Built KalakarBharat because he was tired of agencies taking 40% of his hard-earned money.</p>
    </div>
    <div class="team-card">
      <div class="team-avatar">P</div>
      <h3>Priya Sharma</h3>
      <p class="team-role">Co-Founder & CTO</p>
      <p>Ex-Flipkart engineer. Believes technology should empower creators, not exploit them. Handles all things tech.</p>
    </div>
    <div class="team-card">
      <div class="team-avatar">R</div>
      <h3>Rohan Das</h3>
      <p class="team-role">Head of Community</p>
      <p>Ex-Content Creator with 50K followers. Now helps 4,200+ creators on the platform find their best kaam.</p>
    </div>
  </div>
</section>


<section class="about-section dark">
  <div style="max-width:var(--wrap);margin:0 auto;text-align:center">
    <p class="eyebrow-about" style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;margin-bottom:10px">what we believe</p>
    <h2 style="font-family:var(--font-display);font-weight:700;font-size:clamp(1.8rem,3vw,2.4rem);margin:0 0 30px">Our values.</h2>
    <div class="about-grid">
      <div class="about-card">
        <span class="about-card-icon">🎯</span>
        <h3>Craft over clout</h3>
        <p>We rank creators by skill level and completed kaam — not followers, not connections. A LV 12 illustrator from Nagpur beats a random influencer every time.</p>
      </div>
      <div class="about-card">
        <span class="about-card-icon">🤝</span>
        <h3>Fair by default</h3>
        <p>20% flat fee. No subscriptions, no hidden charges, no "premium listings." Creators keep 80% of what they earn. Always.</p>
      </div>
      <div class="about-card">
        <span class="about-card-icon">🔒</span>
        <h3>Trust is non-negotiable</h3>
        <p>Escrow protects every transaction. Startups pay upfront, creators deliver with confidence, and nobody gets ghosted on payment.</p>
      </div>
    </div>
  </div>
</section>


<section class="about-cta">
  <h2>Join India's fastest-growing creator platform.</h2>
  <p>Whether you're a creator looking for real kaam or a startup hiring for real talent — KalakarBharat is where it happens.</p>
  <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg">Create your card</a>
    <a href="<?php echo e(route('register')); ?>" class="btn btn-ghost btn-lg" style="border-color:rgba(255,255,255,0.3);color:#fff">Post a kaam</a>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\landing\about.blade.php ENDPATH**/ ?>