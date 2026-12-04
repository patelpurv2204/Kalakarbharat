<?php
    $user = Auth::user();
    $currentRoute = request()->route()->getName();
?>

<aside class="sidebar">
    
    <div class="sidebar-logo">
        <?php if($user->isCreator()): ?>
            <span class="logo-mark">K</span>
            <span>Kalakar<em>Bharat</em></span>
        <?php elseif($user->isBrand()): ?>
            <span class="logo-mark" style="background:var(--pink)"><?php echo e(substr($user->name, 0, 1)); ?></span>
            <span><?php echo e(strtok($user->name, ' ')); ?><em><?php echo e(strtok($user->name, ' ') ? '' : ''); ?></em></span>
        <?php else: ?>
            <span class="logo-mark" style="background:var(--danger)">⚡</span>
            <span>Kalakar<em>Admin</em></span>
        <?php endif; ?>
    </div>

    
    <?php if($user->isCreator()): ?>
        <div class="sidebar-section">
            <p class="sidebar-label">Dashboard</p>
            <a href="<?php echo e(route('creator.dashboard')); ?>" class="sidebar-link <?php echo e($currentRoute === 'creator.dashboard' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Overview
            </a>
            <a href="<?php echo e(route('creator.profile')); ?>" class="sidebar-link <?php echo e($currentRoute === 'creator.profile' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>My Card
            </a>
            <a href="<?php echo e(route('campaigns.index')); ?>" class="sidebar-link <?php echo e($currentRoute === 'campaigns.index' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>Browse Kaam
            </a>
            <a href="<?php echo e(route('creator.applications')); ?>" class="sidebar-link <?php echo e($currentRoute === 'creator.applications' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>My Applications
            </a>
            <a href="<?php echo e(route('creator.projects')); ?>" class="sidebar-link <?php echo e($currentRoute === 'creator.projects' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>Projects
            </a>
        </div>
        <div class="sidebar-section">
            <p class="sidebar-label">Finance</p>
            <a href="<?php echo e(route('payments')); ?>" class="sidebar-link <?php echo e($currentRoute === 'payments' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>Payments
            </a>
            <a href="<?php echo e(route('creator.payouts')); ?>" class="sidebar-link <?php echo e($currentRoute === 'creator.payouts' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>Payouts
            </a>
        </div>
    <?php endif; ?>

    
    <?php if($user->isBrand()): ?>
        <div class="sidebar-section">
            <p class="sidebar-label">Startup</p>
            <a href="<?php echo e(route('brand.dashboard')); ?>" class="sidebar-link <?php echo e($currentRoute === 'brand.dashboard' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Overview
            </a>
            <a href="<?php echo e(route('brand.discover')); ?>" class="sidebar-link <?php echo e($currentRoute === 'brand.discover' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Discover Creators
            </a>
            <a href="<?php echo e(route('brand.campaigns')); ?>" class="sidebar-link <?php echo e($currentRoute === 'brand.campaigns' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>My Campaigns
            </a>
            <a href="<?php echo e(route('brand.applicants')); ?>" class="sidebar-link <?php echo e($currentRoute === 'brand.applicants' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>Applicants
            </a>
            <a href="<?php echo e(route('brand.work')); ?>" class="sidebar-link <?php echo e($currentRoute === 'brand.work' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>Received Work
            </a>
            <a href="<?php echo e(route('brand.post')); ?>" class="sidebar-link <?php echo e($currentRoute === 'brand.post' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>Post Kaam
            </a>
            <a href="<?php echo e(route('brand.profile')); ?>" class="sidebar-link <?php echo e($currentRoute === 'brand.profile' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Company Profile
            </a>
        </div>
    <?php endif; ?>

    
    <?php if($user->isAdmin()): ?>
        <div class="sidebar-section">
            <p class="sidebar-label">Admin</p>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link <?php echo e($currentRoute === 'admin.dashboard' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Overview
            </a>
            <?php if($user->canAdmin('users')): ?>
            <a href="<?php echo e(route('admin.users')); ?>" class="sidebar-link <?php echo e(in_array($currentRoute, ['admin.users', 'admin.users.show']) ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Manage Users
            </a>
            <?php endif; ?>
            <?php if($user->canAdmin('payouts')): ?>
            <a href="<?php echo e(route('admin.payouts')); ?>" class="sidebar-link <?php echo e($currentRoute === 'admin.payouts' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>Escrow Payouts
            </a>
            <?php endif; ?>
            <?php if($user->canAdmin('payout-requests')): ?>
            <a href="<?php echo e(route('admin.payout-requests')); ?>" class="sidebar-link <?php echo e($currentRoute === 'admin.payout-requests' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4z"/></svg>Payout Requests
            </a>
            <?php endif; ?>
            <?php if($user->canAdmin('categories')): ?>
            <a href="<?php echo e(route('admin.categories')); ?>" class="sidebar-link <?php echo e($currentRoute === 'admin.categories' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h7v7H4z"/><path d="M13 4h7v7h-7z"/><path d="M4 13h7v7H4z"/><path d="M13 13h7v7h-7z"/></svg>Categories
            </a>
            <?php endif; ?>
            <?php if($user->canAdmin('reports')): ?>
            <a href="<?php echo e(route('admin.reports')); ?>" class="sidebar-link <?php echo e(in_array($currentRoute, ['admin.reports', 'admin.reports.users', 'admin.reports.user']) ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>Reports
            </a>
            <?php endif; ?>
            <a href="<?php echo e(route('payments')); ?>" class="sidebar-link <?php echo e($currentRoute === 'payments' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>Payments
            </a>
            <?php if($user->canAdmin('settings')): ?>
            <a href="<?php echo e(route('admin.settings')); ?>" class="sidebar-link <?php echo e($currentRoute === 'admin.settings' ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.09a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.09a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>Settings
            </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    
    <div class="sidebar-section">
        <p class="sidebar-label">Inbox</p>
        <a href="<?php echo e(route('notifications')); ?>" class="sidebar-link <?php echo e($currentRoute === 'notifications' ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>Notifications
        </a>
    </div>

    
    <div class="sidebar-user">
        <div style="width:36px;height:36px;border-radius:10px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,<?php echo e($user->avatar_color_1); ?>,<?php echo e($user->avatar_color_2); ?>)">
            <?php if($user->avatar): ?>
                <img src="<?php echo e(asset('storage/' . $user->avatar)); ?>" alt="<?php echo e($user->name); ?>" style="width:100%;height:100%;object-fit:cover">
            <?php else: ?>
                <div style="width:100%;height:100%;display:grid;place-items:center;color:#fff;font-weight:700;font-family:var(--font-display);font-size:0.9rem"><?php echo e($user->getAvatarInitial()); ?></div>
            <?php endif; ?>
        </div>
        <div class="sidebar-user-info">
            <div class="sidebar-user-name"><?php echo e($user->name); ?></div>
            <div class="sidebar-user-role">
                <?php if($user->isCreator()): ?>
                    LV <?php echo e($user->level); ?> · <?php echo e(ucfirst($user->craft ?? 'Multi-craft')); ?>

                <?php elseif($user->isBrand()): ?>
                    Startup · <?php echo e(ucfirst($user->company_stage ?? 'Brand')); ?>

                <?php else: ?>
                    <?php echo e($user->adminRoleLabel()); ?>

                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div style="padding:0 12px 12px">
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin:0">
            <?php echo csrf_field(); ?>
            <button type="submit" class="sidebar-link" style="width:100%;color:rgba(255,255,255,0.5);cursor:pointer;background:none;border:none;text-align:left;font:inherit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </button>
        </form>
    </div>
</aside>
<?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\components\sidebar.blade.php ENDPATH**/ ?>