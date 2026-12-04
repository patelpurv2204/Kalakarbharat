<?php $__env->startSection('title', 'Notifications — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">All notifications</h3>
        <?php if($unreadCount > 0): ?>
            <form method="POST" action="<?php echo e(route('notifications.readAll')); ?>" style="margin:0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-ghost btn-sm">Mark all read (<?php echo e($unreadCount); ?>)</button>
            </form>
        <?php endif; ?>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="display:flex;gap:12px;align-items:flex-start;padding:16px 0;border-bottom:1px solid var(--line);<?php echo e($n->is_read ? 'opacity:0.7' : ''); ?>">
            <div style="width:38px;height:38px;border-radius:10px;overflow:hidden;flex-shrink:0;display:grid;place-items:center;font-size:0.8rem;font-weight:700;color:#fff;background:linear-gradient(135deg,<?php echo e($n->fromUser->avatar_color_1 ?? '#6C3CE9'); ?>,<?php echo e($n->fromUser->avatar_color_2 ?? '#FF4D94'); ?>)">
                <?php if($n->fromUser && $n->fromUser->avatar): ?>
                    <img src="<?php echo e(asset('storage/' . $n->fromUser->avatar)); ?>" alt="" style="width:100%;height:100%;object-fit:cover">
                <?php else: ?>
                    <?php echo e($n->icon ?: ($n->fromUser?->getAvatarInitial() ?? '🔔')); ?>

                <?php endif; ?>
            </div>

            <div style="flex:1;min-width:0">
                <p style="margin:0 0 2px;font-size:0.9rem">
                    <strong><?php echo e($n->fromUser->name ?? 'KalakarBharat'); ?></strong> <?php echo e($n->title); ?>

                </p>
                <?php if($n->body): ?>
                    <p style="margin:0 0 4px;font-size:0.82rem;color:var(--ink-soft)"><?php echo e($n->body); ?></p>
                <?php endif; ?>
                <p style="margin:0;font-size:0.72rem;color:var(--ink-soft)">
                    <?php echo e($n->created_at->format('M d, Y h:i A')); ?> · <?php echo e($n->created_at->diffForHumans()); ?>

                </p>

                <div style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap">
                    <?php if($n->link): ?>
                        <form method="POST" action="<?php echo e(route('notifications.open', $n)); ?>" style="margin:0">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-primary btn-sm">Open</button>
                        </form>
                    <?php endif; ?>
                    <?php if (! ($n->is_read)): ?>
                        <form method="POST" action="<?php echo e(route('notifications.read', $n)); ?>" style="margin:0">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-ghost btn-sm">Mark read</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (! ($n->is_read)): ?>
                <span title="Unread" style="width:9px;height:9px;border-radius:50%;background:var(--violet);flex-shrink:0;margin-top:6px"></span>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty-state" style="text-align:center;padding:50px 20px">
            <div style="font-size:2.4rem;opacity:0.35;margin-bottom:8px">📭</div>
            <h3>No notifications yet</h3>
            <p style="color:var(--ink-soft);margin-top:6px">Applications, milestones, deliveries and reviews will show up here.</p>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\shared\notifications.blade.php ENDPATH**/ ?>