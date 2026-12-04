<?php
    $user = Auth::user();
    $currentRoute = request()->route()->getName();
?>

<nav class="mobile-bottom-nav">
    <?php if($user->isCreator()): ?>
        <a href="<?php echo e(route('creator.dashboard')); ?>" class="<?php echo e($currentRoute === 'creator.dashboard' ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            <span>Home</span>
        </a>
        <a href="<?php echo e(route('campaigns.index')); ?>" class="<?php echo e($currentRoute === 'campaigns.index' ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            <span>Browse</span>
        </a>
        <a href="<?php echo e(route('creator.applications')); ?>" class="<?php echo e($currentRoute === 'creator.applications' ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <span>Kaam</span>
        </a>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin:0;flex:1">
            <?php echo csrf_field(); ?>
            <button type="submit" style="width:100%;display:flex;flex-direction:column;align-items:center;gap:3px;padding:6px 4px;background:none;border:none;cursor:pointer;color:var(--ink-soft);font-size:0.62rem;font-weight:600">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="22" height="22"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Logout</span>
            </button>
        </form>

    <?php elseif($user->isBrand()): ?>
        <a href="<?php echo e(route('brand.dashboard')); ?>" class="<?php echo e($currentRoute === 'brand.dashboard' ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            <span>Home</span>
        </a>
        <a href="<?php echo e(route('brand.campaigns')); ?>" class="<?php echo e($currentRoute === 'brand.campaigns' ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            <span>Campaigns</span>
        </a>
        <a href="<?php echo e(route('brand.work')); ?>" class="<?php echo e($currentRoute === 'brand.work' ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
            <span>Work</span>
        </a>
        <a href="<?php echo e(route('brand.post')); ?>" class="<?php echo e($currentRoute === 'brand.post' ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            <span>Post</span>
        </a>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin:0;flex:1">
            <?php echo csrf_field(); ?>
            <button type="submit" style="width:100%;display:flex;flex-direction:column;align-items:center;gap:3px;padding:6px 4px;background:none;border:none;cursor:pointer;color:var(--ink-soft);font-size:0.62rem;font-weight:600">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="22" height="22"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span>Logout</span>
            </button>
        </form>
    <?php endif; ?>
</nav>
<?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views/components/mobile-nav.blade.php ENDPATH**/ ?>