@extends('layouts.dashboard')
@section('title', 'Manage Users — KalakarBharat')
@section('page-title', 'Manage Users')

@section('content')
<div class="page-head">
    <div>
        <h2>Manage users</h2>
        <p>{{ $users->total() }} {{ Str::plural('user', $users->total()) }} on the platform.</p>
    </div>
</div>

<div class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Craft</th><th>Level</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($users as $u)
                <tr>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td class="muted">{{ $u->email }}</td>
                    <td><x-status :value="$u->role" /></td>
                    <td>{{ $u->craft ? ucfirst($u->craft) : '—' }}</td>
                    <td>{{ $u->level }}</td>
                    <td><x-status :value="$u->is_active ? 'active' : 'suspended'" /></td>
                    <td class="num">
                        @unless($u->id === auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle', $u) }}" onsubmit="return confirm('{{ $u->is_active ? 'Suspend' : 'Activate' }} {{ addslashes($u->name) }}?')">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-sm {{ $u->is_active ? 'btn-danger-text' : 'btn-success-text' }}">
                                    {{ $u->is_active ? 'Suspend' : 'Activate' }}
                                </button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="panel-footer">{{ $users->links('pagination::default') }}</div>
    @endif
</div>
@endsection
