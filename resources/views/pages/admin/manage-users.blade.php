@extends('layouts.dashboard')
@section('title', 'Manage Users — KalakarBharat')
@section('page-title', 'Manage Users')
@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Craft</th><th>Level</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            @foreach($users as $u)
            <tr>
                <td><strong>{{ $u->name }}</strong></td>
                <td style="font-size:0.82rem">{{ $u->email }}</td>
                <td><span class="badge badge-{{ $u->role === 'admin' ? 'danger' : ($u->role === 'brand' ? 'pink' : 'violet') }}">{{ $u->role }}</span></td>
                <td>{{ $u->craft ?? '—' }}</td>
                <td>{{ $u->level }}</td>
                <td><span class="badge badge-{{ $u->is_active ? 'success' : 'danger' }}">{{ $u->is_active ? 'Active' : 'Suspended' }}</span></td>
                <td>
                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn {{ $u->is_active ? 'btn-ghost' : 'btn-primary' }} btn-sm" style="color:{{ $u->is_active ? 'var(--danger)' : 'var(--success)' }}">
                            {{ $u->is_active ? 'Suspend' : 'Activate' }}
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>
@endsection