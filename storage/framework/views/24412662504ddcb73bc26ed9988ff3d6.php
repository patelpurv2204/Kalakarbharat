<?php $__env->startSection('title', 'Payments — KalakarBharat'); ?>
<?php $__env->startSection('page-title', $user->isBrand() ? 'Spendings' : ($user->isAdmin() ? 'Platform Payments' : 'Payments')); ?>
<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('info')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(108,60,233,0.08);color:var(--violet);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('info')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(255,77,148,0.08);color:var(--pink);font-size:0.85rem;margin-bottom:20px"><?php echo e($errors->first()); ?></div>
<?php endif; ?>

<div class="grid-3 stagger" style="margin-bottom:24px">
    <div class="card stat-card"><div class="stat-value" style="color:var(--success)">₹<?php echo e(inr_short($total)); ?></div><div class="stat-label"><?php echo e($user->isBrand() ? 'Total Spent' : 'Total Earned'); ?></div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--violet)">₹<?php echo e(inr_short($escrow)); ?></div><div class="stat-label">In Escrow</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--pink)">₹<?php echo e(inr_short($pending)); ?></div>        <div class="stat-label">Awaiting Payment</div></div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">How Escrow Works</h3></div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;text-align:center">
        <div style="padding:16px"><div style="font-size:1.5rem;margin-bottom:8px">1️⃣</div><p style="font-weight:600;font-size:0.85rem;margin-bottom:4px">Brand Pays Platform</p><p style="font-size:0.72rem;color:var(--ink-soft)">Full budget held by the platform</p></div>
        <div style="padding:16px"><div style="font-size:1.5rem;margin-bottom:8px">2️⃣</div><p style="font-weight:600;font-size:0.85rem;margin-bottom:4px">Kaam Goes Live</p><p style="font-size:0.72rem;color:var(--ink-soft)">Creators can see it only after payment</p></div>
        <div style="padding:16px"><div style="font-size:1.5rem;margin-bottom:8px">3️⃣</div><p style="font-weight:600;font-size:0.85rem;margin-bottom:4px">Work & Approval</p><p style="font-size:0.72rem;color:var(--ink-soft)">Creator delivers, brand approves</p></div>
        <div style="padding:16px;background:rgba(34,197,94,0.06);border-radius:12px"><div style="font-size:1.5rem;margin-bottom:8px">4️⃣</div><p style="font-weight:600;font-size:0.85rem;margin-bottom:4px;color:var(--success)">Platform Pays Out</p><p style="font-size:0.72rem;color:var(--ink-soft)">Admin releases to the creator</p></div>
    </div>
</div>

<?php if(isset($topUpCampaigns) && $topUpCampaigns->count()): ?>
<div class="card" style="margin-bottom:24px;border:1.5px solid rgba(245,158,11,0.35)">
    <div class="card-header"><h3 class="card-title">Agreed Balance to Pay</h3></div>
    <p style="font-size:0.82rem;color:var(--ink-soft);margin:0 0 14px">
        You accepted a creator's proposed rate above the funded budget. Pay the difference to complete the escrow.
    </p>
    <?php $__currentLoopData = $topUpCampaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid var(--line)">
            <div>
                <p style="font-weight:600;font-size:0.92rem;margin:0 0 2px"><?php echo e($c->title); ?></p>
                <p style="font-size:0.78rem;color:var(--ink-soft);margin:0">
                    Agreed ₹<?php echo e(number_format($c->agreedAmount())); ?> · in escrow ₹<?php echo e(number_format($c->escrowedAmount())); ?> · remaining ₹<?php echo e(number_format($c->topUpDue())); ?>

                </p>
            </div>
            <a href="<?php echo e(route('payments.topup', $c)); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Pay ₹<?php echo e(number_format($c->topUpDue())); ?></a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><h3 class="card-title">Transaction History</h3></div>
    <div class="table-wrap">
        <table>
            <?php $showFee = platform_fee_visible() || $user->isAdmin(); ?>
            <thead><tr><th>Campaign</th><th>Amount</th><?php if($showFee): ?><th>Fee</th><?php endif; ?><th><?php if($user->isCreator()): ?> Net <?php else: ?> Status <?php endif; ?></th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><strong><?php echo e($p->campaign->title ?? 'N/A'); ?></strong></td>
                <td style="font-weight:600">₹<?php echo e(number_format($p->amount)); ?></td>
                <?php if($showFee): ?>
                <td style="color:var(--ink-soft)">₹<?php echo e(number_format($p->fee)); ?> <span style="font-size:0.7rem">(<?php echo e((int) config('razorpay.fee_percent', 20)); ?>%)</span></td>
                <?php endif; ?>
                <?php if($user->isCreator()): ?>
                    <td style="font-weight:700;color:var(--success)">₹<?php echo e(number_format($p->net)); ?></td>
                <?php endif; ?>
                <td><span class="badge badge-<?php echo e($p->status === 'released' ? 'success' : ($p->status === 'escrow' ? 'violet' : 'warning')); ?>"><?php echo e($p->status); ?></span></td>
                <td style="font-size:0.82rem"><?php echo e($p->paid_at?->format('M d, Y') ?? 'Pending'); ?></td>
                <td>
                    <?php if($user->isBrand() && $p->status === 'pending'): ?>
                        <a href="<?php echo e(route('payments.order', $p->campaign_id)); ?>" class="btn btn-primary btn-sm" style="text-decoration:none"><?php echo e($p->razorpay_order_id ? 'Pay Now' : 'Pay to publish'); ?></a>
                    <?php elseif($user->isBrand() && $p->status === 'escrow' && ! $p->release_requested_at && $p->creator_id): ?>
                        <form method="POST" action="<?php echo e(route('brand.campaigns.approve-work', $p->campaign_id)); ?>" onsubmit="return confirm('Approve the finished work? The platform will then release ₹<?php echo e(number_format($p->net)); ?> to the creator.')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-sm" style="background:#22c55e;color:#fff;border:none;padding:6px 14px;border-radius:8px;font-weight:600;font-size:0.78rem;cursor:pointer">Approve Work</button>
                        </form>
                    <?php elseif($user->isBrand() && $p->status === 'escrow' && $p->release_requested_at): ?>
                        <span style="font-size:0.75rem;color:var(--warning)">Awaiting platform release</span>
                    <?php elseif($user->isAdmin() && $p->status === 'escrow' && $p->release_requested_at): ?>
                        <form method="POST" action="<?php echo e(route('admin.payments.release', $p)); ?>" onsubmit="return confirm('Release ₹<?php echo e(number_format($p->net)); ?> to the creator? This cannot be undone.')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-sm" style="background:#22c55e;color:#fff;border:none;padding:6px 14px;border-radius:8px;font-weight:600;font-size:0.78rem;cursor:pointer">Release Funds</button>
                        </form>
                    <?php elseif($user->isAdmin() && $p->status === 'escrow'): ?>
                        <span style="font-size:0.75rem;color:var(--ink-soft)">Awaiting brand approval</span>
                    <?php elseif($p->status === 'released'): ?>
                        <span style="font-size:0.75rem;color:var(--success)">✓ Paid out</span>
                    <?php else: ?>
                        <span style="font-size:0.75rem;color:var(--ink-soft)">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:32px">No transactions yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\shared\payments.blade.php ENDPATH**/ ?>