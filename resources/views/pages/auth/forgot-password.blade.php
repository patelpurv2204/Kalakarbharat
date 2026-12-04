@extends('layouts.auth')

@section('title', 'Forgot password — KalakarBharat')

@section('content')
<div class="card" style="max-width:420px;width:100%;padding:32px">
    <div style="text-align:center;margin-bottom:24px">
        <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none">
            <span class="logo-mark" style="width:42px;height:42px;font-size:1.1rem">K</span>
            <span class="logo-text" style="font-size:1.1rem">Kalakar<em>Bharat</em></span>
        </a>
        <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.2rem;margin-top:18px">Forgot password 🔑</h2>
        <p style="color:var(--ink-soft);font-size:0.85rem;margin-top:4px">Enter your email and we'll send you a reset link</p>
    </div>

    @if(session('status'))
        <div style="padding:10px 14px;border-radius:10px;background:rgba(34,197,94,0.1);color:var(--success, #22c55e);font-size:0.82rem;margin-bottom:16px">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div style="padding:10px 14px;border-radius:10px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.82rem;margin-bottom:16px">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-weight:700">
            Send reset link
        </button>
    </form>

    <div style="text-align:center;margin-top:16px;font-size:0.82rem;color:var(--ink-soft)">
        Remembered it? <a href="{{ route('login') }}" style="color:var(--violet);font-weight:600;text-decoration:none">Back to login</a>
    </div>
</div>
@endsection