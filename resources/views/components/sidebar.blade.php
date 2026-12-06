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
            ['Withdrawals',     'creator.payouts',      'card'],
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
        // Every admin page the super admin ticked for this admin, in nav order.
        $adminNav = [
            ['Overview',          'admin.dashboard',       'home',     'dashboard',       []],
            ['Manage Users',      'admin.users',           'users',    'users',           []],
            ['Categories',        'admin.categories',      'file',     'categories',      []],
            ['Campaigns',         'campaigns.index',       'box',      null,              ['campaigns.show']],
            ['Reports',           'admin.reports',         'chart',    'reports',         []],
            ['KYC Review',        'admin.kyc',             'user',     'kyc',             []],
            ['Payouts',           'admin.payouts',         'card',     'payouts',         []],
            ['Payments',          'payments',              'card',     null,              []],
            ['Platform Settings', 'admin.settings',        'cog',      'settings',        []],

        ];

        $links = [];

        foreach ($adminNav as [$label, $routeName, $icon, $permission, $extraRoutes]) {
            if ($permission === null || $user->canAdmin($permission)) {
                $links[] = [$label, $routeName, $icon, $extraRoutes];
            }
        }

        $roleLabel = $user->adminRoleLabel();
    }

    // Unread messages across every thread, shown on the Messages link.
    $unreadMessages = $user->id
        ? \App\Models\Message::query()
            ->where('is_read', false)
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation.participants', fn ($query) => $query->where('users.id', $user->id))
            ->count()
        : 0;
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
                @if($link[1] === 'messages' && $unreadMessages > 0)
                    <span class="nav-count" title="{{ $unreadMessages }} unread">{{ $unreadMessages > 99 ? '99+' : $unreadMessages }}</span>
                @endif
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
