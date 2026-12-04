<?php $__env->startSection('title', 'Payouts — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Payouts'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px"><?php echo e($errors->first()); ?></div>
<?php endif; ?>

<div class="grid-3 stagger" style="margin-bottom:24px">
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--success)">₹<?php echo e(inr_short($released)); ?></div>
        <div class="stat-label">Total Released</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--violet)">₹<?php echo e(inr_short($balance)); ?></div>
        <div class="stat-label">Available to Withdraw</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--pink)">₹<?php echo e(inr_short($reserved)); ?></div>
        <div class="stat-label">Requested / Paid Out</div>
    </div>
</div>

<div class="card" style="max-width:640px;margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Request a Payout</h3></div>

    <p style="font-size:0.85rem;color:var(--ink-soft);margin:0 0 16px;line-height:1.6">
        Only money the platform has <strong>released</strong> to you can be withdrawn. The minimum withdrawal is
        <strong>₹<?php echo e(number_format($minimum)); ?></strong> — smaller balances stay in your wallet until you earn more.
    </p>

    <?php if($balance >= $minimum): ?>
        <form method="POST" action="<?php echo e(route('creator.payouts.store')); ?>">
            <?php echo csrf_field(); ?>
            <div style="margin-bottom:14px">
                <label for="amount" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Amount (₹)</label>
                <input type="number" id="amount" name="amount" min="<?php echo e($minimum); ?>" max="<?php echo e($balance); ?>" step="1"
                    value="<?php echo e(old('amount', floor($balance))); ?>" required
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
                <p style="font-size:0.72rem;color:var(--ink-soft);margin-top:4px">Available: ₹<?php echo e(number_format($balance)); ?></p>
            </div>

            <div style="margin-bottom:18px">
                <label for="note" style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Payment details (optional)</label>
                <input type="text" id="note" name="note" value="<?php echo e(old('note')); ?>" maxlength="255"
                    placeholder="UPI ID or bank account note for the platform"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">Request Payout →</button>
        </form>
    <?php else: ?>
        <div style="padding:16px;border-radius:12px;background:rgba(245,158,11,0.08);color:#b45309;font-size:0.85rem">
            You currently have ₹<?php echo e(number_format($balance)); ?> available. Finish a kaam and get paid to reach the
            ₹<?php echo e(number_format($minimum)); ?> withdrawal minimum.
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Your Payout Requests</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Requested</th><th>Amount</th><th>Status</th><th>Platform Note</th><th>Processed</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payout): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="font-size:0.82rem"><?php echo e($payout->created_at->format('M d, Y')); ?></td>
                    <td style="font-weight:600">₹<?php echo e(number_format((float) $payout->amount)); ?></td>
                    <td>
                        <span class="badge badge-<?php echo e($payout->status === 'paid' ? 'success' : ($payout->status === 'rejected' ? 'danger' : ($payout->status === 'approved' ? 'violet' : 'warning'))); ?>">
                            <?php echo e($payout->statusLabel()); ?>

                        </span>
                    </td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)"><?php echo e($payout->admin_note ?: '—'); ?></td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)"><?php echo e($payout->processed_at?->format('M d, Y') ?? '—'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:32px">No payout requests yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\creator\payouts.blade.php ENDPATH**/ ?>