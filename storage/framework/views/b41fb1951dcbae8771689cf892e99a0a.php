<?php $__env->startSection('title', $user->name . ' — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Creator Profile'); ?>

<?php $__env->startSection('content'); ?>
<a href="<?php echo e(url()->previous()); ?>" style="font-size:0.82rem;color:var(--violet);font-weight:600;text-decoration:none">← Back</a>

<div class="card" style="margin-top:14px;margin-bottom:20px">
    <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start">
        <div style="width:92px;height:92px;border-radius:22px;overflow:hidden;flex-shrink:0;display:grid;place-items:center;color:#fff;font-family:var(--font-display);font-weight:800;font-size:1.8rem;background:linear-gradient(135deg,<?php echo e($user->avatar_color_1); ?>,<?php echo e($user->avatar_color_2); ?>)">
            <?php if($user->avatar): ?>
                <img src="<?php echo e(asset('storage/' . $user->avatar)); ?>" alt="<?php echo e($user->name); ?>" style="width:100%;height:100%;object-fit:cover">
            <?php else: ?>
                <?php echo e($user->getAvatarInitial()); ?>

            <?php endif; ?>
        </div>

        <div style="flex:1;min-width:220px">
            <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.35rem;margin:0 0 4px"><?php echo e($user->name); ?></h2>
            <p style="font-size:0.82rem;color:var(--ink-soft);margin:0 0 10px">
                <?php echo e(ucfirst($user->craft ?? 'Multi-craft')); ?>

                <?php if($user->location): ?> · <?php echo e($user->location); ?> <?php endif; ?>
                <?php if($user->isOnline()): ?> · 🟢 Online <?php endif; ?>
            </p>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <span class="badge badge-violet">LV <?php echo e($user->level); ?></span>
                <span class="badge badge-warning"><?php echo e(number_format($averageRating ?: ($user->rating ?? 0), 1)); ?>★ rating</span>
                <span class="badge badge-success"><?php echo e($user->kaam_count); ?> kaam done</span>
                <?php if($viewer && $viewer->pincode && $user->pincode && $viewer->pincode === $user->pincode): ?>
                    <span class="badge badge-success">📍 Same pincode</span>
                <?php endif; ?>
            </div>
        </div>

        <?php if($viewer && $viewer->isBrand()): ?>
            <div style="display:flex;flex-direction:column;gap:8px">
                <a href="<?php echo e(route('brand.post')); ?>" class="btn btn-primary" style="text-decoration:none;justify-content:center">+ Post a kaam</a>
                <a href="<?php echo e(route('brand.applicants')); ?>" class="btn btn-ghost" style="text-decoration:none;justify-content:center">View applicants</a>
            </div>
        <?php elseif($viewer && $viewer->id === $user->id): ?>
            <a href="<?php echo e(route('creator.profile')); ?>" class="btn btn-ghost" style="text-decoration:none">Edit my card</a>
        <?php endif; ?>
    </div>

    <?php if($user->bio): ?>
        <p style="margin:18px 0 0;font-size:0.88rem;color:var(--ink-soft);line-height:1.7"><?php echo e($user->bio); ?></p>
    <?php endif; ?>

    <?php if($user->socialAccounts()): ?>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px">
            <?php $__currentLoopData = $user->socialAccounts(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platform => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($url); ?>" target="_blank" rel="noopener" class="tag tag-active" style="text-decoration:none"><?php echo e(ucfirst($platform)); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>

<div class="grid-3 stagger" style="margin-bottom:24px">
    <div class="card stat-card"><div class="stat-value" style="color:var(--violet)"><?php echo e($hired->count()); ?></div><div class="stat-label">Kaam hired for</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--pink)"><?php echo e($deliveryCount); ?></div><div class="stat-label">Files delivered</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--lime)"><?php echo e($reviews->count()); ?></div><div class="stat-label">Reviews</div></div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">⭐ Reviews from brands</h3></div>
    <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="padding:14px 0;border-bottom:1px solid var(--line)">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <span style="color:#f59e0b;letter-spacing:2px"><?php echo e(str_repeat('★', (int) $r->rating)); ?><span style="color:var(--line)"><?php echo e(str_repeat('★', 5 - (int) $r->rating)); ?></span></span>
                <strong style="font-size:0.88rem"><?php echo e($r->brand->name ?? 'Brand'); ?></strong>
                <?php if($r->campaign): ?>
                    <span style="font-size:0.75rem;color:var(--ink-soft)">· <?php echo e($r->campaign->title); ?></span>
                <?php endif; ?>
                <span style="font-size:0.72rem;color:var(--ink-soft);margin-left:auto"><?php echo e($r->created_at->diffForHumans()); ?></span>
            </div>
            <?php if($r->comment): ?>
                <p style="margin:6px 0 0;font-size:0.85rem;color:var(--ink-soft);line-height:1.6"><?php echo e($r->comment); ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:0">No reviews yet — reviews appear after a brand approves delivered work.</p>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">💼 Work history</h3></div>
    <?php $__empty_1 = true; $__currentLoopData = $hired; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--line);flex-wrap:wrap">
            <div style="flex:1;min-width:180px">
                <p style="margin:0;font-weight:600;font-size:0.9rem"><?php echo e($app->campaign->title ?? 'Campaign'); ?></p>
                <p style="margin:2px 0 0;font-size:0.75rem;color:var(--ink-soft)">
                    <?php echo e($app->campaign->brand->name ?? 'Brand'); ?> · ₹<?php echo e(number_format($app->campaign->budget ?? 0)); ?>

                    <?php if($app->campaign->deadline): ?> · Due <?php echo e($app->campaign->deadline->format('M d, Y')); ?> <?php endif; ?>
                </p>
            </div>
            <span class="badge badge-<?php echo e(($app->campaign->status ?? '') === 'completed' ? 'success' : 'violet'); ?>"><?php echo e($app->campaign->status ?? 'hired'); ?></span>
            <?php if($app->campaign): ?>
                <a href="<?php echo e(route('campaigns.show', $app->campaign)); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">View</a>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:0">No completed kaam yet.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\shared\creator-card.blade.php ENDPATH**/ ?>