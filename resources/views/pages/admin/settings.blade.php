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
@endsection
