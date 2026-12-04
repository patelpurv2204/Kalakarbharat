@extends('layouts.dashboard')
@section('title', 'Admin Page Access — KalakarBharat')
@section('page-title', 'Admin Page Access')
@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px">{{ $errors->first() }}</div>
@endif

<div class="card" style="max-width:760px;margin-bottom:20px">
    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;justify-content:space-between">
        <div style="display:flex;align-items:center;gap:12px">
            <div style="width:44px;height:44px;border-radius:12px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,{{ $user->avatar_color_1 }},{{ $user->avatar_color_2 }})">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    <div style="width:100%;height:100%;display:grid;place-items:center;color:#fff;font-weight:700;font-family:var(--font-display)">{{ $user->getAvatarInitial() }}</div>
                @endif
            </div>
            <div>
                <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.1rem;margin:0">{{ $user->name }}</h2>
                <p style="font-size:0.8rem;color:var(--ink-soft);margin:2px 0 0">{{ $user->email }} · <span class="badge badge-violet">{{ $user->adminRoleLabel() }}</span></p>
            </div>
        </div>
        <a href="{{ route('admin.users') }}" class="btn btn-ghost btn-sm" style="text-decoration:none">← Manage Users</a>
    </div>
</div>

<div class="card" style="max-width:760px">
    <div class="card-header">
        <h3 class="card-title">Pages this admin can open</h3>
    </div>

    <p style="font-size:0.85rem;color:var(--ink-soft);line-height:1.6;margin-bottom:20px">
        Tick the pages {{ $user->name }} should see. Unticked pages disappear from their sidebar
        and are blocked if they type the URL directly.
    </p>

    @if($user->isSuperAdmin())
        <div style="padding:12px 16px;border-radius:12px;background:rgba(245,158,11,0.1);color:var(--warning);font-size:0.82rem;margin-bottom:20px">
            This admin is a Super Admin, so they always have every page and can manage other admins.
            Choose another admin role to limit their pages.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.access.update', $user) }}">
        @csrf

        <div style="padding:16px;background:var(--paper-2);border-radius:12px;margin-bottom:20px">
            <p style="font-weight:600;font-size:0.9rem;margin:0 0 8px">Admin role</p>
            <select name="admin_role" style="width:100%;padding:10px 12px;border-radius:10px;border:1px solid var(--line);background:var(--paper);font-size:0.85rem">
                @foreach(\App\Models\User::ADMIN_ROLES as $value => $label)
                    <option value="{{ $value }}" {{ $user->adminRole() === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <p style="font-size:0.75rem;color:var(--ink-soft);margin:8px 0 0">
                Super Admin always sees every page. The other roles are starting presets you can fine-tune below.
            </p>
        </div>

        <p style="font-weight:600;font-size:0.9rem;margin:0 0 10px">Pages</p>
        <div style="display:grid;gap:10px;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));margin-bottom:16px">
            @foreach(\App\Models\User::ADMIN_SECTIONS as $key => $label)
                @php
                    // Profiles are only reachable from Manage Users, so they follow that tick.
                    $followsUsers = $key === 'user-details';
                    $isChecked = $followsUsers
                        ? in_array('users', $permissions, true)
                        : in_array($key, $permissions, true);
                @endphp
                <label style="display:flex;align-items:center;gap:10px;padding:12px 14px;background:var(--paper-2);border-radius:10px;cursor:{{ $followsUsers ? 'default' : 'pointer' }};font-size:0.85rem;font-weight:500;opacity:{{ $followsUsers ? '0.75' : '1' }}">
                    <input type="checkbox" name="pages[]" value="{{ $key }}" {{ $isChecked ? 'checked' : '' }} {{ $followsUsers ? 'disabled' : '' }}
                        style="width:18px;height:18px;accent-color:var(--violet);cursor:pointer">
                    {{ $label }}
                </label>
            @endforeach
        </div>

        <p style="font-size:0.75rem;color:var(--ink-soft);margin:0 0 20px">
            Dashboard always stays available as the admin landing page, and user profiles travel with Manage Users.
        </p>

        <button type="submit" class="btn btn-primary" style="justify-content:center;padding:12px 24px">Save page access</button>
    </form>
</div>
@endsection
