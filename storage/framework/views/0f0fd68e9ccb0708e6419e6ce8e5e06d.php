<?php $__env->startSection('title', 'Log in — KalakarBharat'); ?>

<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:420px;width:100%;padding:32px">
    <div style="text-align:center;margin-bottom:24px">
        <a href="<?php echo e(route('home')); ?>" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none">
            <span class="logo-mark" style="width:42px;height:42px;font-size:1.1rem">K</span>
            <span class="logo-text" style="font-size:1.1rem">Kalakar<em>Bharat</em></span>
        </a>
        <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.2rem;margin-top:18px">Welcome back 👋</h2>
        <p style="color:var(--ink-soft);font-size:0.85rem;margin-top:4px">Log in to your account</p>
    </div>

    <?php if($errors->any()): ?>
        <div style="padding:10px 14px;border-radius:10px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.82rem;margin-bottom:16px">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>
        <div style="margin-bottom:14px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="you@example.com"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>
        <div style="margin-bottom:20px">
            <label style="display:flex;justify-content:space-between;align-items:center;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">
                Password
                <a href="<?php echo e(route('password.request')); ?>" style="font-weight:500;color:var(--violet);text-decoration:none;font-size:0.75rem">Forgot password?</a>
            </label>
            <input type="password" name="password" required placeholder="••••••••"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-weight:700">
            Log in
        </button>
    </form>

    <div style="text-align:center;margin-top:16px;font-size:0.82rem;color:var(--ink-soft)">
        Don't have an account? <a href="<?php echo e(route('register')); ?>" style="color:var(--violet);font-weight:600;text-decoration:none">Join free</a>
    </div>


</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views/pages/auth/login.blade.php ENDPATH**/ ?>