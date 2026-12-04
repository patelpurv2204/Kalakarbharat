<?php $__env->startSection('title', 'Admin Dashboard — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Platform Overview'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .sd-hero { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 20px 22px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .sd-hi { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; margin: 0 0 3px; }
    .sd-sub { font-size: 0.83rem; color: var(--ink-soft); margin: 0; }

    .sd-money { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 10px; }
    .sd-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 15px; }
    .sd-tile-value { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; line-height: 1.1; }
    .sd-tile-label { font-size: 0.7rem; color: var(--ink-soft); margin-top: 2px; }

    .sd-line { display: flex; flex-wrap: wrap; gap: 8px 18px; padding: 12px 16px; background: var(--paper); border: 1px solid var(--line); border-radius: 14px; font-size: 0.8rem; color: var(--ink-soft); margin-bottom: 18px; }
    .sd-line strong { color: var(--ink); font-family: var(--font-display); font-size: 0.9rem; }

    .sd-label { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--ink-soft); margin: 0 0 8px; }
    .sd-tools { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-bottom: 18px; }
    .sd-tool { display: block; background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 15px; text-decoration: none; color: var(--ink); font-weight: 600; font-size: 0.86rem; }
    .sd-tool span { display: block; font-weight: 400; font-size: 0.72rem; color: var(--ink-soft); margin-top: 2px; }

    .sd-card { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 18px 20px; }
    .sd-card-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
    .sd-card-head h3 { font-family: var(--font-display); font-size: 0.95rem; font-weight: 700; margin: 0; }

    @media (max-width: 900px) {
        .sd-money { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .sd-tools { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php $admin = auth()->user(); ?>

<div class="sd-hero">
    <div>
        <h2 class="sd-hi">Do this next</h2>
        <p class="sd-sub">
            <?php if($stats['awaiting_release'] > 0): ?>
                <?php echo e($stats['awaiting_release']); ?> payout<?php echo e($stats['awaiting_release'] === 1 ? '' : 's'); ?> ready to release to creators.
            <?php elseif(($stats['pending_payout_requests'] ?? 0) > 0): ?>
                <?php echo e($stats['pending_payout_requests']); ?> withdrawal request<?php echo e($stats['pending_payout_requests'] === 1 ? '' : 's'); ?> waiting for review.
            <?php else: ?>
                Nothing waiting. <?php echo e($stats['overdue_campaigns']); ?> overdue project<?php echo e($stats['overdue_campaigns'] === 1 ? '' : 's'); ?> to keep an eye on.
            <?php endif; ?>
        </p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <?php if($admin->canAdmin('payouts')): ?>
            <a href="<?php echo e(route('admin.payouts')); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Release payouts</a>
        <?php endif; ?>
        <?php if($admin->canAdmin('payout-requests')): ?>
            <a href="<?php echo e(route('admin.payout-requests')); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">Payout requests</a>
        <?php endif; ?>
    </div>
</div>

<div class="sd-money">
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--success)">₹<?php echo e(inr_short($stats['total_revenue'])); ?></div>
        <div class="sd-tile-label">Platform revenue</div>
    </div>
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--violet)">₹<?php echo e(inr_short($stats['in_escrow'])); ?></div>
        <div class="sd-tile-label">Held in escrow</div>
    </div>
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--success)"><?php echo e($stats['awaiting_release']); ?></div>
        <div class="sd-tile-label">Ready to release</div>
    </div>
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--pink)"><?php echo e($stats['held_payouts']); ?></div>
        <div class="sd-tile-label">Awaiting brand approval</div>
    </div>
</div>

<div class="sd-line">
    <span><strong><?php echo e($stats['total_users']); ?></strong> users</span>
    <span><strong><?php echo e($stats['total_creators']); ?></strong> creators</span>
    <span><strong><?php echo e($stats['total_campaigns']); ?></strong> kaam posted</span>
    <span><strong style="color:var(--danger)"><?php echo e($stats['overdue_campaigns']); ?></strong> overdue</span>
</div>

<p class="sd-label">Manage the platform</p>
<div class="sd-tools">
    <?php if($admin->canAdmin('users')): ?>
        <a href="<?php echo e(route('admin.users')); ?>" class="sd-tool">Users<span>Promote admins, suspend accounts</span></a>
    <?php endif; ?>
    <?php if($admin->canAdmin('payouts')): ?>
        <a href="<?php echo e(route('admin.payouts')); ?>" class="sd-tool">Escrow payouts<span>Release approved money</span></a>
    <?php endif; ?>
    <?php if($admin->canAdmin('payout-requests')): ?>
        <a href="<?php echo e(route('admin.payout-requests')); ?>" class="sd-tool">Payout requests<span>Approve, decline, mark paid</span></a>
    <?php endif; ?>
    <?php if($admin->canAdmin('categories')): ?>
        <a href="<?php echo e(route('admin.categories')); ?>" class="sd-tool">Categories<span>Crafts shown on the platform</span></a>
    <?php endif; ?>
    <?php if($admin->canAdmin('reports')): ?>
        <a href="<?php echo e(route('admin.reports')); ?>" class="sd-tool">Reports<span>Money, campaigns, individual reports</span></a>
    <?php endif; ?>
    <?php if($admin->canAdmin('settings')): ?>
        <a href="<?php echo e(route('admin.settings')); ?>" class="sd-tool">Settings<span>Platform fee visibility</span></a>
    <?php endif; ?>
</div>

<div class="sd-card">
    <div class="sd-card-head">
        <h3>Newest users</h3>
        <?php if($admin->canAdmin('users')): ?>
            <a href="<?php echo e(route('admin.users')); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">Manage users</a>
        <?php endif; ?>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Role</th><th>Craft</th><th>Status</th><th>Joined</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td>
                    <a href="<?php echo e(route('admin.users.show', $u)); ?>" style="font-weight:600;color:var(--violet);text-decoration:none"><?php echo e($u->name); ?></a>
                    <div style="font-size:0.72rem;color:var(--ink-soft)"><?php echo e($u->email); ?></div>
                </td>
                <td><span class="badge badge-<?php echo e($u->role === 'admin' ? 'danger' : ($u->role === 'brand' ? 'pink' : 'violet')); ?>"><?php echo e($u->role); ?></span></td>
                <td><?php echo e($u->craft ?? '—'); ?></td>
                <td><span class="badge badge-<?php echo e($u->is_active ? 'success' : 'danger'); ?>"><?php echo e($u->is_active ? 'Active' : 'Suspended'); ?></span></td>
                <td style="font-size:0.78rem;color:var(--ink-soft)"><?php echo e($u->created_at?->format('M d, Y')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\admin\dashboard.blade.php ENDPATH**/ ?>