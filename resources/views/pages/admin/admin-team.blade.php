@extends('layouts.dashboard')
@section('title', 'Admin team — KalakarBharat')
@section('page-title', 'Admin team')

@section('content')
<div class="page-head">
    <div>
        <h2>Admin team</h2>
        <p>The {{ count(User::where('role', 'admin')->get()) > 0 ? count(User::where('role', 'admin')->get()) : 1 }} account{{ count(User::where('role', 'admin')->get()) > 0 ? 's' : '' }} you have promoted. Set each one\\'s role and which admin pages they can open.</p>
    </div>
    <a href="{{ route('admin.users') }}" class="btn btn-ghost" style="text-decoration:none">Back to users</a>
</div>

@php
    $team = User::where('role', 'admin')->orderBy('admin_role')->orderBy('name')->get();
@endphp

<div class="panel">
    <div class=\"panel-head\" style=\"flex-direction:column;align-items:stretch;gap:12px\">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div style="font-size:0.74rem;color:var(--ink-soft)">Only a super admin can change these. Pick a non-super role and the top-right editor lets you tick the pages that person can open.</div>
            <span class="muted small">{{ count($team) }} admin{{ count($team) > 1 ? 's' : '' }}</span>
        </div>
    </div>

    @if($team->isEmpty())
        <div class="empty" style="padding:26px;text-align:center">
            <p style="margin:0">No admins yet — promote a creator or brand from <a href="{{ route('admin.users') }}" style="color:var(--violet);text-decoration:none">Manage users</a>.</p>
        </div>
    @else
        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px">
            @foreach($team as $admin)
                <div class="gt-card admin-team-card">
                    <div class="gt-row">
                        <div class="gt-avatar {{ $admin->avatar ? 'avatar' : 'initial' }}">
                            @if($admin->avatar)
                                <img src="{{ asset('storage/' . $admin->avatar) }}" alt="">
                            @else
                                {{ mb_substr($admin->name, 0, 1) }}
                            @endif
                        </div>
                        <div style="min-width:0;flex:1">
                            <div style="font-weight:600;color:inherit;font-size:0.96rem;line-height:1.25">{{ $admin->name }}</div>
                            <div style="font-size:0.78rem;color:var(--ink-soft);margin-top:1px;line-height:1.3">{{ $admin->email }}</div>
                        </div>
                    </div>

                    <div style="margin-top:8px;display:flex;align-items:center;gap:6px;flex-wrap:wrap">
                        <span class="badge badge-violet" style="font-size:0.72rem">{{ $admin->adminRoleLabel() }}</span>
                        @foreach(User::adminPermissions($admin)->except('dashboard') as $perm => $label)
                            <span class="muted tot-2" style="font-size:0.68rem">{{ $label }}</span>
                        @endforeach
                    </div>

                    <div class="gt-actions" style="margin-top:10px;display:flex;gap:6px;flex-wrap:wrap">
                        <a href="{{ route('admin.users.access', $admin) }}" class="btn btn-outline btn-sm" style="padding:7px 10px;text-decoration:none">Edit pages</a>
                        <form method="POST" action="{{ route('admin.users.demote', $admin) }}" onsubmit="return confirm('Demote {{ addslashes($admin->name) }} back to a creator or brand?')">
                            @csrf
                            <input type="hidden" name="role" value="creator">
                            <button type="submit" class="btn btn-ghost btn-sm" style="padding:7px 10px;color:var(--danger)">Demote</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
