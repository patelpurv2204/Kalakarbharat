<?php $__env->startSection('title', 'How it works — KalakarBharat'); ?>

<?php $__env->startSection('content'); ?>
<style>
.hiw-hero { text-align: center; padding: 100px 24px 50px; }
.hiw-hero h1 { font-family: var(--font-display); font-weight: 800; font-size: clamp(2.2rem, 5vw, 3.5rem); margin: 0 0 20px; line-height: 1.1; }
.hiw-hero p { color: var(--ink-soft); max-width: 50ch; margin: 0 auto; font-size: 1.1rem; line-height: 1.7; }
.hiw-section-dark { background: #150c2b; color: #f6f3ff; max-width: none; width: 100%; padding: 70px 24px; }
.hiw-section-dark h2 { color: #f6f3ff; }
.hiw-section-dark p { color: rgba(246,243,255,0.65); }
.hiw-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; max-width: var(--wrap); margin: 40px auto 0; }
.hiw-step { background: rgba(246,243,255,0.06); border: 1.5px solid rgba(246,243,255,0.1); border-radius: 20px; padding: 36px 28px; position: relative; overflow: hidden; transition: transform 0.3s, border-color 0.4s; }
.hiw-step:hover { transform: translateY(-6px); }
.hiw-step:nth-child(1):hover { border-color: #6c3ce9; }
.hiw-step:nth-child(2):hover { border-color: #ff4d94; }
.hiw-step:nth-child(3):hover { border-color: #cfff4d; }
.hiw-step:nth-child(4):hover { border-color: #ff7a45; }
.hiw-step:nth-child(5):hover { border-color: #6c3ce9; }
.hiw-step:nth-child(6):hover { border-color: #ff4d94; }
.hiw-step-num { font-family: var(--font-display); font-weight: 800; font-size: 3rem; position: absolute; top: 16px; right: 20px; opacity: 0.08; line-height: 1; }
.hiw-step:nth-child(1) .hiw-step-num { color: #6c3ce9; }
.hiw-step:nth-child(2) .hiw-step-num { color: #ff4d94; }
.hiw-step:nth-child(3) .hiw-step-num { color: #cfff4d; }
.hiw-step:nth-child(4) .hiw-step-num { color: #ff7a45; }
.hiw-step:nth-child(5) .hiw-step-num { color: #6c3ce9; }
.hiw-step:nth-child(6) .hiw-step-num { color: #ff4d94; }
.hiw-step-badge { font-family: var(--font-display); font-weight: 800; font-size: 0.72rem; padding: 4px 12px; border-radius: 999px; display: inline-block; margin-bottom: 14px; }
.hiw-step:nth-child(1) .hiw-step-badge { color: #6c3ce9; background: rgba(108,60,233,0.15); }
.hiw-step:nth-child(2) .hiw-step-badge { color: #ff4d94; background: rgba(255,77,148,0.15); }
.hiw-step:nth-child(3) .hiw-step-badge { color: #a8d600; background: rgba(207,255,77,0.15); }
.hiw-step:nth-child(4) .hiw-step-badge { color: #ff7a45; background: rgba(255,122,69,0.15); }
.hiw-step:nth-child(5) .hiw-step-badge { color: #6c3ce9; background: rgba(108,60,233,0.15); }
.hiw-step:nth-child(6) .hiw-step-badge { color: #ff4d94; background: rgba(255,77,148,0.15); }
.hiw-step h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.2rem; margin: 0 0 10px; color: #f6f3ff; }
.hiw-step p { font-size: 0.9rem; line-height: 1.6; margin: 0; color: rgba(246,243,255,0.6); }
.hiw-role-section { max-width: var(--wrap); margin: 0 auto; padding: 80px 24px; }
.hiw-role-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-top: 40px; }
.hiw-role-card { border-radius: 20px; padding: 40px 32px; }
.hiw-role-card.dark { background: #150c2b; color: #f6f3ff; border: 1.5px solid rgba(246,243,255,0.1); }
.hiw-role-card.light { background: var(--lime); color: #150c2b; }
.hiw-role-card h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.4rem; margin: 0 0 16px; }
.hiw-role-card ul { list-style: none; padding: 0; margin: 0 0 24px; }
.hiw-role-card li { font-size: 0.92rem; padding: 8px 0; border-bottom: 1px solid rgba(246,243,255,0.1); }
.hiw-role-card.light li { border-bottom-color: rgba(21,12,43,0.1); }
.hiw-role-card li::before { content: '→ '; color: #ff4d94; font-weight: 700; }
.hiw-role-card.light li::before { color: #6c3ce9; }
.hiw-faq { max-width: 800px; margin: 0 auto; padding: 80px 24px; }
.hiw-faq h2 { font-family: var(--font-display); font-weight: 700; font-size: clamp(1.6rem, 3vw, 2.2rem); margin: 0 0 30px; text-align: center; }
.hiw-faq-item { border-bottom: 1.5px solid var(--line); }
.hiw-faq-q { width: 100%; background: none; border: none; padding: 20px 0; display: flex; justify-content: space-between; align-items: center; cursor: pointer; font-family: var(--font-display); font-weight: 600; font-size: 1.02rem; color: var(--ink); text-align: left; }
.hiw-faq-q:hover { color: var(--violet); }
.hiw-faq-a { max-height: 0; overflow: hidden; transition: max-height 0.4s ease; }
.hiw-faq-item.open .hiw-faq-a { max-height: 300px; }
.hiw-faq-a p { padding: 0 0 20px; color: var(--ink-soft); font-size: 0.92rem; line-height: 1.7; margin: 0; }
.hiw-faq-arrow { width: 20px; height: 20px; color: var(--violet); transition: transform 0.3s; flex-shrink: 0; }
.hiw-faq-item.open .hiw-faq-arrow { transform: rotate(180deg); }
.hiw-cta { background: linear-gradient(135deg, #150c2b, #1a0e3e); color: #f6f3ff; text-align: center; padding: 80px 24px; max-width: none; }
.hiw-cta h2 { font-family: var(--font-display); font-weight: 800; font-size: clamp(1.8rem, 4vw, 2.6rem); margin: 0 0 16px; }
.hiw-cta p { color: rgba(246,243,255,0.7); max-width: 48ch; margin: 0 auto 30px; font-size: 1.05rem; }
@media (max-width: 768px) {
  .hiw-steps { grid-template-columns: 1fr; }
  .hiw-role-grid { grid-template-columns: 1fr; }
}
</style>


<div class="hiw-hero">
  <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:var(--violet);margin-bottom:16px">✦ simple as 1-2-3</p>
  <h1>How KalakarBharat <span class="hl hl-violet">works.</span></h1>
  <p>From sign-up to getting paid — everything happens on one platform. No agencies, no middlemen, no chasing invoices.</p>
</div>


<section class="hiw-section-dark">
  <div style="max-width:var(--wrap);margin:0 auto;text-align:center">
    <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:#ff4d94;margin-bottom:10px">for creators</p>
    <h2 style="font-family:var(--font-display);font-weight:700;font-size:clamp(1.6rem,3vw,2.2rem);margin:0">Your journey in 6 steps.</h2>
  </div>
  <div class="hiw-steps">
    <div class="hiw-step"><span class="hiw-step-num">01</span><span class="hiw-step-badge">Step 1</span><h3>Build your card</h3><p>Showcase your best work, pick your craft categories, set your rates. Takes 5 minutes — looks better than any portfolio site.</p></div>
    <div class="hiw-step"><span class="hiw-step-num">02</span><span class="hiw-step-badge">Step 2</span><h3>Get discovered</h3><p>Startups browse by craft, level, and location. They see real portfolios, not stock ratings or follower counts.</p></div>
    <div class="hiw-step"><span class="hiw-step-num">03</span><span class="hiw-step-badge">Step 3</span><h3>Apply for kaam</h3><p>Found a match? Apply with your rate and timeline. Startups review and accept within 48 hours on average.</p></div>
    <div class="hiw-step"><span class="hiw-step-num">04</span><span class="hiw-step-badge">Step 4</span><h3>Work & deliver</h3><p>Milestones tracked in-chat. Feedback built in. Scope creep protected. Ship the kaam your way.</p></div>
    <div class="hiw-step"><span class="hiw-step-num">05</span><span class="hiw-step-badge">Step 5</span><h3>Get paid</h3><p>Escrow-protected payments. Released when milestones approved. Flat 20% platform fee. Straight to your account.</p></div>
    <div class="hiw-step"><span class="hiw-step-num">06</span><span class="hiw-step-badge">Step 6</span><h3>Level up</h3><p>Complete kaam → earn levels → unlock priority listing, higher visibility, and better rates. LV 15 creators earn 3x more.</p></div>
  </div>
</section>


<div class="hiw-role-section">
  <div style="text-align:center">
    <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:var(--violet);margin-bottom:10px">for everyone</p>
    <h2 style="font-family:var(--font-display);font-weight:700;font-size:clamp(1.6rem,3vw,2.2rem);margin:0">Built for both sides.</h2>
  </div>
  <div class="hiw-role-grid">
    <div class="hiw-role-card dark">
      <h3>🚀 For Startups</h3>
      <ul>
        <li>Post unlimited kaam for free</li>
        <li>Filter creators by craft, city, budget</li>
        <li>See real portfolios and ratings</li>
        <li>Pay through escrow — zero risk</li>
        <li>Direct chat, no bidding wars</li>
        <li>Review milestones before paying</li>
      </ul>
      <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">Post your first kaam →</a>
    </div>
    <div class="hiw-role-card light">
      <h3>🎨 For Creators</h3>
      <ul>
        <li>Free to create your card</li>
        <li>Showcase your best work</li>
        <li>Get discovered by real startups</li>
        <li>Keep 80% of every payment</li>
        <li>Earn levels, unlock priority listing</li>
        <li>Chat directly, agree your terms</li>
      </ul>
      <a href="<?php echo e(route('register')); ?>" class="btn btn-ghost" style="border-color:rgba(21,12,43,0.3);color:#150c2b">Create your card →</a>
    </div>
  </div>
</div>


<div class="hiw-faq">
  <h2>Frequently asked <span class="hl hl-pink">questions.</span></h2>
  <?php
  $faqs = [
    ['q' => 'Is KalakarBharat free for creators?', 'a' => 'Yes! Creating your card is completely free. We only take a flat 20% fee when you get paid through escrow. No subscriptions, no hidden charges.'],
    ['q' => 'How does escrow protect me?', 'a' => 'The startup pays upfront before work begins. Funds are held securely until you deliver and they approve. No chasing invoices, no payment disputes.'],
    ['q' => 'How long does it take to get hired?', 'a' => 'Most creators get their first application response within 48 hours. Top-level creators (LV 10+) often get invited directly by startups.'],
    ['q' => 'What crafts are available?', 'a' => 'Illustration, video editing, brand identity, photography, content writing, music, animation, UI/UX, meme marketing, motion graphics, and more.'],
    ['q' => 'How does the level system work?', 'a' => 'Every completed kaam earns you progress. After 50 kaam, you level up. Higher levels unlock priority listing, better visibility, and access to premium campaigns.'],
  ];
  ?>
  <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="hiw-faq-item" onclick="this.classList.toggle('open')">
    <button class="hiw-faq-q"><?php echo e($faq['q']); ?> <svg class="hiw-faq-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></button>
    <div class="hiw-faq-a"><p><?php echo e($faq['a']); ?></p></div>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<section class="hiw-cta">
  <h2>Ready to start?</h2>
  <p>Join 4,200+ creators and 850+ startups already on KalakarBharat.</p>
  <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg">Join free</a>
    <a href="<?php echo e(route('crafts')); ?>" class="btn btn-ghost btn-lg" style="border-color:rgba(255,255,255,0.3);color:#fff">Browse crafts →</a>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\landing\how-it-works.blade.php ENDPATH**/ ?>