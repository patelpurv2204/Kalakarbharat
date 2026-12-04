@extends('layouts.dashboard')
@section('title', 'Categories — KalakarBharat')
@section('page-title', 'Categories')

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px">{{ $errors->first() }}</div>
@endif

<div class="card" style="max-width:820px;margin-bottom:20px">
    <div class="card-header">
        <h3 class="card-title">Add a Category</h3>
    </div>

    <p style="font-size:0.85rem;color:var(--ink-soft);line-height:1.6;margin-bottom:20px">
        New categories appear immediately in the Post Kaam craft picker, creator profiles and the public crafts pages.
    </p>

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr;gap:16px;margin-bottom:16px">
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Name</label>
                <input type="text" name="name" required maxlength="100" placeholder="e.g. Podcast Production"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
            </div>
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Icon</label>
                <input type="text" name="icon" maxlength="16" placeholder="🎙️"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
            </div>
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Sort order</label>
                <input type="number" name="sort_order" min="0" placeholder="Auto"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
            </div>
        </div>
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Description (optional)</label>
            <textarea name="description" rows="3" maxlength="500" placeholder="Short line shown on the crafts page."
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-family:inherit;resize:vertical"></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="justify-content:center;padding:12px 24px">Add category</button>
    </form>
</div>

<div class="card" style="max-width:820px">
    <div class="card-header">
        <h3 class="card-title">All Categories ({{ $categories->count() }})</h3>
    </div>

    <table style="width:100%;border-collapse:collapse;font-size:0.86rem">
        <thead>
            <tr style="text-align:left;color:var(--ink-soft);font-size:0.75rem;text-transform:uppercase;letter-spacing:0.04em">
                <th style="padding:10px 8px">Category</th>
                <th style="padding:10px 8px">Slug</th>
                <th style="padding:10px 8px">Usage</th>
                <th style="padding:10px 8px">Status</th>
                <th style="padding:10px 8px;text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr style="border-top:1px solid var(--line)">
                <td style="padding:12px 8px">
                    <span style="font-size:1.1rem">{{ $category->icon ?? '✦' }}</span>
                    <strong style="margin-left:6px">{{ $category->name }}</strong>
                </td>
                <td style="padding:12px 8px;font-family:var(--font-mono);font-size:0.78rem;color:var(--ink-soft)">{{ $category->slug }}</td>
                <td style="padding:12px 8px;color:var(--ink-soft)">
                    {{ $campaignCounts[$category->slug] ?? 0 }} kaam · {{ $creatorCounts[$category->slug] ?? 0 }} creators
                </td>
                <td style="padding:12px 8px">
                    @if($category->is_active)
                        <span style="padding:3px 10px;border-radius:999px;background:rgba(34,197,94,0.1);color:var(--success);font-size:0.72rem;font-weight:700">Visible</span>
                    @else
                        <span style="padding:3px 10px;border-radius:999px;background:rgba(107,114,128,0.12);color:var(--ink-soft);font-size:0.72rem;font-weight:700">Hidden</span>
                    @endif
                </td>
                <td style="padding:12px 8px;text-align:right;white-space:nowrap">
                    <form method="POST" action="{{ route('admin.categories.toggle', $category) }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">{{ $category->is_active ? 'Hide' : 'Show' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display:inline" onsubmit="return confirm('Delete {{ $category->name }}? Categories already in use can only be hidden.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="padding:20px 8px;color:var(--ink-soft)">No categories yet — add the first one above.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
