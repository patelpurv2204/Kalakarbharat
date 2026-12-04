<?php $__env->startSection('title', 'Campaigns — KalakarBharat'); ?>
<?php $__env->startSection('page-title', $user->isBrand() ? 'My Campaigns' : ($user->isAdmin() ? 'All Campaigns' : 'Browse Kaam')); ?>
<?php $__env->startSection('content'); ?>
<div style="display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap">
    <div class="tabs">
        <a href="<?php echo e(url()->current()); ?>" class="tab <?php echo e(empty($craft) || $craft === 'all' ? 'active' : ''); ?>" style="text-decoration:none">All</a>
        <?php $__currentLoopData = $crafts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $craftSlug): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(url()->current()); ?>?craft=<?php echo e(urlencode($craftSlug)); ?>" class="tab <?php echo e($craft === $craftSlug ? 'active' : ''); ?>" style="text-decoration:none"><?php echo e(ucfirst($craftSlug)); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<div class="grid-2 stagger">
    <?php $__empty_1 = true; $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card" style="cursor:pointer" onclick="location.href='<?php echo e(route('campaigns.show', $c)); ?>'">
        <div class="card-header">
            <span class="badge badge-<?php echo e($c->craft === 'brand' ? 'violet' : ($c->craft === 'animation' ? 'pink' : 'lime')); ?>"><?php echo e(strtoupper($c->craft)); ?></span>
            <span class="badge badge-success"><?php echo e($c->status); ?></span>
            <?php if($c->isClaimed()): ?>
                <span class="badge badge-violet" title="First creator to apply holds this kaam">🔒 Claimed</span>
            <?php endif; ?>
            <?php if($user->isBrand() && ! $c->isFunded()): ?>
                <span class="badge badge-warning" title="Pay the full budget to publish this kaam">⚠ Unpaid — hidden from creators</span>
            <?php endif; ?>
            <?php if($user->isCreator() && $c->isFunded()): ?>
                <span class="badge badge-success" title="The brand has paid the platform; your money is safe">💰 Funds secured</span>
            <?php endif; ?>
            <?php if($user->isCreator() && $c->brand && $user->pincode && $c->brand->hasSamePincode($user->pincode)): ?>
                <span class="badge badge-success" title="Brand in your pincode">📍 Same pincode</span>
            <?php endif; ?>
        </div>
        <h3 style="font-family:var(--font-display);font-weight:700;font-size:1.05rem;margin-bottom:6px"><?php echo e($c->title); ?></h3>
        <p style="font-size:0.85rem;color:var(--ink-soft);margin-bottom:14px"><?php echo e(Str::limit($c->description, 100)); ?></p>
        <?php if($c->tags): ?>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">
            <?php $__currentLoopData = $c->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="tag"><?php echo e($tag); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid var(--line)">
            <div><p style="font-family:var(--font-display);font-weight:800;font-size:1.1rem;color:var(--violet)">₹<?php echo e(number_format($c->budget / 1000)); ?>k</p><p style="font-size:0.72rem;color:var(--ink-soft)">Budget</p></div>
            <div style="text-align:right"><p style="font-size:0.85rem;font-weight:600"><?php echo e($c->isClaimed() ? '1' : $c->applicants_count); ?> <?php echo e($c->isClaimed() ? 'creator' : 'applicants'); ?></p><p style="font-size:0.72rem;color:var(--ink-soft);margin-bottom:4px">Due <?php echo e($c->deadline->format('m/d')); ?></p><?php if (isset($component)) { $__componentOriginaleb96935c58f9057bbf57d0243e98abbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.deadline-badge','data' => ['campaign' => $c]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('deadline-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['campaign' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $attributes = $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $component = $__componentOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?></div>
            <?php if($user->isCreator() && $c->isClaimed()): ?>
                <?php if($c->claimed_by === $user->id): ?>
                    <span class="badge badge-success" style="justify-content:center">✓ Your kaam</span>
                <?php else: ?>
                    <button class="btn btn-ghost btn-sm" disabled style="opacity:0.5;cursor:not-allowed">🔒 Taken</button>
                <?php endif; ?>
            <?php elseif($user->isCreator()): ?>
                <div style="display:flex;gap:6px">
                    <a href="<?php echo e(route('campaigns.show', $c)); ?>" class="btn btn-primary btn-sm" onclick="event.stopPropagation()" style="text-decoration:none">Apply →</a>
                </div>
            <?php elseif($user->isBrand()): ?>
                <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end">
                    <a href="<?php echo e(route('brand.milestones', $c)); ?>" class="btn btn-ghost btn-sm" onclick="event.stopPropagation()" style="text-decoration:none">Milestones</a>
                    <?php if(! $c->isFunded()): ?>
                        <a href="<?php echo e(route('payments.order', $c)); ?>" class="btn btn-primary btn-sm" onclick="event.stopPropagation()" style="text-decoration:none">Pay ₹<?php echo e(number_format($c->budget)); ?></a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <a href="<?php echo e(route('campaigns.show', $c)); ?>" class="btn btn-ghost btn-sm" onclick="event.stopPropagation()" style="text-decoration:none">Review</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="empty-state" style="grid-column:1/-1">
        <h3>No campaigns found</h3>
        <p style="color:var(--ink-soft);margin-top:8px">Check back later or adjust your filters.</p>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\shared\campaigns.blade.php ENDPATH**/ ?>