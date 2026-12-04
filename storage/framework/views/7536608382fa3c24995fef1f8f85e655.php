<?php $__env->startSection('title', 'Applicants — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Applicants'); ?>

<?php $__env->startSection('content'); ?>
<p style="color:var(--ink-soft);margin-bottom:24px">Creators who applied to your campaigns.</p>

<?php if($applications->count()): ?>
<div class="grid-2 stagger">
    <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card" style="padding:24px">
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px">
            <div style="width:48px;height:48px;border-radius:14px;display:grid;place-items:center;font-weight:700;font-size:1rem;color:#fff;flex-shrink:0;background:linear-gradient(135deg, <?php echo e($app->creator->avatar_color_1 ?? '#6c3ce9'); ?>, <?php echo e($app->creator->avatar_color_2 ?? '#ff4d94'); ?>)">
                <?php if($app->creator && $app->creator->avatar): ?>
                    <img src="<?php echo e(asset('storage/' . $app->creator->avatar)); ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:14px">
                <?php else: ?>
                    <?php echo e(strtoupper(substr($app->creator->name ?? 'U', 0, 1))); ?>

                <?php endif; ?>
            </div>
            <div style="flex:1">
                <p style="font-weight:700;font-size:1rem;margin:0">
                    <?php if($app->creator): ?>
                        <a href="<?php echo e(route('creators.show', $app->creator)); ?>" style="color:var(--ink);text-decoration:none"><?php echo e($app->creator->name); ?></a>
                    <?php else: ?>
                        Unknown
                    <?php endif; ?>
                </p>
                <p style="font-size:0.78rem;color:var(--ink-soft);margin:0">
                    <?php echo e($app->creator->craft ?? ''); ?>

                    <?php echo e($app->creator->location ? '· ' . $app->creator->location : ''); ?>

                    <?php if($app->creator->level): ?> · LV <?php echo e($app->creator->level); ?> <?php endif; ?>
                    <?php if($app->creator->rating): ?> · <?php echo e($app->creator->rating); ?>★ <?php endif; ?>
                </p>
            </div>
            <span class="badge badge-<?php echo e(match($app->statusLabel()) { 'accepted' => 'success', 'pending' => 'warning', 'rejected' => 'danger', 'expired' => 'violet', default => 'violet' }); ?>"><?php echo e(ucfirst($app->statusLabel())); ?></span>
        </div>

        <div style="padding:12px 16px;background:var(--paper-2);border-radius:10px;margin-bottom:14px">
            <p style="font-size:0.75rem;color:var(--ink-soft);margin:0 0 4px">Applied to</p>
            <p style="font-weight:600;font-size:0.92rem;margin:0"><?php echo e($app->campaign->title ?? 'Campaign'); ?></p>
            <p style="font-size:0.78rem;color:var(--ink-soft);margin:4px 0 0">₹<?php echo e(number_format($app->campaign->budget ?? 0)); ?> · Due <?php echo e($app->campaign->deadline ? $app->campaign->deadline->format('M d') : 'TBD'); ?></p>
        </div>

        <?php if($app->cover_letter): ?>
        <div style="margin-bottom:14px">
            <p style="font-size:0.75rem;font-weight:600;color:var(--violet);margin:0 0 6px">Cover Letter</p>
            <p style="font-size:0.88rem;color:var(--ink-soft);line-height:1.6;margin:0"><?php echo e($app->cover_letter); ?></p>
        </div>
        <?php endif; ?>

        <div style="display:flex;align-items:center;justify-content:space-between;padding-top:14px;border-top:1px solid var(--line)">
            <div>
                <?php if($app->proposed_budget): ?>
                <p style="font-size:0.72rem;color:var(--ink-soft);margin:0">Proposed Rate</p>
                <p style="font-family:var(--font-display);font-weight:700;font-size:1rem;color:var(--violet);margin:0">₹<?php echo e(number_format($app->proposed_budget)); ?></p>
                <?php if($app->campaign && $app->proposed_budget > $app->campaign->budget): ?>
                    <p style="font-size:0.7rem;color:var(--warning);margin:2px 0 0">₹<?php echo e(number_format($app->proposed_budget - $app->campaign->budget)); ?> above the funded budget</p>
                <?php endif; ?>
                <?php endif; ?>
                <p style="font-size:0.72rem;color:var(--ink-soft);margin:4px 0 0">Applied <?php echo e($app->created_at->diffForHumans()); ?></p>
            </div>
            <div style="display:flex;gap:8px">
                <?php if($app->status === 'pending' && ! $app->isExpired()): ?>
                    <?php if($app->campaign && $app->campaign->claimExpiresAt()): ?>
                        <span style="font-size:0.72rem;color:var(--warning);align-self:center;margin-right:4px">⏳ Window closes <?php echo e($app->campaign->claimExpiresAt()->diffForHumans()); ?></span>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('brand.applications.update', $app->id)); ?>" onsubmit="return confirm('Accept <?php echo e($app->creator->name); ?> for <?php echo e($app->campaign->title); ?>?')">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="status" value="accepted">
                        <button type="submit" class="btn btn-sm" style="background:#22c55e;color:#fff;border:none;padding:8px 16px;border-radius:10px;font-weight:600;font-size:0.82rem;cursor:pointer;display:flex;align-items:center;gap:5px">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            Hire
                        </button>
                    </form>
                    <form method="POST" action="<?php echo e(route('brand.applications.update', $app->id)); ?>" onsubmit="return confirm('Reject <?php echo e($app->creator->name); ?> for <?php echo e($app->campaign->title); ?>?')">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="btn btn-sm" style="background:#ef4444;color:#fff;border:none;padding:8px 16px;border-radius:10px;font-weight:600;font-size:0.82rem;cursor:pointer;display:flex;align-items:center;gap:5px">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            Pass
                        </button>
                    </form>
                <?php elseif($app->status === 'accepted'): ?>
                    <span style="display:flex;align-items:center;gap:5px;padding:8px 16px;border-radius:10px;font-weight:600;font-size:0.82rem;background:rgba(34,197,94,0.1);color:#22c55e">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Hired
                    </span>
                <?php elseif($app->status === 'rejected'): ?>
                    <span style="display:flex;align-items:center;gap:5px;padding:8px 16px;border-radius:10px;font-weight:600;font-size:0.82rem;background:rgba(239,68,68,0.1);color:#ef4444">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Passed
                    </span>
                <?php elseif($app->isExpired()): ?>
                    <span style="display:flex;align-items:center;gap:5px;padding:8px 16px;border-radius:10px;font-weight:600;font-size:0.82rem;background:rgba(108,60,233,0.1);color:var(--violet)">
                        ⌛ Expired — kaam reopened
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <?php
            $topUpDue = $app->status === 'accepted' && $app->campaign ? $app->campaign->topUpDue() : 0;
        ?>
        <?php if($topUpDue > 0): ?>
        <div style="margin-top:14px;padding:12px 16px;border-radius:12px;background:rgba(245,158,11,0.08);border:1.5px solid rgba(245,158,11,0.3);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <p style="font-weight:700;font-size:0.85rem;margin:0 0 2px">₹<?php echo e(number_format($topUpDue)); ?> agreed balance unpaid</p>
                <p style="font-size:0.75rem;color:var(--ink-soft);margin:0">The accepted rate is above the funded budget. Pay the difference to fund the full agreed amount.</p>
            </div>
            <a href="<?php echo e(route('payments.topup', $app->campaign)); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Pay remaining</a>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php else: ?>
<div class="empty-state" style="text-align:center;padding:60px 24px">
    <div style="font-size:3rem;margin-bottom:16px">📭</div>
    <h3 style="font-family:var(--font-display);font-weight:700;margin:0 0 8px">No applicants yet</h3>
    <p style="color:var(--ink-soft);margin:0 0 20px">When creators apply to your campaigns, they'll show up here.</p>
    <a href="<?php echo e(route('brand.post')); ?>" class="btn btn-primary">Post your first kaam</a>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\startup\applicants.blade.php ENDPATH**/ ?>