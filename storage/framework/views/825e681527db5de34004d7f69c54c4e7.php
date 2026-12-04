<?php $__env->startSection('title', 'Applications — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'My Applications'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $accepted = $applications->where('status', 'accepted')->count();
    $pending = $applications->filter(fn ($app) => $app->status === 'pending' && ! $app->isExpired())->count();
    $rejected = $applications->filter(fn ($app) => $app->status === 'rejected' || $app->isExpired())->count();
?>
<div class="grid-3 stagger" style="margin-bottom:24px">
    <div class="card stat-card"><div class="stat-value" style="color:var(--success)"><?php echo e($accepted); ?></div><div class="stat-label">Hired</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--amber)"><?php echo e($pending); ?></div><div class="stat-label">Pending Review</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--danger)"><?php echo e($rejected); ?></div><div class="stat-label">Not Selected</div></div>
</div>

<?php if($applications->count()): ?>
    <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card" style="margin-bottom:16px">
        <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
            <div style="width:46px;height:46px;border-radius:14px;overflow:hidden;flex-shrink:0;display:grid;place-items:center;font-weight:700;color:#fff;background:linear-gradient(135deg,<?php echo e($app->campaign->brand->avatar_color_1 ?? '#6C3CE9'); ?>,<?php echo e($app->campaign->brand->avatar_color_2 ?? '#FF6B9D'); ?>)">
                <?php if($app->campaign->brand->avatar ?? null): ?>
                    <img src="<?php echo e(asset('storage/' . $app->campaign->brand->avatar)); ?>" alt="" style="width:100%;height:100%;object-fit:cover">
                <?php else: ?>
                    <?php echo e(strtoupper(substr($app->campaign->brand->name ?? 'S', 0, 1))); ?>

                <?php endif; ?>
            </div>
            <div style="flex:1;min-width:200px">
                <p style="font-weight:700;font-size:0.98rem;margin:0 0 2px"><?php echo e($app->campaign->title); ?></p>
                <p style="font-size:0.8rem;color:var(--ink-soft);margin:0">
                    <?php echo e($app->campaign->brand->name ?? 'Startup'); ?>

                    <?php if($app->campaign->brand?->location): ?> · <?php echo e($app->campaign->brand->location); ?> <?php endif; ?>
                    · ₹<?php echo e(number_format($app->campaign->budget)); ?>

                </p>
            </div>
            <div style="text-align:right">
                <span class="badge badge-<?php echo e(match($app->statusLabel()) { 'accepted' => 'success', 'pending' => 'warning', 'rejected' => 'danger', 'expired' => 'violet', default => 'violet' }); ?>"><?php echo e(ucfirst($app->statusLabel())); ?></span>
                <p style="font-size:0.74rem;color:var(--ink-soft);margin:6px 0 0">Applied <?php echo e($app->created_at->diffForHumans()); ?></p>
            </div>
        </div>
        <?php if($app->status === 'accepted'): ?>
        <div style="margin-top:14px;padding:10px 14px;border-radius:10px;background:rgba(34,197,94,0.08);font-size:0.82rem;color:var(--success)">
            🎉 Congrats! <?php echo e($app->campaign->brand->name ?? 'The startup'); ?> hired you. Head to <a href="<?php echo e(route('creator.projects')); ?>" style="color:var(--success);font-weight:600">Projects</a> to start working on milestones.
        </div>
        <?php elseif($app->status === 'pending' && ! $app->isExpired()): ?>
        <div style="margin-top:14px;padding:10px 14px;border-radius:10px;background:rgba(245,158,11,0.08);font-size:0.82rem;color:var(--amber)">
            ⏳ Your application is under review. You'll get a notification when <?php echo e($app->campaign->brand->name ?? 'the startup'); ?> responds.
        </div>
        <?php elseif($app->isExpired()): ?>
        <div style="margin-top:14px;padding:10px 14px;border-radius:10px;background:rgba(108,60,233,0.08);font-size:0.82rem;color:var(--violet)">
            ⌛ The startup didn't respond within an hour, so this kaam reopened. You can <a href="<?php echo e(route('campaigns.show', $app->campaign)); ?>" style="color:var(--violet);font-weight:600">apply again</a>.
        </div>
        <?php else: ?>
        <div style="margin-top:14px;padding:10px 14px;border-radius:10px;background:rgba(239,68,68,0.08);font-size:0.82rem;color:var(--danger)">
            💪 Don't give up! Try applying to more kaam — <a href="<?php echo e(route('campaigns.index')); ?>" style="color:var(--danger);font-weight:600">browse open campaigns</a>.
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <div class="empty-state">
        <h3>No applications yet</h3>
        <p style="color:var(--ink-soft);margin-top:8px">Browse campaigns and apply to get started.</p>
        <a href="<?php echo e(route('campaigns.index')); ?>" class="btn btn-primary" style="margin-top:16px">Browse Kaam</a>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\creator\applications.blade.php ENDPATH**/ ?>