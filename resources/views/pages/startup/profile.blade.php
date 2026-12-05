@extends('layouts.dashboard')
@section('title', 'Company Profile — KalakarBharat')
@section('page-title', 'Company Profile')

@section('content')
@if(session('success'))
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px">
        @foreach($errors->all() as $error)<p style="margin:0">{{ $error }}</p>@endforeach
    </div>
@endif

<div class="card" style="max-width:640px">
    <div class="card-header"><h3 class="card-title">Brand Details</h3></div>

    <form method="POST" action="{{ route('brand.profile.update') }}" enctype="multipart/form-data">
        @csrf

        <div style="display:flex;align-items:center;gap:20px;margin-bottom:28px">
            <div style="width:80px;height:80px;border-radius:18px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,{{ $user->avatar_color_1 }},{{ $user->avatar_color_2 }});display:grid;place-items:center">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    <span style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff">{{ $user->getAvatarInitial() }}</span>
                @endif
            </div>
            <div>
                <p style="font-weight:600;font-size:0.9rem;margin-bottom:4px">Company Logo</p>
                <p style="font-size:0.78rem;color:var(--ink-soft);margin-bottom:8px">JPG, PNG or WebP. Max 2MB.</p>
                <input type="file" name="avatar" accept="image/*" style="font-size:0.78rem">
                @if($user->avatar)
                    <label style="display:flex;align-items:center;gap:6px;font-size:0.75rem;color:var(--ink-soft);margin-top:8px">
                        <input type="checkbox" name="remove_avatar" value="1"> Remove current logo
                    </label>
                @endif
            </div>
        </div>

        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Your Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Company Name</label>
            <input type="text" name="company_name" value="{{ old('company_name', $user->company_name) }}" placeholder="e.g. FinLeap"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Company Stage</label>
            @php $stage = old('company_stage', $user->company_stage); @endphp
            <select name="company_stage" style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
                <option value="">Select stage...</option>
                @foreach(['idea' => 'Idea', 'bootstrapped' => 'Bootstrapped', 'seed' => 'Seed', 'series-a' => 'Series A', 'series-b' => 'Series B+', 'agency' => 'Agency'] as $value => $label)
                    <option value="{{ $value }}" {{ $stage === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
                @if($stage && ! in_array($stage, ['idea', 'bootstrapped', 'seed', 'series-a', 'series-b', 'agency']))
                    <option value="{{ $stage }}" selected>{{ ucfirst($stage) }}</option>
                @endif
            </select>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="9876543210" maxlength="10" inputmode="numeric" pattern="[6-9][0-9]{9}"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
            </div>
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Pincode</label>
                <input type="text" name="pincode" value="{{ old('pincode', $user->pincode) }}" placeholder="400001" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
            </div>
        </div>

        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Location</label>
            <input type="text" name="location" value="{{ old('location', $user->location) }}" placeholder="e.g. Bengaluru, India"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        <div style="margin-bottom:24px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">About the Company</label>
            <textarea name="bio" rows="4" maxlength="1000" placeholder="What does your startup build? What kind of creative work do you hire for?"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem;font-family:inherit;resize:vertical">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div style="margin-bottom:24px;padding:16px;background:var(--paper);border-radius:12px">
            <p style="font-weight:600;font-size:0.85rem;margin:0 0 12px">Social &amp; Company Links</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                @foreach([
                    'website' => 'Website',
                    'instagram' => 'Instagram',
                    'twitter' => 'X / Twitter',
                    'linkedin' => 'LinkedIn',
                    'youtube' => 'YouTube',
                    'facebook' => 'Facebook',
                    'tiktok' => 'TikTok',
                    'behance' => 'Behance',
                    'dribbble' => 'Dribbble',
                    'github' => 'GitHub',
                ] as $field => $label)
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:4px">{{ $label }}</label>
                        <input type="url" name="{{ $field }}" value="{{ old($field, $user->{$field}) }}" placeholder="https://..."
                            style="width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.85rem">
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">Save Profile →</button>
    </form>
</div>

<div class="card" style="margin-top:22px">
    <div class="card-header"><h3 class="card-title">Account &amp; data</h3></div>
    <div style="display:grid;gap:14px">
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center">
            <div>
                <strong style="font-size:0.9rem">Download your data</strong>
                <p style="margin:2px 0 0;font-size:0.78rem;color:var(--ink-soft)">Profile, kaam posted, payments, reviews and withdrawals as JSON.</p>
            </div>
            <a href="{{ route('account.export') }}" class="btn btn-outline btn-sm" style="text-decoration:none">Download JSON</a>
        </div>

        <div style="border-top:1px solid var(--line);padding-top:14px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center">
            <div>
                <strong style="font-size:0.9rem">Close my account</strong>
                <p style="margin:2px 0 0;font-size:0.78rem;color:var(--ink-soft)">Your profile is removed and you cannot log in. Payment records stay for accounting.</p>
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
