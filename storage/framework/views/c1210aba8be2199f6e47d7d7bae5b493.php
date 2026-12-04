<?php $__env->startSection('title', 'Startup Dashboard — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'My Dashboard'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .sd-hero { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 22px 24px; margin-bottom: 16px; }
    .sd-hero-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .sd-hi { font-family: var(--font-display); font-size: 1.35rem; font-weight: 700; margin: 0 0 4px; }
    .sd-sub { font-size: 0.85rem; color: var(--ink-soft); margin: 0; }
    .sd-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .sd-next { margin-top: 16px; padding: 14px 16px; border-radius: 12px; background: rgba(255,77,148,0.08); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .sd-next-label { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--pink); margin: 0 0 2px; }
    .sd-next-text { font-size: 0.92rem; font-weight: 600; margin: 0; }
    .sd-next-meta { font-size: 0.76rem; color: var(--ink-soft); margin: 2px 0 0; }

    .sd-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 16px; }
    .sd-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 14px 16px; }
    .sd-tile-value { font-family: var(--font-display); font-size: 1.25rem; font-weight: 700; line-height: 1.1; }
    .sd-tile-label { font-size: 0.72rem; color: var(--ink-soft); margin-top: 2px; }

    .sd-card { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 18px 20px; }
    .sd-card-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 6px; }
    .sd-card-head h3 { font-family: var(--font-display); font-size: 0.95rem; font-weight: 700; margin: 0; }

    .sd-campaign { padding: 16px 0; border-top: 1px solid var(--line); }
    .sd-campaign:first-of-type { border-top: none; padding-top: 4px; }
    .sd-campaign-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
    .sd-campaign-title { font-size: 0.98rem; font-weight: 600; margin: 0 0 3px; }
    .sd-campaign-meta { font-size: 0.78rem; color: var(--ink-soft); margin: 0; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .sd-btns { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .sd-btns .btn { text-decoration: none; }

    .sd-apps { margin-top: 12px; border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
    .sd-apps-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 8px 12px; background: var(--paper-2); }
    .sd-apps-head p { margin: 0; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: var(--ink-soft); }
    .sd-app { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-top: 1px solid var(--line); }
    .sd-app-av { width: 30px; height: 30px; border-radius: 9px; display: grid; place-items: center; color: #fff; font-weight: 700; font-size: 0.75rem; flex-shrink: 0; }
    .sd-app-body { flex: 1; min-width: 0; }
    .sd-app-name { font-size: 0.85rem; font-weight: 600; margin: 0; }
    .sd-app-meta { font-size: 0.72rem; color: var(--ink-soft); margin: 0; }
    .sd-empty { font-size: 0.83rem; color: var(--ink-soft); margin: 10px 0 0; }

    @media (max-width: 900px) { .sd-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $unpaid = $campaigns->filter(fn ($c) => ! $c->isFunded());
    $toReview = $campaigns->filter(fn ($c) => $c->applications->where('status', 'pending')->count() > 0);
    $waiting = $campaigns->sum(fn ($c) => $c->applications->where('status', 'pending')->count());
?>

<div class="sd-hero">
    <div class="sd-hero-top">
        <div>
            <h2 class="sd-hi">Welcome back, <?php echo e(explode(' ', $user->name)[0]); ?> 👋</h2>
            <p class="sd-sub"><?php echo e($campaigns->count()); ?> kaam posted · <?php echo e($waiting); ?> proposal<?php echo e($waiting === 1 ? '' : 's'); ?> waiting for you</p>
        </div>
        <div class="sd-actions">
            <a href="<?php echo e(route('brand.post')); ?>" class="btn btn-primary btn-sm">+ Post Kaam</a>
            <a href="<?php echo e(route('brand.discover')); ?>" class="btn btn-ghost btn-sm">Find creators</a>
        </div>
    </div>

    <?php if($unpaid->count()): ?>
        <div class="sd-next">
            <div>
                <p class="sd-next-label">Do this next</p>
                <p class="sd-next-text"><?php echo e($unpaid->count()); ?> kaam <?php echo e($unpaid->count() === 1 ? 'is' : 'are'); ?> still unpaid</p>
                <p class="sd-next-meta">Creators can't see an unpaid kaam. Pay to publish it.</p>
            </div>
            <a href="<?php echo e(route('payments.order', $unpaid->first()->id)); ?>" class="btn btn-primary btn-sm">Pay ₹<?php echo e(number_format($unpaid->first()->budget)); ?></a>
        </div>
    <?php elseif($waiting > 0): ?>
        <div class="sd-next">
            <div>
                <p class="sd-next-label">Do this next</p>
                <p class="sd-next-text"><?php echo e($waiting); ?> proposal<?php echo e($waiting === 1 ? '' : 's'); ?> to review</p>
                <p class="sd-next-meta">Accept one and the creator starts on the milestones.</p>
            </div>
            <a href="<?php echo e(route('brand.applicants')); ?>" class="btn btn-primary btn-sm">Review applicants</a>
        </div>
    <?php endif; ?>
</div>

<div class="sd-tiles">
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--violet)"><?php echo e($stats['active_campaigns']); ?></div>
        <div class="sd-tile-label">Live kaam</div>
    </div>
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--pink)"><?php echo e($stats['total_applicants']); ?></div>
        <div class="sd-tile-label">Proposals</div>
    </div>
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--lime)"><?php echo e($stats['in_progress']); ?></div>
        <div class="sd-tile-label">In progress</div>
    </div>
    <div class="sd-tile">
        <div class="sd-tile-value" style="color:var(--success)"><?php echo e($stats['awaiting_funding']); ?></div>
        <div class="sd-tile-label">Awaiting payment</div>
    </div>
</div>

<div class="sd-card">
    <div class="sd-card-head">
        <h3>Your kaam</h3>
        <a href="<?php echo e(route('brand.campaigns')); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">Manage all</a>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $pendingApps = $c->applications->where('status', 'pending'); ?>
        <div class="sd-campaign">
            <div class="sd-campaign-top">
                <div>
                    <p class="sd-campaign-title"><?php echo e($c->title); ?></p>
                    <p class="sd-campaign-meta">
                        <span>₹<?php echo e(number_format($c->budget)); ?></span>
                        <span>· Due <?php echo e($c->deadline ? $c->deadline->format('M d, Y') : 'TBD'); ?></span>
                        <?php if (isset($component)) { $__componentOriginaleb96935c58f9057bbf57d0243e98abbd = $component; } ?>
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
<?php endif; ?>
                    </p>
                </div>
                <div class="sd-btns">
                    <?php if(! $c->isFunded()): ?>
                        <span class="badge badge-warning">Unpaid — hidden</span>
                        <a href="<?php echo e(route('payments.order', $c->id)); ?>" class="btn btn-primary btn-sm">Pay ₹<?php echo e(number_format($c->budget)); ?></a>
                    <?php else: ?>
                        <span class="badge badge-<?php echo e($c->status === 'open' ? 'success' : ($c->status === 'in-progress' ? 'violet' : 'danger')); ?>"><?php echo e($c->status); ?></span>
                        <?php $topUpDue = $c->topUpDue(); ?>
                        <?php if($topUpDue > 0): ?>
                            <a href="<?php echo e(route('payments.topup', $c->id)); ?>" class="btn btn-primary btn-sm">Pay ₹<?php echo e(number_format($topUpDue)); ?></a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <a href="<?php echo e(route('brand.milestones', $c->id)); ?>" class="btn btn-ghost btn-sm">Milestones</a>
                </div>
            </div>

            <?php if($c->applications->count()): ?>
                <div class="sd-apps">
                    <div class="sd-apps-head">
                        <p><?php echo e($c->applications->count()); ?> applicant<?php echo e($c->applications->count() === 1 ? '' : 's'); ?><?php echo e($pendingApps->count() ? ' · ' . $pendingApps->count() . ' new' : ''); ?></p>
                        <a href="<?php echo e(route('brand.applicants')); ?>" style="font-size:0.75rem;font-weight:600;color:var(--violet);text-decoration:none">Review all →</a>
                    </div>
                    <?php $__currentLoopData = $c->applications->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="sd-app">
                            <?php if($app->creator && $app->creator->avatar): ?>
                                <img src="<?php echo e(asset('storage/' . $app->creator->avatar)); ?>" alt="" class="sd-app-av" style="object-fit:cover">
                            <?php else: ?>
                                <div class="sd-app-av" style="background:linear-gradient(135deg,<?php echo e($app->creator->avatar_color_1 ?? '#6c3ce9'); ?>,<?php echo e($app->creator->avatar_color_2 ?? '#ff4d94'); ?>)"><?php echo e(strtoupper(substr($app->creator->name ?? 'U', 0, 1))); ?></div>
                            <?php endif; ?>
                            <div class="sd-app-body">
                                <p class="sd-app-name">
                                    <?php if($app->creator): ?>
                                        <a href="<?php echo e(route('creators.show', $app->creator)); ?>" style="color:inherit;text-decoration:none"><?php echo e($app->creator->name); ?></a>
                                    <?php else: ?>
                                        Unknown
                                    <?php endif; ?>
                                </p>
                                <p class="sd-app-meta"><?php echo e($app->creator->craft ?? 'Creator'); ?><?php if($app->creator && $app->creator->rating): ?> · <?php echo e($app->creator->rating); ?>★ <?php endif; ?></p>
                            </div>
                            <?php if($app->proposed_budget): ?>
                                <span style="font-weight:700;font-size:0.82rem;color:var(--violet)">₹<?php echo e(number_format($app->proposed_budget)); ?></span>
                            <?php endif; ?>
                            <span class="badge badge-<?php echo e(match($app->statusLabel()) { 'accepted' => 'success', 'pending' => 'warning', 'rejected' => 'danger', default => 'violet' }); ?>"><?php echo e($app->statusLabel()); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($c->applications->count() > 3): ?>
                        <div class="sd-app" style="justify-content:center">
                            <a href="<?php echo e(route('brand.applicants')); ?>" style="font-size:0.78rem;font-weight:600;color:var(--violet);text-decoration:none">+<?php echo e($c->applications->count() - 3); ?> more applicant<?php echo e($c->applications->count() - 3 === 1 ? '' : 's'); ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="sd-empty">No kaam posted yet. <a href="<?php echo e(route('brand.post')); ?>" style="color:var(--violet);font-weight:600">Post your first kaam →</a></p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\startup\dashboard.blade.php ENDPATH**/ ?>