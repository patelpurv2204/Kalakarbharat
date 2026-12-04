@php
    $user = Auth::user();

    // [label, route name, icon, extra routes that also mark it active]
    if ($user->isCreator()) {
        $links = [
            ['Overview',        'creator.dashboard',    'home'],
            ['My Card',         'creator.profile',      'user'],
            ['Browse Kaam',     'campaigns.index',      'box',  ['campaigns.show']],
            ['My Applications', 'creator.applications', 'file'],
            ['Projects',        'creator.projects',     'activity'],
            ['Payments',        'payments',             'card'],
            ['Messages',        'messages',             'chat'],
        ];
        $roleLabel = 'Creator · LV ' . $user->level;
    } elseif ($user->isBrand()) {
        $links = [
            ['Overview',          'brand.dashboard', 'home'],
            ['Discover Creators', 'brand.discover',  'users'],
            ['My Campaigns',      'brand.campaigns', 'box', ['campaigns.show', 'campaigns.index']],
            ['Post Kaam',         'brand.post',      'plus'],
            ['Payments',          'payments',        'card'],
            ['Messages',          'messages',        'chat'],
        ];
        $roleLabel = 'Startup';
    } else {
        $links = [
            ['Overview',     'admin.dashboard', 'home'],
            ['Manage Users', 'admin.users',     'users'],
            ['Campaigns',    'campaigns.index', 'box', ['campaigns.show']],
            ['Reports',      'admin.reports',   'chart'],
            ['Payments',     'payments',        'card'],
            ['Support',      'messages',        'chat'],
        ];
        $roleLabel = 'Admin';
    }
@endphp

<aside class="sidebar">
    <a href="{{ route('home') }}" class="brand">
        <span class="brand-mark">K</span>
        <span>KalakarBharat</span>
    </a>

    <nav class="nav">
        @foreach($links as $link)
            <a href="{{ route($link[1]) }}" class="nav-link {{ request()->routeIs($link[1], ...($link[3] ?? [])) ? 'active' : '' }}">
                <x-icon :name="$link[2]" />{{ $link[0] }}
            </a>
        @endforeach
    </nav>

    <div class="sidebar-footer">
        <div class="user-chip">
            <x-avatar :user="$user" size="sm" />
            <div style="min-width:0">
                <div class="user-chip-name">{{ $user->name }}</div>
                <div class="user-chip-role">{{ $roleLabel }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link"><x-icon name="logout" />Log out</button>
        </form>
    </div>
</aside>
