@extends('layouts.dashboard')
@section('title', 'Settings — KalakarBharat')
@section('page-title', 'Platform Settings')

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px">{{ $errors->first() }}</div>
@endif

<div class="card" style="max-width:680px">
    <div class="card-header">
        <h3 class="card-title">Platform Fee</h3>
    </div>

    <p style="font-size:0.85rem;color:var(--ink-soft);line-height:1.6;margin-bottom:20px">
        Control whether the {{ (int) config('razorpay.fee_percent', 20) }}% platform fee is shown to brands and creators on checkout and payment screens.
        The fee is always charged and recorded — this only changes what users see.
    </p>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <input type="hidden" name="section" value="platform">

        <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;padding:16px;background:var(--paper-2);border-radius:12px;margin-bottom:20px">
            <div>
                <p style="font-weight:600;font-size:0.92rem;margin:0 0 2px">Show platform fee</p>
                <p style="font-size:0.78rem;color:var(--ink-soft);margin:0">
                    Currently: <strong>{{ $showPlatformFee ? 'Visible to users' : 'Hidden from users' }}</strong>
                </p>
            </div>
            <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;font-size:0.85rem;font-weight:600">
                <input type="checkbox" name="show_platform_fee" value="1" {{ $showPlatformFee ? 'checked' : '' }}
                    style="width:18px;height:18px;accent-color:var(--violet);cursor:pointer">
                Visible
            </label>
        </div>

        <button type="submit" class="btn btn-primary" style="justify-content:center;padding:12px 24px">Save settings</button>
    </form>
</div>

<div class="card" style="max-width:680px;margin-top:24px">
    <div class="card-header">
        <h3 class="card-title">Email Verification</h3>
    </div>

    <p style="font-size:0.85rem;color:var(--ink-soft);line-height:1.6;margin-bottom:16px">
        When this is on, new accounts must confirm their email address before they can post kaam, apply, fund work or withdraw earnings.
        Turn it off while mail delivery is not working — every account is then treated as verified, and new signups start verified.
    </p>

    <div style="padding:14px 16px;background:var(--paper-2);border-radius:12px;margin-bottom:20px;font-size:0.82rem;color:var(--ink-soft);line-height:1.5">
        Mail transport: <strong style="color:var(--ink)">{{ $mailMailer === 'smtp' ? 'SMTP' : ucfirst($mailMailer ?: 'log') }}</strong>
        @if($mailMailer === 'log')
            — emails are only written to the application log, they are not delivered. Switching this on will not send anything until real mail is configured in the Mail Service card below.
        @elseif($mailMailer === 'array')
            — emails are captured in memory and never delivered.
        @elseif($mailFromAddress)
            — sending as <strong style="color:var(--ink)">{{ $mailFromAddress }}</strong>.
        @endif
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <input type="hidden" name="section" value="email_verification">

        <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;padding:16px;background:var(--paper-2);border-radius:12px;margin-bottom:16px">
            <div>
                <p style="font-weight:600;font-size:0.92rem;margin:0 0 2px">Require email verification</p>
                <p style="font-size:0.78rem;color:var(--ink-soft);margin:0">
                    Currently: <strong>{{ $emailVerificationEnabled ? 'On — unverified accounts are gated' : 'Off — everyone has full access' }}</strong>
                </p>
            </div>
            <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;font-size:0.85rem;font-weight:600">
                <input type="checkbox" name="email_verification_enabled" value="1" {{ $emailVerificationEnabled ? 'checked' : '' }}
                    style="width:18px;height:18px;accent-color:var(--violet);cursor:pointer">
                On
            </label>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:20px">
            <label style="display:block;font-size:0.85rem;font-weight:600">
                Link lifetime (minutes)
                <input type="number" name="email_verification_link_minutes" class="input" style="width:100%;margin-top:6px"
                    value="{{ old('email_verification_link_minutes', $emailVerificationLinkMinutes) }}" min="5" max="1440" required>
                <span style="display:block;font-weight:400;font-size:0.75rem;color:var(--ink-soft);margin-top:4px">Between 5 and 1440 (24 hours).</span>
            </label>
            <label style="display:block;font-size:0.85rem;font-weight:600">
                Resend limit (per hour)
                <input type="number" name="email_verification_resend_per_hour" class="input" style="width:100%;margin-top:6px"
                    value="{{ old('email_verification_resend_per_hour', $emailVerificationResendPerHour) }}" min="1" max="60" required>
                <span style="display:block;font-weight:400;font-size:0.75rem;color:var(--ink-soft);margin-top:4px">How many links one account can request each hour.</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary" style="justify-content:center;padding:12px 24px">Save email settings</button>
    </form>
</div>

<div class="card" style="max-width:680px;margin-top:24px">
    <div class="card-header">
        <h3 class="card-title">Mail Service</h3>
    </div>

    <p style="font-size:0.85rem;color:var(--ink-soft);line-height:1.6;margin-bottom:20px">
        These details are used for every email the platform sends — verification links, password resets, application updates and payouts.
        Saved values override the <code>MAIL_*</code> settings in .env, so mail can be fixed from this page without a deployment.
        Use the app password from your mail provider (Gmail, Zoho, Hostinger, Resend SMTP, …), not your normal account password.
    </p>

    @if($mailMailer === 'smtp' && in_array($mailHost, ['127.0.0.1', 'localhost', '::1'], true))
        <div style="padding:12px 16px;border-radius:12px;background:rgba(245,158,11,0.10);color:#92400e;font-size:0.8rem;line-height:1.55;margin-bottom:20px">
            <strong>This host is this computer, not a mail server.</strong>
            <code>{{ $mailHost }}:{{ $mailPort }}</code> is where a local mail catcher such as Mailpit listens, so every send fails with
            “connection refused” unless one is running. For Gmail use <code>smtp.gmail.com</code> on port <code>587</code> with TLS and a 16-character app password
            (Google Account → Security → 2-Step Verification → App passwords).
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <input type="hidden" name="section" value="mail">

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:16px">
            <label style="display:block;font-size:0.85rem;font-weight:600">
                Mailer
                <select name="mail_mailer" class="input" style="width:100%;margin-top:6px">
                    <option value="smtp" {{ old('mail_mailer', $mailMailer) === 'smtp' ? 'selected' : '' }}>SMTP — send real email</option>
                    <option value="log" {{ old('mail_mailer', $mailMailer) === 'log' ? 'selected' : '' }}>Log — write to the application log only</option>
                </select>
                <span style="display:block;font-weight:400;font-size:0.75rem;color:var(--ink-soft);margin-top:4px">Currently: <strong>{{ $mailMailer }}</strong></span>
            </label>
            <label style="display:block;font-size:0.85rem;font-weight:600">
                SMTP host
                <input type="text" name="mail_host" class="input" style="width:100%;margin-top:6px"
                    value="{{ old('mail_host', $mailHost) }}" placeholder="smtp.gmail.com">
            </label>
            <label style="display:block;font-size:0.85rem;font-weight:600">
                SMTP port
                <input type="number" name="mail_port" class="input" style="width:100%;margin-top:6px"
                    value="{{ old('mail_port', $mailPort) }}" min="1" max="65535" placeholder="587">
            </label>
            <label style="display:block;font-size:0.85rem;font-weight:600">
                Encryption
                <select name="mail_encryption" class="input" style="width:100%;margin-top:6px">
                    @foreach(['tls' => 'TLS — STARTTLS, usually port 587', 'ssl' => 'SSL — implicit, usually port 465', 'none' => 'None'] as $value => $label)
                        <option value="{{ $value }}" {{ old('mail_encryption', $mailEncryption) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:16px">
            <label style="display:block;font-size:0.85rem;font-weight:600">
                SMTP username
                <input type="text" name="mail_username" class="input" style="width:100%;margin-top:6px"
                    value="{{ old('mail_username', $mailUsername) }}" placeholder="you@yourdomain.com" autocomplete="off">
            </label>
            <label style="display:block;font-size:0.85rem;font-weight:600">
                SMTP password
                <input type="password" name="mail_password" class="input" style="width:100%;margin-top:6px"
                    value="" autocomplete="new-password"
                    placeholder="{{ $mailPasswordSet ? 'Saved — leave blank to keep it' : 'App password' }}">
                @if($mailPasswordSet)
                    <span style="display:flex;align-items:center;gap:6px;font-weight:400;font-size:0.75rem;color:var(--ink-soft);margin-top:6px">
                        <input type="checkbox" name="mail_password_clear" value="1" style="accent-color:var(--violet)">
                        Remove the saved password
                    </span>
                @endif
            </label>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:20px">
            <label style="display:block;font-size:0.85rem;font-weight:600">
                From address
                <input type="email" name="mail_from_address" class="input" style="width:100%;margin-top:6px"
                    value="{{ old('mail_from_address', $mailFromAddress) }}" required>
            </label>
            <label style="display:block;font-size:0.85rem;font-weight:600">
                From name
                <input type="text" name="mail_from_name" class="input" style="width:100%;margin-top:6px"
                    value="{{ old('mail_from_name', $mailFromName) }}" required>
            </label>
        </div>

        <button type="submit" class="btn btn-primary" style="justify-content:center;padding:12px 24px">Save mail settings</button>
    </form>

    <div style="border-top:1px solid var(--line);margin:22px 0 18px"></div>

    <form method="POST" action="{{ route('admin.settings.test-mail') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
        @csrf
        <label style="flex:1;min-width:220px;display:block;font-size:0.85rem;font-weight:600">
            Send a test email to
            <input type="email" name="test_email" class="input" style="width:100%;margin-top:6px"
                value="{{ old('test_email', auth()->user()?->email) }}" required>
        </label>
        <button type="submit" class="btn btn-primary" style="padding:11px 20px">Send test email</button>
    </form>
    <p style="font-size:0.75rem;color:var(--ink-soft);margin:10px 0 0">
        Uses the settings above — save first, then test. A failure is shown at the top of the page with the mail server's reason.
    </p>
</div>
@endsection
