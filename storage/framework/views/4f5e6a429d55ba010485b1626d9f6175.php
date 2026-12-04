<?php $__env->startSection('title', 'Received Work — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Received Work'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .rw-header { display: flex; align-items: center; gap: 14px; margin-bottom: 20px; flex-wrap: wrap; }
    .rw-header h2 { font-family: var(--font-display); font-weight: 700; font-size: 1.15rem; margin: 0 0 4px; }
    .rw-header p { font-size: 0.8rem; color: var(--ink-soft); margin: 0; }
    .rw-new { padding: 4px 10px; border-radius: 8px; font-size: 0.72rem; font-weight: 700; background: rgba(34,197,94,0.12); color: #16a34a; }

    .rw-list { display: flex; flex-direction: column; gap: 12px; }
    .rw-item { display: flex; gap: 16px; padding: 16px 18px; border: 1px solid var(--line); border-radius: 14px; background: var(--paper); align-items: flex-start; flex-wrap: wrap; }
    .rw-item:hover { border-color: var(--violet); }
    .rw-thumb { width: 84px; height: 84px; border-radius: 12px; overflow: hidden; flex-shrink: 0; background: var(--paper-2); display: grid; place-items: center; font-size: 1.8rem; border: 1px solid var(--line); }
    .rw-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .rw-body { flex: 1; min-width: 200px; }
    .rw-file { font-weight: 600; font-size: 0.92rem; color: var(--violet); text-decoration: none; word-break: break-all; }
    .rw-file:hover { text-decoration: underline; }
    .rw-meta { font-size: 0.75rem; color: var(--ink-soft); margin: 3px 0 0; }
    .rw-campaign { display: inline-flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 0.75rem; font-weight: 600; color: var(--ink); background: var(--paper-2); padding: 3px 10px; border-radius: 8px; text-decoration: none; }
    .rw-campaign:hover { color: var(--violet); }
    .rw-note { margin: 8px 0 0; font-size: 0.82rem; color: var(--ink-soft); line-height: 1.5; }
    .rw-actions { display: flex; gap: 8px; flex-wrap: wrap; align-self: center; }
    .rw-btn { padding: 8px 14px; border-radius: 8px; font-size: 0.78rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
    .rw-btn-open { background: var(--paper-2); color: var(--ink); border: 1px solid var(--line); }
    .rw-btn-open:hover { border-color: var(--violet); color: var(--violet); }
    .rw-btn-download { background: var(--violet); color: #fff; }
    .rw-btn-download:hover { opacity: 0.9; }

    .rw-empty { text-align: center; padding: 60px 24px; border: 2px dashed var(--line); border-radius: 16px; }
    .rw-empty-icon { font-size: 2.6rem; opacity: 0.35; margin-bottom: 10px; }
    .rw-empty p { margin: 0 0 6px; font-weight: 600; }
    .rw-empty span { font-size: 0.82rem; color: var(--ink-soft); }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="rw-header">
    <div style="flex:1">
        <h2>Files from your creators</h2>
        <p><?php echo e($deliveries->count()); ?> <?php echo e(Str::plural('file', $deliveries->count())); ?> delivered across all your campaigns.</p>
    </div>
    <?php if($newCount > 0): ?>
        <span class="rw-new"><?php echo e($newCount); ?> new</span>
    <?php endif; ?>
</div>

<?php if($deliveries->count()): ?>
    <div class="rw-list">
        <?php $__currentLoopData = $deliveries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $isImage = str_starts_with((string) $dl->mime_type, 'image/');
                $url = asset('storage/' . $dl->file_path);
            ?>
            <div class="rw-item">
                <div class="rw-thumb">
                    <?php if($isImage): ?>
                        <img src="<?php echo e($url); ?>" alt="<?php echo e($dl->file_name); ?>">
                    <?php else: ?>
                        📎
                    <?php endif; ?>
                </div>
                <div class="rw-body">
                    <a href="<?php echo e($url); ?>" target="_blank" class="rw-file"><?php echo e($dl->file_name); ?></a>
                    <p class="rw-meta">
                        by
                        <?php if($dl->creator): ?>
                            <a href="<?php echo e(route('creators.show', $dl->creator)); ?>" style="color:var(--ink-soft);font-weight:600;text-decoration:none"><?php echo e($dl->creator->name); ?></a>
                        <?php else: ?>
                            Creator
                        <?php endif; ?> · <?php echo e($dl->sizeHuman()); ?> · <?php echo e($dl->created_at->format('M d, Y h:i A')); ?>

                        <?php if($dl->milestone_id && $dl->milestone): ?> · milestone: <?php echo e($dl->milestone->title); ?> <?php endif; ?>
                    </p>
                    <a href="<?php echo e(route('brand.milestones', $dl->campaign_id)); ?>" class="rw-campaign">
                        💼 <?php echo e($dl->campaign->title ?? 'Campaign'); ?> — open milestones →
                    </a>
                    <?php if($dl->note): ?>
                        <p class="rw-note">💬 <?php echo e($dl->note); ?></p>
                    <?php endif; ?>
                </div>
                <div class="rw-actions">
                    <a href="<?php echo e($url); ?>" target="_blank" class="rw-btn rw-btn-open">👁 Preview</a>
                    <a href="<?php echo e($url); ?>" download="<?php echo e($dl->file_name); ?>" class="rw-btn rw-btn-download">⬇ Download</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <div class="rw-empty">
        <div class="rw-empty-icon">📥</div>
        <p>No work delivered yet</p>
        <span>When a creator uploads a file for one of your campaigns, it will appear here and you'll get a 🔔 notification.</span>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\startup\work.blade.php ENDPATH**/ ?>