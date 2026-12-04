<?php $__env->startSection('title', 'Crafts — KalakarBharat'); ?>

<?php $__env->startSection('content'); ?>
<style>
.crafts-hero { text-align: center; padding: 100px 24px 60px; }
.crafts-hero h1 { font-family: var(--font-display); font-weight: 800; font-size: clamp(2.2rem, 5vw, 3.5rem); margin: 0 0 20px; line-height: 1.1; }
.crafts-hero p { color: var(--ink-soft); max-width: 55ch; margin: 0 auto; font-size: 1.1rem; line-height: 1.7; }
.crafts-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; max-width: var(--wrap); margin: 0 auto; padding: 0 24px; }
.craft-card { background: var(--paper-2); border: 2px solid var(--line); border-radius: 20px; padding: 32px 24px; transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s; cursor: pointer; position: relative; overflow: hidden; }
.craft-card:hover { transform: translateY(-6px); }
.craft-card:nth-child(1):hover { border-color: #6c3ce9; box-shadow: 0 16px 40px rgba(108,60,233,0.15); }
.craft-card:nth-child(2):hover { border-color: #ff4d94; box-shadow: 0 16px 40px rgba(255,77,148,0.15); }
.craft-card:nth-child(3):hover { border-color: #cfff4d; box-shadow: 0 16px 40px rgba(207,255,77,0.15); }
.craft-card:nth-child(4):hover { border-color: #ff7a45; box-shadow: 0 16px 40px rgba(255,122,69,0.15); }
.craft-card:nth-child(5):hover { border-color: #6c3ce9; box-shadow: 0 16px 40px rgba(108,60,233,0.15); }
.craft-card:nth-child(6):hover { border-color: #ff4d94; box-shadow: 0 16px 40px rgba(255,77,148,0.15); }
.craft-card:nth-child(7):hover { border-color: #cfff4d; box-shadow: 0 16px 40px rgba(207,255,77,0.15); }
.craft-card:nth-child(8):hover { border-color: #ff7a45; box-shadow: 0 16px 40px rgba(255,122,69,0.15); }
.craft-card:nth-child(9):hover { border-color: #6c3ce9; box-shadow: 0 16px 40px rgba(108,60,233,0.15); }
.craft-card:nth-child(10):hover { border-color: #ff4d94; box-shadow: 0 16px 40px rgba(255,77,148,0.15); }
.craft-card-icon { font-size: 2.8rem; margin-bottom: 16px; display: block; }
.craft-card h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.15rem; margin: 0 0 8px; }
.craft-card p { color: var(--ink-soft); font-size: 0.9rem; line-height: 1.55; margin: 0 0 16px; }
.craft-count { font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; padding: 4px 12px; border-radius: 999px; display: inline-block; }
.craft-card:nth-child(odd) .craft-count { background: rgba(108,60,233,0.1); color: #6c3ce9; }
.craft-card:nth-child(even) .craft-count { background: rgba(255,77,148,0.1); color: #ff4d94; }
.crafts-section-dark { background: #150c2b; color: #f6f3ff; max-width: none; width: 100%; padding: 70px 24px; text-align: center; }
.crafts-section-dark p { color: rgba(246,243,255,0.65); }
.crafts-cta { text-align: center; padding: 80px 24px; max-width: var(--wrap); margin: 0 auto; }
.crafts-cta h2 { font-family: var(--font-display); font-weight: 800; font-size: clamp(1.8rem, 4vw, 2.6rem); margin: 0 0 16px; }
.crafts-cta p { color: var(--ink-soft); max-width: 48ch; margin: 0 auto 30px; font-size: 1.05rem; }
@media (max-width: 768px) { .crafts-grid { grid-template-columns: 1fr; } }
</style>


<div class="crafts-hero">
  <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:var(--violet);margin-bottom:16px">✦ explore</p>
  <h1>Every craft. <span class="hl hl-violet">Every skill.</span><br>One platform.</h1>
  <p>From illustration to meme marketing, we've got <?php echo e($categories->count()); ?> craft categories with <?php echo e(number_format($creatorCounts->sum())); ?>+ pre-vetted creators ready for real kaam.</p>
</div>


<div class="crafts-grid">
  <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <?php $count = (int) ($creatorCounts[$category->slug] ?? 0); ?>
  <div class="craft-card">
    <span class="craft-card-icon"><?php echo e($category->icon ?? '✦'); ?></span>
    <h3><?php echo e($category->name); ?></h3>
    <p><?php echo e($category->description ?: 'Creative work in ' . $category->name . ' — post a kaam and find the right creator.'); ?></p>
    <span class="craft-count"><?php echo e($count); ?> creator<?php echo e($count === 1 ? '' : 's'); ?></span>
  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <div class="craft-card">
    <span class="craft-card-icon">✦</span>
    <h3>More crafts coming soon</h3>
    <p>New categories are on the way — sign up and be the first in your craft.</p>
  </div>
  <?php endif; ?>
</div>


<section class="crafts-section-dark">
  <div style="max-width:var(--wrap);margin:0 auto">
    <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:#ff4d94;margin-bottom:10px">platform stats</p>
    <h2 style="font-family:var(--font-display);font-weight:700;font-size:clamp(1.6rem,3vw,2.2rem);margin:0 0 30px">Crafts that get hired.</h2>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px">
      <div><h3 style="font-family:var(--font-display);font-weight:800;font-size:2rem;margin:0 0 4px;color:#6c3ce9"><?php echo e($categories->count()); ?></h3><p style="margin:0;font-size:0.85rem">Craft Categories</p></div>
      <div><h3 style="font-family:var(--font-display);font-weight:800;font-size:2rem;margin:0 0 4px;color:#ff4d94">48hrs</h3><p style="margin:0;font-size:0.85rem">Avg Response Time</p></div>
      <div><h3 style="font-family:var(--font-display);font-weight:800;font-size:2rem;margin:0 0 4px;color:#a8d600">95%</h3><p style="margin:0;font-size:0.85rem">Creator Satisfaction</p></div>
      <div><h3 style="font-family:var(--font-display);font-weight:800;font-size:2rem;margin:0 0 4px;color:#ff7a45">4.8★</h3><p style="margin:0;font-size:0.85rem">Avg Creator Rating</p></div>
    </div>
  </div>
</section>


<section class="crafts-cta">
  <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:var(--violet);margin-bottom:10px">ready to start?</p>
  <h2>Don't see your craft? <span class="hl hl-pink">Join anyway.</span></h2>
  <p>We're always adding new categories. If you're a creator with talent, we want you on the platform.</p>
  <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg">Create your card</a>
    <a href="<?php echo e(route('how-it-works')); ?>" class="btn btn-ghost btn-lg">See how it works →</a>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\landing\crafts.blade.php ENDPATH**/ ?>