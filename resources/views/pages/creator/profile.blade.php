@extends('layouts.dashboard')
@section('title', 'My Card — KalakarBharat')
@section('page-title', 'My Card')

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px">
        @foreach($errors->all() as $error)
            <p style="margin:0">{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="card" style="max-width:640px">
    <div class="card-header">
        <h3 class="card-title">Creator Profile</h3>
    </div>

    <form method="POST" action="{{ route('creator.profile.update') }}" enctype="multipart/form-data">
        @csrf

        {{-- Avatar Section --}}
        <div style="display:flex;align-items:center;gap:20px;margin-bottom:28px">
            <div id="avatarPreview" style="width:80px;height:80px;border-radius:18px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,{{ $user->avatar_color_1 }},{{ $user->avatar_color_2 }});display:grid;place-items:center;position:relative;cursor:pointer" onclick="document.getElementById('avatarInput').click()">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    <span style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff">{{ $user->getAvatarInitial() }}</span>
                @endif
                <div style="position:absolute;inset:0;background:rgba(0,0,0,0.4);display:grid;place-items:center;opacity:0;transition:opacity 0.2s" id="avatarOverlay">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                </div>
            </div>
            <div>
                <p style="font-weight:600;font-size:0.9rem;margin-bottom:4px">Profile Photo</p>
                <p style="font-size:0.78rem;color:var(--ink-soft);margin-bottom:8px">JPG, PNG or WebP. Max 2MB.</p>
                <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none" onchange="previewAvatar(this)">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('avatarInput').click()">Upload Photo</button>
                @if($user->avatar)
                    <button type="button" class="btn btn-ghost btn-sm" style="color:var(--danger)" onclick="document.getElementById('removeAvatar').value='1';document.getElementById('avatarPreview').innerHTML='<span style=&quot;font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff&quot;>{{ $user->getAvatarInitial() }}</span>'">Remove</button>
                @endif
            </div>
            <input type="hidden" name="remove_avatar" id="removeAvatar" value="0">
        </div>

        {{-- Name --}}
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        {{-- Craft --}}
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Craft</label>
            <select name="craft" style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
                <option value="">Select your craft...</option>
                @foreach(['illustration', 'animation', 'uiux', 'writing', 'brand', 'photo', 'audio', 'social'] as $craft)
                    <option value="{{ $craft }}" {{ old('craft', $user->craft) === $craft ? 'selected' : '' }}>{{ ucfirst($craft) }}</option>
                @endforeach
            </select>
        </div>

        {{-- Location --}}
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Location</label>
            <input type="text" name="location" value="{{ old('location', $user->location) }}" placeholder="e.g. Mumbai, India"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        {{-- Bio --}}
        <div style="margin-bottom:24px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Bio</label>
            <textarea name="bio" rows="4" placeholder="Tell startups about your craft and experience..."
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem;font-family:inherit;resize:vertical">{{ old('bio', $user->bio) }}</textarea>
            <p style="font-size:0.72rem;color:var(--ink-soft);margin-top:4px">{{ strlen($user->bio ?? '') }}/1000 characters</p>
        </div>

        {{-- Level & Stats (read-only) --}}
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:24px;padding:16px;background:var(--paper);border-radius:12px">
            <div style="text-align:center">
                <p style="font-family:var(--font-display);font-weight:800;font-size:1.2rem;color:var(--pink)">LV {{ $user->level }}</p>
                <p style="font-size:0.72rem;color:var(--ink-soft)">Level</p>
            </div>
            <div style="text-align:center">
                <p style="font-family:var(--font-display);font-weight:800;font-size:1.2rem;color:var(--violet)">{{ $user->kaam_count }}</p>
                <p style="font-size:0.72rem;color:var(--ink-soft)">Kaam</p>
            </div>
            <div style="text-align:center">
                <p style="font-family:var(--font-display);font-weight:800;font-size:1.2rem;color:var(--warning)">{{ $user->rating }}★</p>
                <p style="font-size:0.72rem;color:var(--ink-soft)">Rating</p>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">
            Save Profile →
        </button>
    </form>
</div>

<style>
    #avatarPreview:hover #avatarOverlay { opacity: 1; }
</style>

<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').innerHTML =
                '<img src="' + e.target.result + '" alt="Avatar" style="width:100%;height:100%;object-fit:cover">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
