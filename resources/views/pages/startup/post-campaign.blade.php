@extends('layouts.dashboard')
@section('title', 'Post Kaam — KalakarBharat')
@section('page-title', 'Post Kaam')
@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header"><h3 class="card-title">Create a new Kaam listing</h3></div>
    <form method="POST" action="{{ route('brand.store') }}">
        @csrf
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Title</label>
            <input type="text" name="title" required placeholder="e.g. Brand Identity for FinLeap"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
        </div>
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Description</label>
            <textarea name="description" rows="4" required placeholder="Describe the work needed..."
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-family:inherit;resize:vertical"></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Craft</label>
                <select name="craft" style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
                    <option value="illustration">Illustration</option>
                    <option value="animation">Animation</option>
                    <option value="uiux">UI/UX</option>
                    <option value="writing">Writing</option>
                    <option value="brand">Brand Design</option>
                    <option value="photo">Photography</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Budget (₹)</label>
                <input type="number" name="budget" required min="1000" placeholder="45000"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Deadline</label>
                <input type="date" name="deadline" required
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
            </div>
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Tags (comma separated)</label>
                <input type="text" name="tags" placeholder="Logo, Brand Guidelines"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
            </div>
        </div>
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Deliverables (one per line)</label>
            <textarea name="deliverables" rows="3" placeholder="Logo (primary + variations)&#10;Color palette&#10;Brand guidelines PDF"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-family:inherit;resize:vertical"></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">Post Kaam →</button>
    </form>
</div>
@endsection