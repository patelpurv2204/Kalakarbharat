@extends('layouts.auth')

@section('title', 'Verify your email — KalakarBharat')

@section('content')
<div class="card" style="max-width:440px;width:100%;padding:32px">
    <div style="text-align:center;margin-bottom:22px">
        <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none">
            <span class="logo-mark" style="width:42px;height:42px;font-size:1.1rem">K</span>
            <span class="logo-text" style="font-size:1.1rem">Kalakar<em>Bharat</em></span>
        </a>
        <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.2rem;margin-top:18px">Confirm your email 📬</h2>
        <p style="color:var(--ink-soft);font-size:0.85rem;margin-top:6px">
            We sent a verification link to <strong>{{ $user->email }}</strong>.
            Open it to post kaam, apply, fund work and withdraw earnings.
        </p>
    </div>

    @if(session('success'))
        <div style="padding:10px 14px;border-radius:10px;background:rgba(34,197,94,0.1);color:var(--success, #22c55e);font-size:0.82rem;margin-bottom:16px">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="padding:10px 14px;border-radius:10px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.82rem;margin-bottom:16px">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-weight:700">
            Resend verification link
        </button>
    </form>

    <div style="text-align:center;margin-top:16px;font-size:0.82rem;color:var(--ink-soft)">
        Wrong account? <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('verify-logout').submit();" style="color:var(--violet);font-weight:600">Log out</a>
        <form id="verify-logout" method="POST" action="{{ route('logout') }}" style="display:none">@csrf</form>
    </div>
</div>
@endsection
