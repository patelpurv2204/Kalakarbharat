@php
    $rupees = fn ($n) => '₹' . number_format((float) $n, 2);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice INV-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }} — KalakarBharat</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 32px 18px; background: #f3f0ff; color: #231b3d; font-family: 'Plus Jakarta Sans', Arial, sans-serif; }
        .sheet { max-width: 760px; margin: 0 auto; background: #fff; border-radius: 16px; padding: 34px; }
        .top { display: flex; justify-content: space-between; gap: 18px; flex-wrap: wrap; border-bottom: 2px solid #ece9f7; padding-bottom: 18px; }
        h1 { margin: 0 0 4px; font-size: 1.3rem; }
        .muted { color: #6b6484; font-size: 0.82rem; margin: 2px 0; }
        .meta { text-align: right; }
        .meta strong { font-size: 1rem; }
        .parties { display: flex; gap: 22px; flex-wrap: wrap; margin: 22px 0; }
        .party { flex: 1; min-width: 220px; background: #faf9ff; border: 1px solid #ece9f7; border-radius: 12px; padding: 14px 16px; }
        .party h3 { margin: 0 0 6px; font-size: 0.7rem; letter-spacing: 0.06em; text-transform: uppercase; color: #6b6484; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th, td { text-align: left; padding: 11px 8px; border-bottom: 1px solid #ece9f7; }
        th { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6b6484; }
        td.num, th.num { text-align: right; }
        .total { display: flex; justify-content: space-between; padding: 16px 8px 0; font-weight: 700; font-size: 1.05rem; }
        .note { margin-top: 26px; font-size: 0.76rem; color: #6b6484; line-height: 1.6; }
        .actions { max-width: 760px; margin: 16px auto 0; text-align: right; }
        .btn { display: inline-block; background: #6c3ce9; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-size: 0.82rem; font-weight: 700; }
        @media print { body { background: #fff; padding: 0; } .actions { display: none; } .sheet { border-radius: 0; } }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="top">
            <div>
                <h1>KalakarBharat</h1>
                <p class="muted">Creative work marketplace</p>
                <p class="muted">Platform invoice for escrow funding</p>
            </div>
            <div class="meta">
                <strong>INV-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</strong>
                <p class="muted">Issued {{ $payment->created_at->format('M d, Y') }}</p>
                <p class="muted">Status: {{ ucfirst($payment->status) }}</p>
            </div>
        </div>

        <div class="parties">
            <div class="party">
                <h3>Billed to</h3>
                <div>{{ $payment->brand->name ?? 'Startup' }}</div>
                <p class="muted">{{ $payment->brand->company_name ?? '' }}</p>
                <p class="muted">{{ $payment->brand->email ?? '' }}</p>
            </div>
            <div class="party">
                <h3>Kaam</h3>
                <div>{{ $payment->campaign->title ?? 'Kaam #' . $payment->campaign_id }}</div>
                <p class="muted">Creator: {{ $payment->creator->name ?? 'Not assigned yet' }}</p>
                <p class="muted">Escrow protected</p>
            </div>
        </div>

        <table>
            <thead>
                <tr><th>Line</th><th class="num">Amount</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>Creative services paid to the creator (net of platform fee)</td>
                    <td class="num">{{ $rupees($payment->net) }}</td>
                </tr>
                <tr>
                    <td>Platform fee (before GST)</td>
                    <td class="num">{{ $rupees($baseFee) }}</td>
                </tr>
                <tr>
                    <td>GST on platform fee (18%)</td>
                    <td class="num">{{ $rupees($gst) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="total">
            <span>Total paid into escrow</span>
            <span>{{ $rupees($payment->amount) }}</span>
        </div>

        <p class="note">
            The platform fee of {{ $rupees($payment->fee) }} includes GST of {{ $rupees($gst) }}.
            Money is released to the creator only after the brand approves the finished work.
            @if($payment->razorpay_payment_id)
                Payment reference: {{ $payment->razorpay_payment_id }}.
            @endif
        </p>
    </div>

    <div class="actions">
        <a href="javascript:window.print()" class="btn">Print / save as PDF</a>
    </div>
</body>
</html>
