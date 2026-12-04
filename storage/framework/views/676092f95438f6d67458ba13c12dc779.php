<?php $__env->startSection('title', 'Page expired | KalakarBharat'); ?>

<?php $__env->startPush('head'); ?>
<style>
.error-page { min-height: 72vh; display: flex; align-items: center; justify-content: center; padding: 60px 24px; text-align: center; }
.error-code { font-family: var(--font-display); font-weight: 800; font-size: clamp(4rem, 14vw, 8rem); line-height: 1; background: linear-gradient(135deg, var(--violet), var(--pink)); -webkit-background-clip: text; background-clip: text; color: transparent; margin: 0 0 8px; }
.error-title { font-family: var(--font-display); font-weight: 700; font-size: clamp(1.3rem, 3vw, 1.8rem); margin: 0 0 12px; }
.error-sub { color: var(--ink-soft); max-width: 46ch; margin: 0 auto 30px; }
.error-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="error-page">
  <div>
    <h1 class="error-code">419</h1>
    <h2 class="error-title">This page sat too long.</h2>
    <p class="error-sub">Your session expired while the page was open — usually after a long break or a server restart. Nothing was lost. Just head back and try again.</p>
    <div class="error-actions">
      <a href="<?php echo e(url()->previous() ?: route('login')); ?>" class="btn btn-primary btn-lg">Go back &amp; retry</a>
      <a href="<?php echo e(route('login')); ?>" class="btn btn-ghost btn-lg">Log in fresh</a>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\errors\419.blade.php ENDPATH**/ ?>