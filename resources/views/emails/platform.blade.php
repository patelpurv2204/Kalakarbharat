@php
    $appName = config('app.name', 'KalakarBharat');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $headline }}</title>
</head>
<body style="margin:0;padding:24px;background:#f6f4ff;font-family:Arial,Helvetica,sans-serif;color:#231b3d">
    <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:16px;padding:28px">
        <p style="margin:0 0 18px;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:#6c3ce9;font-weight:700">{{ $appName }}</p>

        <h1 style="margin:0 0 12px;font-size:20px;line-height:1.3">{{ $headline }}</h1>

        @if($recipientName)
            <p style="margin:0 0 10px;font-size:15px;color:#4b4266">Hi {{ $recipientName }},</p>
        @endif

        @if($bodyText)
            <p style="margin:0 0 18px;font-size:15px;line-height:1.6;color:#4b4266">{{ $bodyText }}</p>
        @endif

        @if($actionUrl)
            <p style="margin:0 0 8px">
                <a href="{{ $actionUrl }}" style="display:inline-block;background:#6c3ce9;color:#ffffff;text-decoration:none;padding:12px 20px;border-radius:10px;font-weight:700;font-size:14px">Open {{ $appName }}</a>
            </p>
        @endif

        <p style="margin:22px 0 0;font-size:12px;color:#8a83a3">
            You are receiving this because you have a {{ $appName }} account.
        </p>
    </div>
</body>
</html>
