<?php $__env->startSection('title', 'Pay Agreed Balance — ' . $campaign->title . ' — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Agreed Balance'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:520px;margin:0 auto">
    <div class="card" style="padding:32px">
        <div style="text-align:center;margin-bottom:24px">
            <div style="font-size:2.5rem;margin-bottom:8px">🤝</div>
            <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.3rem;margin:0 0 6px">Pay the remaining amount</h2>
            <p style="font-size:0.82rem;color:var(--ink-soft);margin:0">
                You accepted this creator's proposed rate. The platform already holds your original budget — pay only the difference.
            </p>
        </div>

        <div style="padding:16px 20px;background:var(--paper-2);border-radius:12px;margin-bottom:20px">
            <p style="font-size:0.75rem;color:var(--ink-soft);margin:0 0 4px">Campaign</p>
            <p style="font-weight:700;font-size:1rem;margin:0 0 8px"><?php echo e($campaign->title); ?></p>
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;padding:6px 0">
                <span style="color:var(--ink-soft)">Original Budget (already funded)</span>
                <span style="font-weight:600">₹<?php echo e(number_format($campaign->budget)); ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;padding:6px 0">
                <span style="color:var(--ink-soft)">Agreed Creator Rate</span>
                <span style="font-weight:600">₹<?php echo e(number_format($campaign->agreedAmount())); ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;padding:6px 0">
                <span style="color:var(--ink-soft)">Remaining Balance</span>
                <span style="font-weight:700;color:var(--violet)">₹<?php echo e(number_format($topUp->amount)); ?></span>
            </div>
            <?php if(platform_fee_visible()): ?>
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;padding:6px 0">
                <span style="color:var(--ink-soft)">Platform Fee on balance (<?php echo e($feePercent); ?>%)</span>
                <span style="color:var(--ink-soft)">₹<?php echo e(number_format($topUp->fee)); ?></span>
            </div>
            <?php endif; ?>
            <div style="display:flex;justify-content:space-between;font-size:1rem;padding:10px 0 0;margin-top:8px;border-top:1px solid var(--line)">
                <span style="font-weight:700">You Pay Now</span>
                <span style="font-weight:800;font-family:var(--font-display);color:var(--violet)">₹<?php echo e(number_format($topUp->amount)); ?></span>
            </div>
        </div>

        <button id="payBtn" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:0.95rem">
            Pay ₹<?php echo e(number_format($topUp->amount)); ?> Securely
        </button>
        <p style="text-align:center;font-size:0.72rem;color:var(--ink-soft);margin:12px 0 0">
            🔐 Powered by Razorpay · UPI, Cards, NetBanking, Wallets
        </p>

        <?php $__errorArgs = ['pay'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:#ef4444;font-size:0.85rem;margin-top:14px"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="card" style="padding:20px;margin-top:16px">
        <p style="font-size:0.8rem;color:var(--ink-soft);margin:0;line-height:1.6">
            💡 <strong>Why this payment?</strong> Your original budget was already secured in escrow. The creator proposed a higher rate and you accepted it, so the difference is added to the same escrow. The platform releases the full agreed amount after you approve the finished work.
        </p>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    var payBtn = document.getElementById('payBtn');
    var originalLabel = payBtn.textContent;

    function setLoading(loading) {
        payBtn.disabled = loading;
        payBtn.style.opacity = loading ? '0.6' : '1';
        payBtn.style.cursor = loading ? 'default' : 'pointer';
        payBtn.textContent = loading ? 'Opening secure checkout…' : originalLabel;
    }

    payBtn.addEventListener('click', function (e) {
        e.preventDefault();

        if (typeof Razorpay === 'undefined') {
            alert('Could not load Razorpay checkout. Check your internet connection and reload the page.');
            return;
        }

        setLoading(true);

        var rzp = new Razorpay({
            key: <?php echo json_encode($keyId, 15, 512) ?>,
            amount: <?php echo e((int) $order['amount']); ?>,
            currency: <?php echo json_encode($order['currency'] ?? 'INR', 15, 512) ?>,
            name: 'KalakarBharat',
            description: <?php echo json_encode('Agreed balance for: ' . $campaign->title, 15, 512) ?>,
            order_id: <?php echo json_encode($order['id'] ?? '', 15, 512) ?>,
            prefill: {
                name: <?php echo json_encode($user->name, 15, 512) ?>,
                email: <?php echo json_encode($user->email, 15, 512) ?>,
            },
            theme: { color: '#6C3CE9' },
            handler: function (resp) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = <?php echo json_encode(route('payments.verify'), 15, 512) ?>;
                form.innerHTML = `
                    <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                    <input type="hidden" name="razorpay_order_id" value="${resp.razorpay_order_id}">
                    <input type="hidden" name="razorpay_payment_id" value="${resp.razorpay_payment_id}">
                    <input type="hidden" name="razorpay_signature" value="${resp.razorpay_signature}">
                    <input type="hidden" name="campaign_id" value="<?php echo e($campaign->id); ?>">
                `;
                document.body.appendChild(form);
                form.submit();
            },
            modal: {
                ondismiss: function () {
                    setLoading(false);
                    alert('Payment cancelled — no money was charged.');
                }
            }
        });

        rzp.on('payment.failed', function (resp) {
            setLoading(false);
            var reason = resp && resp.error && resp.error.description
                ? resp.error.description
                : 'The payment could not be completed.';
            alert('Payment failed: ' + reason + ' No money was charged, you can try again.');
        });

        rzp.open();
    });
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\shared\topup-checkout.blade.php ENDPATH**/ ?>