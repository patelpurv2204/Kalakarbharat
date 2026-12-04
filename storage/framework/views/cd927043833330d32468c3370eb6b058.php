<?php $__env->startSection('title', 'Creator Dashboard — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'My Dashboard'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .sd-hero { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 22px 24px; margin-bottom: 16px; }
    .sd-hero-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .sd-hi { font-family: var(--font-display); font-size: 1.35rem; font-weight: 700; margin: 0 0 4px; }
    .sd-sub { font-size: 0.85rem; color: var(--ink-soft); margin: 0; }
    .sd-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .sd-next { margin-top: 16px; padding: 14px 16px; border-radius: 12px; background: rgba(108,60,233,0.07); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .sd-next-label { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--violet); margin: 0 0 2px; }
    .sd-next-text { font-size: 0.92rem; font-weight: 600; margin: 0; }
    .sd-next-meta { font-size: 0.76rem; color: var(--ink-soft); margin: 2px 0 0; }

    .sd-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 16px; }
    .sd-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 14px 16px; }
    .sd-tile-value { font-family: var(--font-display); font-size: 1.25rem; font-weight: 700; line-height: 1.1; }
    .sd-tile-label { font-size: 0.72rem; color: var(--ink-soft); margin-top: 2px; }
    .sd-mini-bar { height: 4px; border-radius: 2px; background: var(--line); margin-top: 8px; overflow: hidden; }
    .sd-mini-bar span { display: block; height: 100%; background: var(--violet); border-radius: 2px; }

    .sd-cols { display: grid; grid-template-columns: 1.4fr 1fr; gap: 16px; align-items: start; }
    .sd-card { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 18px 20px; }
    .sd-card-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
    .sd-card-head h3 { font-family: var(--font-display); font-size: 0.95rem; font-weight: 700; margin: 0; }

    .sd-item { padding: 12px 0; border-top: 1px solid var(--line); }
    .sd-item:first-of-type { border-top: none; padding-top: 0; }
    .sd-item-title { font-size: 0.9rem; font-weight: 600; margin: 0 0 2px; }
    .sd-item-meta { font-size: 0.75rem; color: var(--ink-soft); margin: 0; }
    .sd-item-row { display: flex; align-items: center; gap: 12px; }
    .sd-item-row .sd-item-body { flex: 1; min-width: 0; }
    .sd-progress { height: 6px; border-radius: 3px; background: var(--line); margin-top: 8px; overflow: hidden; }
    .sd-progress span { display: block; height: 100%; border-radius: 3px; background: var(--violet); }
    .sd-empty { font-size: 0.83rem; color: var(--ink-soft); margin: 4px 0 0; }

    @media (max-width: 900px) {
        .sd-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .sd-cols { grid-template-columns: 1fr; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
    // The single most useful thing to do next, straight from the data.
    $nextTask = null;
    $nextCampaign = null;
    foreach ($activeCampaigns as $ac) {
        $ms = $ac->campaign->milestones->firstWhere('status', 'revision')
            ?? $ac->campaign->milestones->firstWhere('status', 'in-progress')
            ?? $ac->campaign->milestones->firstWhere('status', 'pending');
        if ($ms) {
            $nextTask = $ms;
            $nextCampaign = $ac->campaign;
            break;
        }
    }
    $levelProgress = $user->kaam_count % 50;
?>

<div class="sd-hero">
    <div class="sd-hero-top">
        <div>
            <h2 class="sd-hi">Hi <?php echo e(explode(' ', $user->name)[0]); ?> 👋</h2>
            <p class="sd-sub">Level <?php echo e($user->level); ?> · <?php echo e($levelProgress); ?>/50 kaam to Level <?php echo e($user->level + 1); ?></p>
        </div>
        <div class="sd-actions">
            <a href="<?php echo e(route('campaigns.index')); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Browse Kaam</a>
            <a href="<?php echo e(route('creator.profile')); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">Edit My Card</a>
            <a href="<?php echo e(route('creators.show', $user)); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">Public Card</a>
        </div>
    </div>

    <div class="sd-next">
        <div>
            <?php if($nextTask): ?>
                <p class="sd-next-label">Do this next</p>
                <p class="sd-next-text"><?php echo e($nextTask->title); ?></p>
                <p class="sd-next-meta"><?php echo e($nextCampaign->title); ?> · status: <?php echo e(str_replace('-', ' ', $nextTask->status)); ?></p>
            <?php elseif($activeCampaigns->count()): ?>
                <p class="sd-next-label">Do this next</p>
                <p class="sd-next-text">Everything is delivered</p>
                <p class="sd-next-meta">Waiting on the startup to review and release payment.</p>
            <?php else: ?>
                <p class="sd-next-label">Do this next</p>
                <p class="sd-next-text">Find your first kaam</p>
                <p class="sd-next-meta">Apply to a kaam and it'll show up here with its milestones.</p>
            <?php endif; ?>
        </div>
        <?php if($nextTask): ?>
            <a href="<?php echo e(route('creator.projects')); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Open project</a>
        <?php else: ?>
            <a href="<?php echo e(route('campaigns.index')); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Browse Kaam</a>
        <?php endif; ?>
    </div>
</div>

<div class="sd-tiles">
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--violet)"><?php echo e($stats['total_kaam']); ?></div>
        <div class="sd-tile-label">Kaam done</div>
    </div>
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--pink)">₹<?php echo e(inr_short($stats['total_earnings'])); ?></div>
        <div class="sd-tile-label">Earned</div>
    </div>
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--warning)"><?php echo e($stats['rating'] ? $stats['rating'] . '★' : '—'); ?></div>
        <div class="sd-tile-label">Rating</div>
    </div>
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--pink)">LV <?php echo e($stats['level']); ?></div>
        <div class="sd-tile-label"><?php echo e($levelProgress); ?>/50 to next level</div>
        <div class="sd-mini-bar"><span style="width:<?php echo e($levelProgress / 50 * 100); ?>%"></span></div>
    </div>
</div>

<div class="sd-cols">
    
    <div class="sd-card">
        <div class="sd-card-head">
            <h3>Your kaam</h3>
            <?php if($activeCampaigns->count()): ?>
                <a href="<?php echo e(route('creator.projects')); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">All projects</a>
            <?php endif; ?>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $activeCampaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $done = $msCountByCampaign[$ac->id] ?? 0;
                $total = $totalByCampaign[$ac->id] ?? 1;
                $pct = $total > 0 ? min(100, round($done / $total * 100)) : 0;
            ?>
            <div class="sd-item">
                <div class="sd-item-row">
                    <div class="sd-item-body">
                        <p class="sd-item-title"><?php echo e($ac->title); ?></p>
                        <p class="sd-item-meta"><?php echo e($ac->brand->name ?? 'Startup'); ?> · <?php echo e($done); ?> of <?php echo e($total); ?> milestones delivered</p>
                        <div class="sd-progress"><span style="width:<?php echo e($pct); ?>%"></span></div>
                    </div>
                    <a href="<?php echo e(route('creator.projects')); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Milestones</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="sd-empty">No active kaam yet. <a href="<?php echo e(route('campaigns.index')); ?>" style="color:var(--violet);font-weight:600">Browse kaam →</a></p>
        <?php endif; ?>
    </div>

    
    <div class="sd-card">
        <div class="sd-card-head">
            <h3>Your proposals</h3>
            <a href="<?php echo e(route('creator.applications')); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">View all</a>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $recentApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="sd-item">
                <div class="sd-item-row">
                    <div class="sd-item-body">
                        <p class="sd-item-title"><?php echo e($app->campaign->title); ?></p>
                        <p class="sd-item-meta"><?php echo e($app->campaign->brand->name ?? 'Startup'); ?> · <?php echo e($app->created_at->diffForHumans()); ?></p>
                    </div>
                    <span class="badge badge-<?php echo e(match($app->status) { 'accepted' => 'success', 'pending' => 'warning', 'rejected' => 'danger', default => 'violet' }); ?>"><?php echo e($app->status); ?></span>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="sd-empty">No proposals yet. <a href="<?php echo e(route('campaigns.index')); ?>" style="color:var(--violet);font-weight:600">Apply to a kaam →</a></p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\creator\dashboard.blade.php ENDPATH**/ ?>