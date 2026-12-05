@extends('layouts.dashboard')
@section('title', 'My Card — KalakarBharat')
@section('page-title', 'My Card')

@section('content')
<div class="container-narrow">
    <div class="page-head">
        <div>
            <h2>My card</h2>
            <p>This is what startups see when they find you.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('creator.profile.update') }}" enctype="multipart/form-data" class="form">
                @csrf

                <div class="avatar-edit">
                    <div id="avatarPreview"><x-avatar :user="$user" size="xl" /></div>
                    <div>
                        <div style="font-weight:600">Profile photo</div>
                        <div class="muted small">JPG, PNG or WebP. Max 2MB.</div>
                        <div class="actions">
                            <input type="file" name="avatar" id="avatarInput" accept="image/*" hidden onchange="previewAvatar(this)">
                            <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('avatarInput').click()">Upload photo</button>
                            @if($user->avatar)
                                <button type="button" class="btn btn-outline btn-sm btn-danger-text" onclick="removeAvatar()">Remove</button>
                            @endif
                        </div>
                    </div>
                    <input type="hidden" name="remove_avatar" id="removeAvatar" value="0">
                </div>

                <div class="field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="craft">Craft</label>
                        <select id="craft" name="craft">
                            <option value="">Select your craft…</option>
                            @foreach(['illustration', 'animation', 'uiux', 'writing', 'brand', 'photo', 'audio', 'social'] as $craft)
                                <option value="{{ $craft }}" @selected(old('craft', $user->craft) === $craft)>{{ ucfirst($craft) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" value="{{ old('location', $user->location) }}" placeholder="e.g. Mumbai, India">
                    </div>
                </div>

                <div class="field">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" rows="4" maxlength="1000" placeholder="Tell startups about your craft and experience…">{{ old('bio', $user->bio) }}</textarea>
                    <div class="hint">Up to 1000 characters.</div>
                </div>

                <div class="mini-stats">
                    <div><strong>LV {{ $user->level }}</strong><span>Level</span></div>
                    <div><strong>{{ $user->kaam_count }}</strong><span>Kaam</span></div>
                    <div><strong>{{ $user->rating }} ★</strong><span>Rating</span></div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Save profile</button>
            </form>
        </div>
    </div>
</div>

<div class="panel" style="margin-top:22px">
    <div class="panel-head"><h3>Account &amp; data</h3></div>
    <div class="panel-body" style="display:grid;gap:14px">
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center">
            <div>
                <strong style="font-size:0.9rem">Download your data</strong>
                <p class="muted small" style="margin:2px 0 0">Profile, applications, payments, reviews and withdrawals as JSON.</p>
            </div>
            <a href="{{ route('account.export') }}" class="btn btn-outline btn-sm" style="text-decoration:none">Download JSON</a>
        </div>

        <div style="border-top:1px solid var(--line);padding-top:14px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center">
            <div>
                <strong style="font-size:0.9rem">Close my account</strong>
                <p class="muted small" style="margin:2px 0 0">Your profile is removed and you cannot log in. Payment records stay for accounting.</p>
            </div>
            <form method="POST" action="{{ route('account.destroy') }}" onsubmit="return confirm('Close your account permanently?')" style="display:flex;gap:8px;flex-wrap:wrap">
                @csrf
                @method('DELETE')
                <input type="password" name="password" required placeholder="Your password" autocomplete="current-password"
                    style="padding:9px 12px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.82rem">
                <button type="submit" class="btn btn-outline btn-sm" style="color:var(--danger)">Close account</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewAvatar(input) {
    if (!input.files || !input.files[0]) return;
    var reader = new FileReader();
    reader.onload = function (e) {
        var box = document.querySelector('#avatarPreview .avatar');
        box.innerHTML = '';
        var img = document.createElement('img');
        img.src = e.target.result;
        img.alt = 'Avatar preview';
        box.appendChild(img);
    };
    reader.readAsDataURL(input.files[0]);
    document.getElementById('removeAvatar').value = '0';
}
function removeAvatar() {
    document.getElementById('removeAvatar').value = '1';
    document.getElementById('avatarInput').value = '';
    document.querySelector('#avatarPreview .avatar').textContent = @json($user->getAvatarInitial());
}
</script>
@endsection
