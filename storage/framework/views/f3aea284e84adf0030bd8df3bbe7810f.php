<?php $__env->startSection('title', 'Stories — KalakarBharat'); ?>

<?php $__env->startSection('content'); ?>
<style>
.stories-hero { text-align: center; padding: 100px 24px 60px; }
.stories-hero h1 { font-family: var(--font-display); font-weight: 800; font-size: clamp(2.2rem, 5vw, 3.5rem); margin: 0 0 20px; line-height: 1.1; }
.stories-hero p { color: var(--ink-soft); max-width: 50ch; margin: 0 auto; font-size: 1.1rem; line-height: 1.7; }
.stories-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; max-width: var(--wrap); margin: 0 auto; padding: 0 24px; }
.story-card { background: var(--paper-2); border: 2px solid var(--line); border-radius: 20px; padding: 32px 28px; transition: transform 0.3s, border-color 0.3s; }
.story-card:hover { transform: translateY(-6px); border-color: var(--violet); }
.story-card:nth-child(2):hover { border-color: var(--pink); }
.story-card:nth-child(3):hover { border-color: var(--lime); }
.story-card:nth-child(4):hover { border-color: var(--coral); }
.story-card:nth-child(5):hover { border-color: var(--violet); }
.story-card:nth-child(6):hover { border-color: var(--pink); }
.story-top { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
.story-avatar { width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center; font-size: 1.2rem; font-weight: 800; color: #fff; flex-shrink: 0; }
.story-card:nth-child(1) .story-avatar { background: linear-gradient(135deg, #6c3ce9, #9b6bff); }
.story-card:nth-child(2) .story-avatar { background: linear-gradient(135deg, #ff4d94, #ff7ab8); }
.story-card:nth-child(3) .story-avatar { background: linear-gradient(135deg, #cfff4d, #a8d600); color: #150c2b; }
.story-card:nth-child(4) .story-avatar { background: linear-gradient(135deg, #ff7a45, #ff9e7a); }
.story-card:nth-child(5) .story-avatar { background: linear-gradient(135deg, #6c3ce9, #ff4d94); }
.story-card:nth-child(6) .story-avatar { background: linear-gradient(135deg, #ff4d94, #cfff4d); }
.story-name { font-family: var(--font-display); font-weight: 700; font-size: 1.05rem; margin: 0; }
.story-role { font-family: var(--font-mono); font-size: 0.75rem; color: var(--ink-soft); margin: 0; }
.story-headline { font-family: var(--font-display); font-weight: 700; font-size: 1.1rem; margin: 0 0 10px; }
.story-card:nth-child(odd) .story-headline { color: var(--violet); }
.story-card:nth-child(even) .story-headline { color: var(--pink); }
.story-quote { color: var(--ink-soft); font-size: 0.92rem; line-height: 1.65; margin: 0 0 16px; font-style: italic; }
.story-stats { display: flex; gap: 12px; }
.story-stat { font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; padding: 5px 12px; border-radius: 999px; }
.story-stat.v { background: rgba(108,60,233,0.1); color: #6c3ce9; }
.story-stat.p { background: rgba(255,77,148,0.1); color: #ff4d94; }
.story-stat.l { background: rgba(207,255,77,0.15); color: #6a8a00; }
.stories-dark { background: #150c2b; color: #f6f3ff; max-width: none; width: 100%; padding: 70px 24px; text-align: center; }
.stories-dark h2 { color: #f6f3ff; }
.stories-dark p { color: rgba(246,243,255,0.65); }
.startup-stories { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; max-width: var(--wrap); margin: 40px auto 0; }
.startup-card { background: rgba(246,243,255,0.06); border: 1.5px solid rgba(246,243,255,0.1); border-radius: 16px; padding: 28px 24px; text-align: left; transition: transform 0.3s, border-color 0.3s; }
.startup-card:hover { transform: translateY(-6px); }
.startup-card:nth-child(1):hover { border-color: #6c3ce9; }
.startup-card:nth-child(2):hover { border-color: #ff4d94; }
.startup-card:nth-child(3):hover { border-color: #cfff4d; }
.startup-card h4 { font-family: var(--font-display); font-weight: 700; font-size: 1rem; margin: 0 0 8px; color: #f6f3ff; }
.startup-card p { font-size: 0.88rem; line-height: 1.6; margin: 0; color: rgba(246,243,255,0.6); }
.startup-card .startup-tag { font-family: var(--font-mono); font-size: 0.7rem; padding: 3px 10px; border-radius: 999px; display: inline-block; margin-top: 12px; }
.startup-card:nth-child(1) .startup-tag { background: rgba(108,60,233,0.15); color: #9b6bff; }
.startup-card:nth-child(2) .startup-tag { background: rgba(255,77,148,0.15); color: #ff7ab8; }
.startup-card:nth-child(3) .startup-tag { background: rgba(207,255,77,0.15); color: #cfff4d; }
.stories-cta { text-align: center; padding: 80px 24px; max-width: var(--wrap); margin: 0 auto; }
.stories-cta h2 { font-family: var(--font-display); font-weight: 800; font-size: clamp(1.8rem, 4vw, 2.6rem); margin: 0 0 16px; }
.stories-cta p { color: var(--ink-soft); max-width: 48ch; margin: 0 auto 30px; font-size: 1.05rem; }
@media (max-width: 768px) {
  .stories-grid { grid-template-columns: 1fr; }
  .startup-stories { grid-template-columns: 1fr; }
}
</style>


<div class="stories-hero">
  <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:var(--violet);margin-bottom:16px">✦ real people, real kaam</p>
  <h1>Stories from the <span class="hl hl-violet">community.</span></h1>
  <p>Real creators, real startups, real payments. Here's what happens when talent meets opportunity on KalakarBharat.</p>
</div>


<div class="stories-grid">
  <?php
  $stories = [
    ['name' => 'Ritu D.', 'role' => 'Illustrator · Pune', 'headline' => 'From ₹0 to ₹2.85L in 6 months', 'quote' => 'I joined KalakarBharat as a design student with zero professional experience. My first card got 3 views in a week. Now I have 42 completed kaam, LV 12, and I make more than most full-time designers. The escrow system means I never chase invoices anymore.', 'stats' => ['42 kaam', 'LV 12', '4.9★'], 'statClass' => 'v'],
    ['name' => 'Anmol S.', 'role' => 'Video Editor · Indore', 'headline' => 'Landed my dream startup gig', 'quote' => 'I was doing random Fiverr work for $5 per edit. A startup found me on KalakarBharat, loved my reel editing portfolio, and offered me a 3-month brand animation contract. That one kaam changed my career.', 'stats' => ['31 kaam', 'LV 9', '4.8★'], 'statClass' => 'p'],
    ['name' => 'Kavya N.', 'role' => 'Brand Designer · Kochi', 'headline' => 'LV 15 — highest rated on platform', 'quote' => 'The level system actually works. Every completed kaam pushed me higher, and now startups invite me directly to their campaigns. I have made over ₹4.2L in 8 months. No agency, no middlemen.', 'stats' => ['58 kaam', 'LV 15', '5★'], 'statClass' => 'l'],
    ['name' => 'Farhan A.', 'role' => 'Content Writer · Lucknow', 'headline' => 'Quit my agency job for freelancing', 'quote' => 'Agency life was burning me out — 12-hour days, ₹25K salary. KalakarBharat gave me 3 direct clients in my first month. I now earn 3x more working on my own terms.', 'stats' => ['24 kaam', 'LV 7', '4.7★'], 'statClass' => 'v'],
    ['name' => 'Sneha K.', 'role' => 'Photographer · Nagpur', 'headline' => 'From hobbyist to professional', 'quote' => 'I never thought my food photography hobby could become income. KalakarBharat connected me with 3 restaurant chains for their social media. The escrow system made me trust the platform from day one.', 'stats' => ['37 kaam', 'LV 11', '4.9★'], 'statClass' => 'p'],
    ['name' => 'Rohan B.', 'role' => 'Music Producer · Kolkata', 'headline' => 'Getting paid for what I love', 'quote' => 'I produce beats and jingles. Before KalakarBharat, I was making ₹0 from music. Now I have 19 completed kaam, a ₹1.8L portfolio, and two startups on retainer. This platform is the real deal.', 'stats' => ['19 kaam', 'LV 6', '4.6★'], 'statClass' => 'v'],
  ];
  ?>
  <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="story-card">
    <div class="story-top">
      <div class="story-avatar"><?php echo e($story['name'][0]); ?></div>
      <div>
        <p class="story-name"><?php echo e($story['name']); ?></p>
        <p class="story-role"><?php echo e($story['role']); ?></p>
      </div>
    </div>
    <h3 class="story-headline"><?php echo e($story['headline']); ?></h3>
    <p class="story-quote">"<?php echo e($story['quote']); ?>"</p>
    <div class="story-stats">
      <?php $__currentLoopData = $story['stats']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <span class="story-stat <?php echo e($story['statClass']); ?>"><?php echo e($stat); ?></span>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<section class="stories-dark">
  <div style="max-width:var(--wrap);margin:0 auto;text-align:center">
    <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:#ff4d94;margin-bottom:10px">startup stories</p>
    <h2 style="font-family:var(--font-display);font-weight:700;font-size:clamp(1.6rem,3vw,2.2rem);margin:0">What startups are saying.</h2>
  </div>
  <div class="startup-stories">
    <div class="startup-card">
      <h4>FinLeap — Fintech Startup</h4>
      <p>"Found an animator in Indore within a day. She understood our brand faster than any agency we'd briefed before. 3x faster delivery, 60% less cost."</p>
      <span class="startup-tag">8 kaam completed</span>
    </div>
    <div class="startup-card">
      <h4>GrowthNesters — EdTech</h4>
      <p>"We needed a complete brand identity in 2 weeks. Posted a kaam, got 5 applications by evening, hired the perfect designer next day. Insane speed."</p>
      <span class="startup-tag">12 kaam completed</span>
    </div>
    <div class="startup-card">
      <h4>ChaiCircuit — D2C Brand</h4>
      <p>"The escrow system made it easy to trust creators we'd never met. Zero payment disputes in 6 months. This is how freelancing should work."</p>
      <span class="startup-tag">6 kaam completed</span>
    </div>
  </div>
</section>


<section class="stories-cta">
  <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:var(--violet);margin-bottom:10px">your story starts here</p>
  <h2>Write your own <span class="hl hl-pink">success story.</span></h2>
  <p>Whether you're a creator looking for real kaam or a startup hiring for real talent — it all starts with one card.</p>
  <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg">Create your card</a>
    <a href="<?php echo e(route('how-it-works')); ?>" class="btn btn-ghost btn-lg">See how it works →</a>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\landing\stories.blade.php ENDPATH**/ ?>