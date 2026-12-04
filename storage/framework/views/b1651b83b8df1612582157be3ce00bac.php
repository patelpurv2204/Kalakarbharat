<?php $__env->startSection('title', $campaign->title . ' — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Campaign Details'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom:24px"><a href="<?php echo e(route('campaigns.index')); ?>" style="font-size:0.82rem;color:var(--violet);font-weight:600;text-decoration:none">← Back to Campaigns</a></div>

<?php if($campaign->brand_id === $user->id && ! $campaign->isFunded()): ?>
    <div class="card" style="margin-bottom:20px;border:1.5px solid rgba(255,77,148,0.35);display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div>
            <p style="font-weight:700;margin:0 0 4px">⚠ This kaam is not published yet</p>
            <p style="font-size:0.82rem;color:var(--ink-soft);margin:0">Pay the full budget ₹<?php echo e(number_format($campaign->budget)); ?> to the platform. Creators can only see and apply once it is funded.</p>
        </div>
        <a href="<?php echo e(route('payments.order', $campaign)); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Pay &amp; publish</a>
    </div>
<?php endif; ?>

<?php $topUpDue = $campaign->brand_id === $user->id ? $campaign->topUpDue() : 0; ?>
<?php if($topUpDue > 0): ?>
    <div class="card" style="margin-bottom:20px;border:1.5px solid rgba(245,158,11,0.35);display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div>
            <p style="font-weight:700;margin:0 0 4px">🤝 ₹<?php echo e(number_format($topUpDue)); ?> agreed balance unpaid</p>
            <p style="font-size:0.82rem;color:var(--ink-soft);margin:0">You accepted a creator rate of ₹<?php echo e(number_format($campaign->agreedAmount())); ?>. Pay the difference so the full amount is in escrow.</p>
        </div>
        <a href="<?php echo e(route('payments.topup', $campaign)); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Pay remaining</a>
    </div>
<?php endif; ?>

<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="grid-2" style="grid-template-columns:2fr 1fr;gap:24px">
    <div>
        <div class="card" style="margin-bottom:20px">
            <div style="display:flex;gap:10px;margin-bottom:16px">
                <span class="badge badge-<?php echo e($campaign->craft === 'brand' ? 'violet' : ($campaign->craft === 'animation' ? 'pink' : 'lime')); ?>"><?php echo e(strtoupper($campaign->craft)); ?></span>
                <span class="badge badge-<?php echo e($campaign->status === 'open' ? 'success' : 'violet'); ?>"><?php echo e($campaign->status); ?></span>
                <?php if($campaign->isClaimed()): ?>
                    <span class="badge badge-violet" title="This proposal holds the kaam for one hour until the brand responds">🔒 Proposal in review</span>
                <?php endif; ?>
            </div>
            <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.5rem;margin-bottom:12px"><?php echo e($campaign->title); ?></h2>
            <p style="color:var(--ink-soft);margin-bottom:20px;line-height:1.7"><?php echo e($campaign->description); ?></p>
            <?php if($campaign->deliverables): ?>
            <h4 style="font-family:var(--font-display);font-weight:700;margin-bottom:12px">Deliverables</h4>
            <ul style="list-style:none;margin-bottom:20px">
                <?php $__currentLoopData = $campaign->deliverables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li style="padding:8px 0;border-bottom:1px solid var(--line);font-size:0.9rem">✅ <?php echo e($d); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <?php endif; ?>
            <?php if($campaign->tags): ?>
            <h4 style="font-family:var(--font-display);font-weight:700;margin-bottom:12px">Skills Required</h4>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <?php $__currentLoopData = $campaign->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="tag tag-active"><?php echo e($t); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div>
        <div class="card" style="margin-bottom:20px">
            <div style="text-align:center;margin-bottom:20px">
                <p style="font-family:var(--font-display);font-weight:800;font-size:2rem;color:var(--violet)">₹<?php echo e(number_format($campaign->budget)); ?></p>
                <p style="font-size:0.82rem;color:var(--ink-soft)">Project Budget</p>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
                <div><p style="font-size:0.72rem;color:var(--ink-soft)">Deadline</p><p style="font-weight:600;font-size:0.9rem;margin-bottom:4px"><?php echo e($campaign->deadline->format('M d, Y')); ?></p><?php if (isset($component)) { $__componentOriginaleb96935c58f9057bbf57d0243e98abbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.deadline-badge','data' => ['campaign' => $campaign]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('deadline-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['campaign' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($campaign)]); ?>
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
                <div><p style="font-size:0.72rem;color:var(--ink-soft)">Applicants</p><p style="font-weight:600;font-size:0.9rem"><?php echo e($campaign->isClaimed() ? '1' : $campaign->applicants_count); ?></p></div>
                <div><p style="font-size:0.72rem;color:var(--ink-soft)">Status</p><p style="font-weight:600;font-size:0.9rem;color:var(--success)"><?php echo e($campaign->status); ?></p></div>
                <div><p style="font-size:0.72rem;color:var(--ink-soft)">Escrow</p><p style="font-weight:600;font-size:0.9rem;color:<?php echo e($campaign->isFunded() ? 'var(--success)' : 'var(--pink)'); ?>"><?php echo e($campaign->isFunded() ? 'Funds secured' : 'Not funded'); ?></p></div>
            </div>
            <?php if($campaign->brand_id === $user->id): ?>
                <div style="display:flex;flex-direction:column;gap:8px">
                    <a href="<?php echo e(route('brand.milestones', $campaign)); ?>" class="btn btn-primary" style="justify-content:center;text-decoration:none">Milestones &amp; delivered work</a>
                    <a href="<?php echo e(route('brand.work')); ?>" class="btn btn-ghost" style="justify-content:center;text-decoration:none">📥 All received work</a>
                </div>
            <?php elseif($user->isCreator() && $hasApplied): ?>
                <div class="badge badge-success" style="width:100%;justify-content:center;padding:12px">✓ You hold this kaam</div>
            <?php elseif($user->isCreator() && $isClaimedByOther): ?>
                <div style="padding:14px;border-radius:12px;background:rgba(255,77,148,0.08);border:1.5px solid rgba(255,77,148,0.25);text-align:center">
                    <p style="font-weight:700;font-size:0.9rem;color:var(--pink);margin-bottom:4px">🔒 Proposal in review</p>
                    <p style="font-size:0.78rem;color:var(--ink-soft)">
                        Another creator's proposal is with the brand. If the brand does not respond,
                        this kaam opens to everyone again
                        <?php if($campaign->claimExpiresAt()): ?> <?php echo e($campaign->claimExpiresAt()->diffForHumans()); ?>. <?php else: ?> in an hour. <?php endif; ?>
                    </p>
                </div>
            <?php elseif($user->isCreator()): ?>
                <div style="padding:10px 14px;border-radius:12px;background:rgba(108,60,233,0.06);border:1.5px dashed rgba(108,60,233,0.3);font-size:0.78rem;color:var(--ink-soft);text-align:center;margin-bottom:10px">
                    ⚡ Your proposal holds this kaam for <strong>1 hour</strong> while the brand reviews it
                </div>
                <form method="POST" action="<?php echo e(route('campaigns.apply', $campaign)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php $__errorArgs = ['apply'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div style="padding:12px 16px;border-radius:12px;background:rgba(255,77,148,0.08);color:var(--pink);font-size:0.85rem;margin-bottom:10px"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <input type="number" name="proposed_budget" placeholder="Proposed budget (₹)" style="width:100%;padding:10px 14px;border-radius:12px;border:1.5px solid var(--line);margin-bottom:10px;background:var(--paper-2)">
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Apply for this Kaam</button>
                </form>
            <?php endif; ?>
        </div>
        <div class="card">
            <h4 style="font-family:var(--font-display);font-weight:700;margin-bottom:12px">About the Startup</h4>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
                <div style="width:44px;height:44px;border-radius:12px;display:grid;place-items:center;font-weight:700;font-size:0.9rem;color:#fff;flex-shrink:0;background:linear-gradient(135deg, <?php echo e($campaign->brand->avatar_color_1 ?? '#6c3ce9'); ?>, <?php echo e($campaign->brand->avatar_color_2 ?? '#ff4d94'); ?>)">
                    <?php if($campaign->brand && $campaign->brand->avatar): ?>
                        <img src="<?php echo e(asset('storage/' . $campaign->brand->avatar)); ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:12px">
                    <?php else: ?>
                        <?php echo e(strtoupper(substr($campaign->brand->name ?? 'S', 0, 1))); ?>

                    <?php endif; ?>
                </div>
                <div><p style="font-weight:600;font-size:0.95rem"><?php echo e($campaign->brand->name ?? 'Startup'); ?></p><p style="font-size:0.72rem;color:var(--ink-soft)"><?php echo e($campaign->brand->location ?? 'India'); ?> <?php if($campaign->brand->company_stage): ?> · <?php echo e(ucfirst(str_replace('-', ' ', $campaign->brand->company_stage))); ?> <?php endif; ?></p></div>
            </div>
            <?php if($campaign->brand && $campaign->brand->socialAccounts()): ?>
                <div style="display:flex;gap:6px;flex-wrap:wrap">
                    <?php $__currentLoopData = $campaign->brand->socialAccounts(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platform => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($url); ?>" target="_blank" rel="noopener" class="tag tag-active" style="text-decoration:none"><?php echo e(ucfirst($platform)); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\shared\campaign-detail.blade.php ENDPATH**/ ?>