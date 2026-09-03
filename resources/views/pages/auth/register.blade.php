@extends('layouts.auth')

@section('title', 'Join free — KalakarBharat')

@section('content')
<div class="card" style="max-width:420px;width:100%;padding:32px">
    <div style="text-align:center;margin-bottom:20px">
        <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none">
            <span class="logo-mark" style="width:42px;height:42px;font-size:1.1rem">K</span>
            <span class="logo-text" style="font-size:1.1rem">Kalakar<em>Bharat</em></span>
        </a>
        <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.2rem;margin-top:18px">Join KalakarBharat 🎉</h2>
        <p style="color:var(--ink-soft);font-size:0.85rem;margin-top:4px">Pick your role to get started</p>
    </div>

    @if($errors->any())
        <div style="padding:10px 14px;border-radius:10px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.82rem;margin-bottom:16px">
            @foreach($errors->all() as $error)
                <p style="margin:0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px">
            <label style="cursor:pointer;border:2px solid var(--violet);border-radius:12px;padding:14px;text-align:center;background:rgba(108,60,233,0.05)">
                <input type="radio" name="role" value="creator" checked style="display:none">
                <div style="font-size:1.4rem;margin-bottom:4px">🎨</div>
                <div style="font-weight:700;font-size:0.85rem">Creator</div>
                <div style="font-size:0.68rem;color:var(--ink-soft)">Build your card</div>
            </label>
            <label style="cursor:pointer;border:2px solid var(--line);border-radius:12px;padding:14px;text-align:center">
                <input type="radio" name="role" value="brand" style="display:none">
                <div style="font-size:1.4rem;margin-bottom:4px">🚀</div>
                <div style="font-weight:700;font-size:0.85rem">Startup</div>
                <div style="font-size:0.68rem;color:var(--ink-soft)">Post a kaam</div>
            </label>
        </div>

        <div style="margin-bottom:12px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Your name"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>
        <div style="margin-bottom:12px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>
        <div style="margin-bottom:12px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Password</label>
            <input type="password" name="password" required placeholder="Min 8 characters"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Confirm Password</label>
            <input type="password" name="password_confirmation" required placeholder="Repeat password"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-weight:700">
            Create account →
        </button>
    </form>

    <div style="text-align:center;margin-top:16px;font-size:0.82rem;color:var(--ink-soft)">
        Already have an account? <a href="{{ route('login') }}" style="color:var(--violet);font-weight:600;text-decoration:none">Log in</a>
    </div>
</div>
@endsection
