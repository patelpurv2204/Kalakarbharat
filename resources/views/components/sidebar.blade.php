@php
    $user = Auth::user();
    $currentRoute = request()->route()->getName();
@endphp

<aside class="sidebar">
    {{-- Logo --}}
    <div class="sidebar-logo">
        @if($user->isCreator())
            <span class="logo-mark">K</span>
            <span>Kalakar<em>Bharat</em></span>
        @elseif($user->isBrand())
            <span class="logo-mark" style="background:var(--pink)">{{ substr($user->name, 0, 1) }}</span>
            <span>{{ strtok($user->name, ' ') }}<em>{{ strtok($user->name, ' ') ? '' : '' }}</em></span>
        @else
            <span class="logo-mark" style="background:var(--danger)">⚡</span>
            <span>Kalakar<em>Admin</em></span>
        @endif
    </div>

    {{-- Creator Sidebar --}}
    @if($user->isCreator())
        <div class="sidebar-section">
            <p class="sidebar-label">Dashboard</p>
            <a href="{{ route('creator.dashboard') }}" class="sidebar-link {{ $currentRoute === 'creator.dashboard' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Overview
            </a>
            <a href="{{ route('creator.profile') }}" class="sidebar-link {{ $currentRoute === 'creator.profile' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>My Card
            </a>
            <a href="{{ route('campaigns.index') }}" class="sidebar-link {{ $currentRoute === 'campaigns.index' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>Browse Kaam
            </a>
            <a href="{{ route('creator.applications') }}" class="sidebar-link {{ $currentRoute === 'creator.applications' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>My Applications
            </a>
            <a href="{{ route('creator.projects') }}" class="sidebar-link {{ $currentRoute === 'creator.projects' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>Projects
            </a>
        </div>
        <div class="sidebar-section">
            <p class="sidebar-label">Finance</p>
            <a href="{{ route('payments') }}" class="sidebar-link {{ $currentRoute === 'payments' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>Payments
            </a>
        </div>
    @endif

    {{-- Brand Sidebar --}}
    @if($user->isBrand())
        <div class="sidebar-section">
            <p class="sidebar-label">Startup</p>
            <a href="{{ route('brand.dashboard') }}" class="sidebar-link {{ $currentRoute === 'brand.dashboard' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Overview
            </a>
            <a href="{{ route('brand.discover') }}" class="sidebar-link {{ $currentRoute === 'brand.discover' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Discover Creators
            </a>
            <a href="{{ route('brand.campaigns') }}" class="sidebar-link {{ $currentRoute === 'brand.campaigns' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>My Campaigns
            </a>
            <a href="{{ route('brand.post') }}" class="sidebar-link {{ $currentRoute === 'brand.post' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>Post Kaam
            </a>
        </div>
    @endif

    {{-- Admin Sidebar --}}
    @if($user->isAdmin())
        <div class="sidebar-section">
            <p class="sidebar-label">Admin</p>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ $currentRoute === 'admin.dashboard' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>Overview
            </a>
            <a href="{{ route('admin.users') }}" class="sidebar-link {{ $currentRoute === 'admin.users' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>Manage Users
            </a>
            <a href="{{ route('admin.reports') }}" class="sidebar-link {{ $currentRoute === 'admin.reports' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>Reports
            </a>
            <a href="{{ route('payments') }}" class="sidebar-link {{ $currentRoute === 'payments' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>Payments
            </a>
        </div>
    @endif

    {{-- Communication (all roles) --}}
    <div class="sidebar-section">
        <p class="sidebar-label">Communication</p>
        <a href="{{ route('messages') }}" class="sidebar-link {{ $currentRoute === 'messages' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>{{ $user->isAdmin() ? 'Support' : 'Messages' }}
        </a>
    </div>

    {{-- User Info --}}
    <div class="sidebar-user">
        <div style="width:36px;height:36px;border-radius:10px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,{{ $user->avatar_color_1 }},{{ $user->avatar_color_2 }})">
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover">
            @else
                <div style="width:100%;height:100%;display:grid;place-items:center;color:#fff;font-weight:700;font-family:var(--font-display);font-size:0.9rem">{{ $user->getAvatarInitial() }}</div>
            @endif
        </div>
        <div class="sidebar-user-info">
            <div class="sidebar-user-name">{{ $user->name }}</div>
            <div class="sidebar-user-role">
                @if($user->isCreator())
                    LV {{ $user->level }} · {{ ucfirst($user->craft ?? 'Multi-craft') }}
                @elseif($user->isBrand())
                    Startup · {{ ucfirst($user->company_stage ?? 'Brand') }}
                @else
                    Super Admin
                @endif
            </div>
        </div>
    </div>

    {{-- Logout --}}
    <div style="padding:0 12px 12px">
        <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="sidebar-link" style="width:100%;color:rgba(255,255,255,0.5);cursor:pointer;background:none;border:none;text-align:left;font:inherit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Logout
            </button>
        </form>
    </div>
</aside>
