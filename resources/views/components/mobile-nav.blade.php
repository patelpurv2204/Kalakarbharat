@php
    $user = Auth::user();
    if ($user->isCreator()) {
        $tabs = [
            ['Home',   'creator.dashboard',    'home'],
            ['Browse', 'campaigns.index',      'box', ['campaigns.show']],
            ['Applied','creator.applications', 'file'],
            ['Chat',   'messages',             'chat'],
        ];
    } elseif ($user->isBrand()) {
        $tabs = [
            ['Home',      'brand.dashboard', 'home'],
            ['Campaigns', 'brand.campaigns', 'box', ['campaigns.show', 'campaigns.index']],
            ['Post',      'brand.post',      'plus'],
            ['Chat',      'messages',        'chat'],
        ];
    } else {
        $tabs = [
            ['Home',    'admin.dashboard', 'home'],
            ['Users',   'admin.users',     'users'],
            ['Reports', 'admin.reports',   'chart'],
            ['Support', 'messages',        'chat'],
        ];
    }
@endphp

<nav class="bottom-nav">
    @foreach($tabs as $tab)
        <a href="{{ route($tab[1]) }}" class="{{ request()->routeIs($tab[1], ...($tab[3] ?? [])) ? 'active' : '' }}">
            <x-icon :name="$tab[2]" /><span>{{ $tab[0] }}</span>
        </a>
    @endforeach
</nav>
