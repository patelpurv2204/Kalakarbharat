@extends('layouts.dashboard')
@section('title', 'Manage Users — KalakarBharat')
@section('page-title', 'Manage Users')
@php use App\Models\User; @endphp

@section('head')
<style>
    .gt-card { background: var(--paper-2); border: 1px solid var(--line); border-radius: 12px; padding: 11px 13px; }
    .gt-row { display: flex; align-items: center; gap: 9px; }
    .gt-avatar { width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0; }
    .gt-avatar.avatar img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }
    .gt-avatar.initial { display: grid; place-items: center; color: var(--ink); font-weight: 700; font-size: 0.86rem; background: var(--paper); border: 1px solid var(--line); }
    .gt-actions { display: flex; gap: 6px; flex-wrap: wrap; flex: 1; }
    .gt-empty-card { grid-column: 1 / -1; padding: 16px; text-align: center; color: var(--ink-soft); font-size: 0.86rem; border: 1px dashed var(--line); border-radius: 10px; }
    .gt-pills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-top: 6px; }
    .gt-role-badge { font-size: 0.7rem; }
    .gt-perm { font-size: 0.68rem; color: var(--ink-soft); }
    .gt-perm-dot { display: inline-block; width: 4px; height: 4px; border-radius: 50%; background: var(--ink-soft); margin-right: 4px; vertical-align: middle; }
    .gt-thumbs { width: 24px; height: 24px; border-radius: 6px; background: var(--paper); border: 1px solid var(--line); display: grid; place-items: center; color: var(--ink-soft); font-size: 0.72rem; }
</style>
@endsection

@section('content')
<div class="page-head">
    <div>
        <h2>Manage users</h2>
        <p>{{ $users->total() }} {{ Str::plural('user', $users->total()) }} on the platform.</p>
    </div>
</div>

<form method="GET" action="{{ route('admin.users') }}" class="panel" style="padding:16px;margin-bottom:18px;display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
    <div style="flex:1;min-width:220px">
        <label for="userSearch" style="display:block;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--ink-soft);margin-bottom:5px">Search</label>
        <input type="search" id="userSearch" name="q" value="{{ request('q') }}" placeholder="Name, email, phone or company"
            style="width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.85rem">
    </div>
    <div>
        <label for="userRole" style="display:block;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--ink-soft);margin-bottom:5px">Role</label>
        <select id="userRole" name="role" style="padding:10px 14px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.85rem">
            <option value="">All roles</option>
            @foreach(['creator', 'brand', 'admin'] as $roleOption)
                <option value="{{ $roleOption }}" @selected(request('role') === $roleOption)>{{ ucfirst($roleOption) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="userStatus" style="display:block;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--ink-soft);margin-bottom:5px">Status</label>
        <select id="userStatus" name="status" style="padding:10px 14px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.85rem">
            <option value="">Any</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    @if(request()->hasAny(['q', 'role', 'status']))
        <a href="{{ route('admin.users') }}" class="btn btn-ghost btn-sm" style="text-decoration:none">Clear</a>
    @endif
    @if(auth()->user()->isSuperAdmin())
        <a href="#admin-team" class="btn btn-outline btn-sm" style="text-decoration:none">{{ count(\App\Models\User::where('role', 'admin')->get()) }} admin team</a>
    @endif
</form>

{{-- Real admin team: super admin only, shown above the people table. --}}
@if(auth()->user()->isSuperAdmin())
    <div class="panel" id="admin-team" style="margin-bottom:18px">
        <div class="panel-head" style="flex-direction:column;align-items:stretch;gap:10px">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <h3>Admin team {{ count(\App\Models\User::where('role', 'admin')->get()) > 0 ? '(' . count(\App\Models\User::where('role', 'admin')->get()) . ')' : '' }}</h3>
                <span class="muted small">Only you can promote, change roles or demote these accounts.</span>
            </div>

            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px">
                @forelse(\App\Models\User::where('role', 'admin')->orderBy('admin_role')->orderBy('name')->get() as $admin)
                    <div class="gt-card">
                        <div class="gt-row">
                            <div class="gt-avatar {{ $admin->avatar ? 'avatar' : 'initial' }}">
                                @if($admin->avatar)
                                    <img src="{{ asset('storage/' . $admin->avatar) }}" alt="">
                                @else
                                    {{ mb_substr($admin->name, 0, 1) }}
                                @endif
                            </div>
                            <div style="min-width:0;flex:1">
                                <div style="font-weight:600;color:inherit;font-size:0.92rem;line-height:1.25">{{ $admin->name }}</div>
                                <div style="font-size:0.76rem;color:var(--ink-soft);margin-top:1px;line-height:1.3">{{ $admin->email }}</div>
                            </div>
                        </div>

                        <div class="gt-pills" style="margin-top:8px">
                            <span class="badge badge-violet gt-role-badge">{{ $admin->adminRoleLabel() }}</span>
                            @foreach($admin->adminPermissions() as $perm)
                                @if($perm !== 'dashboard')
                                    <span class="gt-perm"><span class="gt-perm-dot"></span>{{ \App\Models\User::ADMIN_SECTIONS[$perm] ?? $perm }}</span>
                                @endif
                            @endforeach
                        </div>

                        <div class="gt-actions" style="margin-top:10px">
                            <a href="{{ route('admin.users.access', $admin) }}" class="btn btn-outline btn-sm" style="padding:7px 10px;text-decoration:none">Edit pages</a>
                            <form method="POST" action="{{ route('admin.users.demote', $admin) }}" onsubmit="return confirm('Demote {{ addslashes($admin->name) }} back to a creator or brand?')">
                                @csrf
                                <input type="hidden" name="role" value="creator">
                                <button type="submit" class="btn btn-ghost btn-sm" style="padding:7px 10px;color:var(--danger)">Demote</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="gt-empty-card">
                        No admins yet — promote a creator or brand from the rows below.
                    </div>
                @endforelse
            </div>

            <p class="muted small" style="margin:0">Tip: if you pick a role that is not super_admin, the top-right editor lets you tick exactly which admin pages that person can open afterwards.</p>
        </div>
    </div>
@endif

<div class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Craft</th><th>Level</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($users as $u)
                <tr>
                    <td>
                        <a href="{{ route('admin.users.show', $u) }}" style="font-weight:600;color:inherit;text-decoration:none">{{ $u->name }}</a>
                    </td>
                    <td class="muted">{{ $u->email }}</td>
                    <td>
                        <x-status :value="$u->role" />
                        @if($u->isAdmin())
                            <span class="badge badge-violet">{{ $u->adminRoleLabel() }}</span>
                        @endif
                    </td>
                    <td>{{ $u->craft ? ucfirst($u->craft) : '—' }}</td>
                    <td>{{ $u->level }}</td>
                    <td><x-status :value="$u->is_active ? 'active' : 'suspended'" /></td>
                    <td class="num">
                        @if($u->role === 'admin' && $u->id !== auth()->id())
                            <div style="display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                                <form method="POST" action="{{ route('admin.users.access.update', $u) }}" style="display:flex;gap:4px;align-items:center">
                                    @csrf
                                    <select name="admin_role" style="padding:5px 9px;border-radius:7px;border:1px solid var(--line);background:var(--paper-2);font-size:0.74rem">
                                        @foreach(\App\Models\User::ADMIN_ROLES as $roleKey => $roleLabel)
                                            <option value="{{ $roleKey }}" @selected($u->admin_role === $roleKey)>{{ $roleLabel }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="pages" value="{{ implode(',', $u->adminPermissions()) }}">
                                    <button type="submit" class="btn btn-outline btn-sm" style="padding:5px 9px;font-size:0.72rem">Set role</button>
                                </form>
                                <a href="{{ route('admin.users.access', $u) }}" class="btn btn-outline btn-sm" style="text-decoration:none">Edit pages</a>
                                <form method="POST" action="{{ route('admin.users.demote', $u) }}" onsubmit="return confirm('Demote {{ addslashes($u->name) }} back to a creator or brand?')">
                                    @csrf
                                    <input type="hidden" name="role" value="creator">
                                    <button type="submit" class="btn btn-ghost btn-sm" style="padding:5px 9px;color:var(--danger);font-size:0.72rem">Demote</button>
                                </form>
                            </div>
                        @elseif(! $u->isAdmin() && $u->id !== auth()->id())
                            <div style="display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                                @if(auth()->user()->isSuperAdmin())
                                    <form method="POST" action="{{ route('admin.users.promote', $u) }}" style="display:flex;gap:6px">
                                        @csrf
                                        <select name="admin_role" style="padding:5px 9px;border-radius:7px;border:1px solid var(--line);background:var(--paper-2);font-size:0.74rem">
                                            @foreach(\App\Models\User::ADMIN_ROLES as $roleKey => $roleLabel)
                                                <option value="{{ $roleKey }}">{{ $roleLabel }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm" style="padding:5px 9px;font-size:0.72rem">Promote</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}" onsubmit="return confirm('{{ $u->is_active ? 'Suspend' : 'Activate' }} {{ addslashes($u->name) }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm {{ $u->is_active ? 'btn-danger-text' : 'btn-success-text' }}" style="padding:5px 9px;font-size:0.72rem">
                                        {{ $u->is_active ? 'Suspend' : 'Activate' }}
                                    </button>
                                </form>
                            </div>
                        @else
                            <div style="display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}" onsubmit="return confirm('{{ $u->is_active ? 'Suspend' : 'Activate' }} {{ addslashes($u->name) }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm {{ $u->is_active ? 'btn-danger-text' : 'btn-success-text' }}" style="padding:5px 9px;font-size:0.72rem">
                                        {{ $u->is_active ? 'Suspend' : 'Activate' }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @if($users->isEmpty())
        <div class="empty" style="padding:26px">
            <h3>No users match</h3>
            <p>Try a different search or clear the filters.</p>
        </div>
    @endif
    @if($users->hasPages())
        <div class="panel-footer">{{ $users->links('pagination::default') }}</div>
    @endif
</div>
@endsection
