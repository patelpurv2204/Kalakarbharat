<?php $__env->startSection('title', 'Payouts — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Escrow Payouts'); ?>
<?php $__env->startSection('content'); ?>
<p style="color:var(--ink-soft);margin-bottom:20px">The platform holds every brand's payment until the work is approved, then releases it to the creator.</p>

<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(255,77,148,0.08);color:var(--pink);font-size:0.85rem;margin-bottom:20px"><?php echo e($errors->first()); ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Ready to Release (<?php echo e($queued->count()); ?>)</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kaam</th><th>Brand</th><th>Creator</th><th>Held</th><th>Creator Gets</th><th>Approved</th><th>Action</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $queued; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><strong><?php echo e($p->campaign->title ?? 'N/A'); ?></strong></td>
                <td><?php echo e($p->brand->name ?? '—'); ?></td>
                <td><?php echo e($p->creator->name ?? '—'); ?></td>
                <td>₹<?php echo e(number_format($p->amount)); ?></td>
                <td style="font-weight:700;color:var(--success)">₹<?php echo e(number_format($p->net)); ?></td>
                <td style="font-size:0.82rem"><?php echo e($p->release_requested_at?->format('M d, Y')); ?></td>
                <td>
                    <form method="POST" action="<?php echo e(route('admin.payments.release', $p)); ?>" onsubmit="return confirm('Release ₹<?php echo e(number_format($p->net)); ?> to <?php echo e($p->creator->name ?? 'the creator'); ?>?')">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-sm" style="background:#22c55e;color:#fff;border:none;padding:6px 14px;border-radius:8px;font-weight:600;font-size:0.78rem;cursor:pointer">Release ₹<?php echo e(number_format($p->net)); ?></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:28px">Nothing waiting for release.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Held in Escrow (<?php echo e($held->count()); ?>)</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kaam</th><th>Brand</th><th>Creator</th><th>Amount</th><th>Funded</th><th>Status</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $held; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><strong><?php echo e($p->campaign->title ?? 'N/A'); ?></strong></td>
                <td><?php echo e($p->brand->name ?? '—'); ?></td>
                <td><?php echo e($p->creator->name ?? 'Not assigned'); ?></td>
                <td>₹<?php echo e(number_format($p->amount)); ?></td>
                <td style="font-size:0.82rem"><?php echo e($p->paid_at?->format('M d, Y') ?? 'Unpaid order'); ?></td>
                <td><span class="badge badge-warning">Awaiting brand approval</span></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:28px">No money held right now.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Recently Released</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kaam</th><th>Creator</th><th>Net Paid</th><th>Fee</th><th>Released</th><th>By</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $released; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><strong><?php echo e($p->campaign->title ?? 'N/A'); ?></strong></td>
                <td><?php echo e($p->creator->name ?? '—'); ?></td>
                <td style="font-weight:700;color:var(--success)">₹<?php echo e(number_format($p->net)); ?></td>
                <td style="color:var(--ink-soft)">₹<?php echo e(number_format($p->fee)); ?></td>
                <td style="font-size:0.82rem"><?php echo e($p->released_at?->format('M d, Y') ?? '—'); ?></td>
                <td style="font-size:0.82rem"><?php echo e($p->releasedBy->name ?? 'Platform'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:28px">No payouts yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\admin\payouts.blade.php ENDPATH**/ ?>