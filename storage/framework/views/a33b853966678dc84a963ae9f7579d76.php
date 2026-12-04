<?php $__env->startSection('title', '404 — Page not found | KalakarBharat'); ?>

<?php $__env->startPush('head'); ?>
<style>
.error-page { min-height: 72vh; display: flex; align-items: center; justify-content: center; padding: 60px 24px; text-align: center; }
.error-code { font-family: var(--font-display); font-weight: 800; font-size: clamp(5rem, 18vw, 10rem); line-height: 1; background: linear-gradient(135deg, var(--violet), var(--pink), var(--lime)); -webkit-background-clip: text; background-clip: text; color: transparent; margin: 0 0 8px; }
.error-title { font-family: var(--font-display); font-weight: 700; font-size: clamp(1.3rem, 3vw, 1.8rem); margin: 0 0 12px; }
.error-sub { color: var(--ink-soft); max-width: 46ch; margin: 0 auto 30px; }
.error-emoji { font-size: 2.2rem; display: block; margin-bottom: 12px; }
.error-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="error-page">
  <div>
    <span class="error-emoji">🎨</span>
    <h1 class="error-code">404</h1>
    <h2 class="error-title">This page ghosted us.</h2>
    <p class="error-sub">The page you're looking for doesn't exist — maybe the kaam moved, or the link is outdated. Let's get you back to something real.</p>
    <div class="error-actions">
      <a href="<?php echo e(route('home')); ?>" class="btn btn-primary btn-lg">Back to home</a>
      <a href="<?php echo e(route('crafts')); ?>" class="btn btn-ghost btn-lg">Browse crafts</a>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\errors\404.blade.php ENDPATH**/ ?>