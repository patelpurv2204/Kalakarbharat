<?php $__env->startSection('title', 'Individual Reports — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Individual Reports'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .ir-hero { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 20px 22px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .ir-hi { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; margin: 0 0 3px; }
    .ir-sub { font-size: 0.83rem; color: var(--ink-soft); margin: 0; max-width: 620px; }

    .ir-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 18px; }
    .ir-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 15px; }
    .ir-value { font-family: var(--font-display); font-size: 1.12rem; font-weight: 700; line-height: 1.1; }
    .ir-label { font-size: 0.7rem; color: var(--ink-soft); margin-top: 2px; }

    .ir-caption { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--ink-soft); margin: 0 0 8px; }
    .ir-row { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 16px; margin-bottom: 8px; }
    .ir-main { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .ir-who { display: flex; align-items: center; gap: 10px; min-width: 220px; }
    .ir-avatar { width: 34px; height: 34px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .ir-initial { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; color: #fff; font-weight: 700; font-size: 0.8rem; flex-shrink: 0; }
    .ir-name { font-weight: 600; color: var(--violet); text-decoration: none; font-size: 0.9rem; }
    .ir-email { font-size: 0.72rem; color: var(--ink-soft); }
    .ir-tags { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; font-size: 0.75rem; color: var(--ink-soft); }
    .ir-nums { display: flex; flex-wrap: wrap; gap: 4px 16px; font-size: 0.76rem; color: var(--ink-soft); margin-top: 9px; }
    .ir-nums strong { color: var(--ink); font-weight: 600; }

    @media (max-width: 900px) {
        .ir-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:16px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="ir-hero">
    <div>
        <h2 class="ir-hi">One report per person</h2>
        <p class="ir-sub">Open anyone to see their money moved, kaam posted or secured, applications, milestones, deliveries, reviews and payout requests.</p>
    </div>
    <a href="<?php echo e(route('admin.reports')); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">← Back to Reports</a>
</div>

<div class="ir-tiles">
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--violet)"><?php echo e($totals['users']); ?></div>
        <div class="ir-label">Users</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--violet)"><?php echo e($totals['creators']); ?></div>
        <div class="ir-label">Creators</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--pink)"><?php echo e($totals['brands']); ?></div>
        <div class="ir-label">Brands</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--success)">₹<?php echo e(inr_short($totals['earningsReleased'])); ?></div>
        <div class="ir-label">Earnings released (all users)</div>
    </div>
</div>

<div class="ir-tiles">
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--violet)">₹<?php echo e(inr_short($totals['escrow'])); ?></div>
        <div class="ir-label">In escrow (all users)</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--danger)">₹<?php echo e(inr_short($totals['refunded'])); ?></div>
        <div class="ir-label">Refunded (all users)</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--warning)">₹<?php echo e(inr_short($totals['payoutPending'])); ?></div>
        <div class="ir-label">Payouts pending (all users)</div>
    </div>
    <div class="ir-tile">
        <div class="ir-value" style="color:var(--ink-soft)"><?php echo e($users->count()); ?></div>
        <div class="ir-label">Reports</div>
    </div>
</div>

<p class="ir-caption">All users</p>
<?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="ir-row">
    <div class="ir-main">
        <div class="ir-who">
            <?php if($u['avatar']): ?>
                <img src="<?php echo e(asset('storage/' . $u['avatar'])); ?>" alt="" class="ir-avatar">
            <?php else: ?>
                <div class="ir-initial" style="background:linear-gradient(135deg,<?php echo e($u['avatarColor1']); ?>,<?php echo e($u['avatarColor2']); ?>)"><?php echo e(mb_substr($u['name'], 0, 1)); ?></div>
            <?php endif; ?>
            <div>
                <a href="<?php echo e(route('admin.reports.user', $u['id'])); ?>" class="ir-name"><?php echo e($u['name']); ?></a>
                <div class="ir-email"><?php echo e($u['email']); ?></div>
            </div>
        </div>
        <div class="ir-tags">
            <span class="badge badge-<?php echo e($u['role'] === 'admin' ? 'danger' : ($u['role'] === 'brand' ? 'pink' : 'violet')); ?>"><?php echo e(ucfirst($u['role'])); ?></span>
            <?php if($u['adminRole']): ?>
                <span class="badge badge-violet"><?php echo e($u['adminRole']); ?></span>
            <?php endif; ?>
            <span><?php echo e($u['role'] === 'brand' ? ($u['company'] ?? '—') : ucfirst($u['craft'] ?? '—')); ?></span>
            <span>Joined <?php echo e($u['joined']); ?></span>
        </div>
        <a href="<?php echo e(route('admin.reports.user', $u['id'])); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">View report</a>
    </div>
    <div class="ir-nums">
        <span>Campaigns <strong><?php echo e($u['campaignsPosted']); ?></strong> (<?php echo e($u['campaignsFunded']); ?> funded)</span>
        <span>Secured <strong><?php echo e($u['secured']); ?></strong></span>
        <span>Released <strong style="color:var(--success)">₹<?php echo e(number_format($u['earnedReleased'])); ?></strong></span>
        <span>Escrow <strong style="color:var(--violet)">₹<?php echo e(number_format($u['earnedEscrow'])); ?></strong></span>
        <span>Refunded <strong style="color:var(--danger)">₹<?php echo e(number_format($u['refunded'])); ?></strong></span>
        <span>Payout pending <strong style="color:var(--warning)">₹<?php echo e(number_format($u['payoutPending'])); ?></strong></span>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views/pages/admin/individual-reports.blade.php ENDPATH**/ ?>