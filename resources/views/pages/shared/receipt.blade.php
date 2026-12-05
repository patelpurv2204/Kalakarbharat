@php
    $rupees = fn ($n) => '₹' . number_format((float) $n, 2);
    $tds = (float) $payoutRequest->tds_amount;
    $net = $payoutRequest->paidNet();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payout receipt PR-{{ str_pad($payoutRequest->id, 5, '0', STR_PAD_LEFT) }} — KalakarBharat</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 32px 18px; background: #f3f0ff; color: #231b3d; font-family: 'Plus Jakarta Sans', Arial, sans-serif; }
        .sheet { max-width: 680px; margin: 0 auto; background: #fff; border-radius: 16px; padding: 34px; }
        .top { display: flex; justify-content: space-between; gap: 18px; flex-wrap: wrap; border-bottom: 2px solid #ece9f7; padding-bottom: 18px; }
        h1 { margin: 0 0 4px; font-size: 1.3rem; }
        .muted { color: #6b6484; font-size: 0.82rem; margin: 2px 0; }
        .meta { text-align: right; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; margin-top: 22px; }
        td { padding: 11px 8px; border-bottom: 1px solid #ece9f7; }
        td.num { text-align: right; }
        .total { display: flex; justify-content: space-between; padding: 16px 8px 0; font-weight: 700; font-size: 1.05rem; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.72rem; font-weight: 700; background: #efeaff; color: #5b2fd6; text-transform: capitalize; }
        .note { margin-top: 24px; font-size: 0.76rem; color: #6b6484; line-height: 1.6; }
        .actions { max-width: 680px; margin: 16px auto 0; text-align: right; }
        .btn { display: inline-block; background: #6c3ce9; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-size: 0.82rem; font-weight: 700; }
        @media print { body { background: #fff; padding: 0; } .actions { display: none; } .sheet { border-radius: 0; } }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="top">
            <div>
                <h1>KalakarBharat</h1>
                <p class="muted">Creator payout receipt</p>
            </div>
            <div class="meta">
                <strong>PR-{{ str_pad($payoutRequest->id, 5, '0', STR_PAD_LEFT) }}</strong>
                <p class="muted">Requested {{ $payoutRequest->created_at->format('M d, Y') }}</p>
                <span class="badge">{{ $payoutRequest->statusLabel() }}</span>
            </div>
        </div>

        <table>
            <tr>
                <td>Paid to</td>
                <td class="num"><strong>{{ $payoutRequest->user->name ?? 'Creator' }}</strong></td>
            </tr>
            <tr>
                <td>Destination</td>
                <td class="num">{{ $payoutRequest->payout_details ?: '—' }}</td>
            </tr>
            <tr>
                <td>Gross withdrawal</td>
                <td class="num">{{ $rupees($payoutRequest->amount) }}</td>
            </tr>
            <tr>
                <td>TDS deducted (section 194J)</td>
                <td class="num">− {{ $rupees($tds) }}</td>
            </tr>
            <tr>
                <td>Transfer reference</td>
                <td class="num">{{ $payoutRequest->reference ?: '—' }}</td>
            </tr>
            <tr>
                <td>Processed on</td>
                <td class="num">{{ $payoutRequest->processed_at?->format('M d, Y') ?? '—' }}</td>
            </tr>
            <tr>
                <td>Processed by</td>
                <td class="num">{{ $payoutRequest->processedBy->name ?? 'KalakarBharat' }}</td>
            </tr>
        </table>

        <div class="total">
            <span>Amount transferred</span>
            <span>{{ $rupees($net) }}</span>
        </div>

        <p class="note">
            TDS is deducted at 10% once a creator's withdrawals cross ₹30,000 in a financial year.
            Keep this receipt for your income-tax records. Platform fees on the original kaam were
            charged to the brand, not to you.
        </p>
    </div>

    <div class="actions">
        <a href="javascript:window.print()" class="btn">Print / save as PDF</a>
    </div>
</body>
</html>
