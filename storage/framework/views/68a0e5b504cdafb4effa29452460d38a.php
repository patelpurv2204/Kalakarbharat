<?php $__env->startSection('title', 'Payout Requests — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Payout Requests'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px"><?php echo e($errors->first()); ?></div>
<?php endif; ?>

<p style="color:var(--ink-soft);font-size:0.85rem;margin:0 0 20px">
    Creators can withdraw released earnings once their wallet reaches ₹1,000. Approve the request, transfer the money, then mark it paid.
</p>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Waiting for Review (<?php echo e($pending->count()); ?>)</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Creator</th><th>Amount</th><th>Payment Details</th><th>Requested</th><th>Action</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payout): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <a href="<?php echo e(route('admin.users.show', $payout->user_id)); ?>" style="font-weight:600;color:var(--violet);text-decoration:none"><?php echo e($payout->user->name ?? 'Creator'); ?></a>
                        <p style="margin:2px 0 0;font-size:0.72rem;color:var(--ink-soft)"><?php echo e($payout->user->email ?? ''); ?></p>
                    </td>
                    <td style="font-weight:700">₹<?php echo e(number_format((float) $payout->amount)); ?></td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)"><?php echo e($payout->note ?: '—'); ?></td>
                    <td style="font-size:0.8rem"><?php echo e($payout->created_at->format('M d, Y')); ?></td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <form method="POST" action="<?php echo e(route('admin.payout-requests.approve', $payout)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-primary btn-sm" style="background:var(--success);border:none">Approve</button>
                            </form>
                            <form method="POST" action="<?php echo e(route('admin.payout-requests.reject', $payout)); ?>" onsubmit="return confirm('Decline this payout request?')">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="admin_note" value="Declined by the platform.">
                                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Decline</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:32px">No payout requests waiting.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Approved — Ready to Transfer (<?php echo e($approved->count()); ?>)</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Creator</th><th>Amount</th><th>Approved</th><th>Action</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $approved; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payout): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <a href="<?php echo e(route('admin.users.show', $payout->user_id)); ?>" style="font-weight:600;color:var(--violet);text-decoration:none"><?php echo e($payout->user->name ?? 'Creator'); ?></a>
                    </td>
                    <td style="font-weight:700">₹<?php echo e(number_format((float) $payout->amount)); ?></td>
                    <td style="font-size:0.8rem"><?php echo e($payout->processed_at?->format('M d, Y') ?? '—'); ?></td>
                    <td>
                        <form method="POST" action="<?php echo e(route('admin.payout-requests.paid', $payout)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-primary btn-sm" style="background:var(--violet);border:none">Mark Paid</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:32px">Nothing approved yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">History</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Creator</th><th>Amount</th><th>Status</th><th>Note</th><th>Processed By</th><th>Date</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payout): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><a href="<?php echo e(route('admin.users.show', $payout->user_id)); ?>" style="color:var(--violet);text-decoration:none"><?php echo e($payout->user->name ?? 'Creator'); ?></a></td>
                    <td>₹<?php echo e(number_format((float) $payout->amount)); ?></td>
                    <td><span class="badge badge-<?php echo e($payout->status === 'paid' ? 'success' : 'danger'); ?>"><?php echo e($payout->statusLabel()); ?></span></td>
                    <td style="font-size:0.78rem;color:var(--ink-soft)"><?php echo e($payout->admin_note ?: '—'); ?></td>
                    <td style="font-size:0.78rem;color:var(--ink-soft)"><?php echo e($payout->processedBy->name ?? '—'); ?></td>
                    <td style="font-size:0.78rem"><?php echo e($payout->processed_at?->format('M d, Y') ?? $payout->updated_at->format('M d, Y')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:32px">No settled payouts yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\admin\payout-requests.blade.php ENDPATH**/ ?>