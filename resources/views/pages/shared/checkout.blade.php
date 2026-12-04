@extends('layouts.dashboard')
@section('title', 'Pay — ' . $campaign->title . ' — KalakarBharat')
@section('page-title', 'Secure Checkout')

@section('content')
<div style="max-width:520px;margin:0 auto">
    <div class="card" style="padding:32px">
        <div style="text-align:center;margin-bottom:24px">
            <div style="font-size:2.5rem;margin-bottom:8px">🔒</div>
            <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.3rem;margin:0 0 6px">Fund this Kaam</h2>
            <p style="font-size:0.82rem;color:var(--ink-soft);margin:0">Paid to the platform · released to the creator after you approve</p>
        </div>

        <div style="padding:16px 20px;background:var(--paper-2);border-radius:12px;margin-bottom:20px">
            <p style="font-size:0.75rem;color:var(--ink-soft);margin:0 0 4px">Campaign</p>
            <p style="font-weight:700;font-size:1rem;margin:0 0 8px">{{ $campaign->title }}</p>
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;padding:6px 0">
                <span style="color:var(--ink-soft)">Project Budget</span>
                <span style="font-weight:600">₹{{ number_format($campaign->budget) }}</span>
            </div>
            @if(platform_fee_visible())
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;padding:6px 0">
                <span style="color:var(--ink-soft)">Platform Fee ({{ $feePercent }}%)</span>
                <span style="color:var(--ink-soft)">₹{{ number_format($campaign->budget * $feePercent / 100) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:0.85rem;padding:6px 0">
                <span style="color:var(--ink-soft)">Creator Receives</span>
                <span style="font-weight:600;color:var(--success)">₹{{ number_format($campaign->budget * (1 - $feePercent / 100)) }}</span>
            </div>
            @endif
            <div style="display:flex;justify-content:space-between;font-size:1rem;padding:10px 0 0;margin-top:8px;border-top:1px solid var(--line)">
                <span style="font-weight:700">You Pay Now</span>
                <span style="font-weight:800;font-family:var(--font-display);color:var(--violet)">₹{{ number_format($campaign->budget) }}</span>
            </div>
        </div>

        <button id="payBtn" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:0.95rem">
            Pay ₹{{ number_format($campaign->budget) }} Securely
        </button>
        <p style="text-align:center;font-size:0.72rem;color:var(--ink-soft);margin:12px 0 0">
            🔐 Powered by Razorpay · UPI, Cards, NetBanking, Wallets
        </p>

        @error('pay')
            <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:#ef4444;font-size:0.85rem;margin-top:14px">{{ $message }}</div>
        @enderror
    </div>

    <div class="card" style="padding:20px;margin-top:16px">
        <p style="font-size:0.8rem;color:var(--ink-soft);margin:0;line-height:1.6">
            💡 <strong>How escrow protects you:</strong> KalakarBharat holds your full budget after payment. Your kaam is shown to creators only once it is funded, and the platform releases the money to the creator after you approve the finished work.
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
            key: @json($keyId),
            amount: {{ (int) ($order['amount'] ?? round($campaign->budget * 100)) }},
            currency: @json($order['currency'] ?? 'INR'),
            name: 'KalakarBharat',
            description: @json('Escrow for: ' . $campaign->title),
            order_id: @json($order['id'] ?? ''),
            prefill: {
                name: @json($user->name),
                email: @json($user->email),
            },
            theme: { color: '#6C3CE9' },
            handler: function (resp) {
                // Server-side verification — never trust the browser
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = @json(route('payments.verify'));
                form.innerHTML = `
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="razorpay_order_id" value="${resp.razorpay_order_id}">
                    <input type="hidden" name="razorpay_payment_id" value="${resp.razorpay_payment_id}">
                    <input type="hidden" name="razorpay_signature" value="${resp.razorpay_signature}">
                    <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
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
@endsection
