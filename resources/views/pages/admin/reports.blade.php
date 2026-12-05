@extends('layouts.dashboard')
@section('title', 'Reports — KalakarBharat')
@section('page-title', 'Reports')

@section('head')
<style>
    .rp-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 18px; }
    .rp-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 14px 16px; }
    .rp-value { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; line-height: 1.1; }
    .rp-label { font-size: 0.72rem; color: var(--ink-soft); margin-top: 3px; }
    .rp-note { font-size: 0.68rem; color: var(--ink-soft); margin-top: 5px; }

    .rp-flow { padding: 4px 0 10px; }
    .rp-flow .bar-row { grid-template-columns: 180px minmax(0, 1fr) 110px; padding: 10px 20px; }
    .rp-flow .bar-row > span:first-child { white-space: nowrap; font-size: 0.84rem; color: var(--ink-soft); }
    .rp-flow .bar-row > span:last-child { text-align: right; font-variant-numeric: tabular-nums; }
    .rp-bar { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin-bottom: 18px; }
    .rp-search { flex: 1; min-width: 210px; padding: 10px 14px; border-radius: 10px; border: 1.5px solid var(--line); background: var(--paper-2); font-size: 0.86rem; }
    .rp-pills { display: flex; gap: 6px; flex-wrap: wrap; }
    .rp-pill { padding: 7px 14px; border-radius: 999px; border: 1px solid var(--line); background: var(--paper); font-size: 0.8rem; font-weight: 600; color: var(--ink-soft); cursor: pointer; }
    .rp-pill:hover { color: var(--ink); }
    .rp-pill.active { background: var(--ink); color: var(--paper); border-color: var(--ink); }

    .rp-table-wrap { overflow-x: auto; }
    .rp-table { width: 100%; min-width: 720px; border-collapse: collapse; font-size: 0.82rem; }
    .rp-table th { text-align: left; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-soft); padding: 10px; border-bottom: 1px solid var(--line); white-space: nowrap; }
    .rp-table th.num, .rp-table td.num { text-align: right; }
    .rp-table td { padding: 12px 10px; border-bottom: 1px solid var(--line); vertical-align: middle; }
    .rp-table tr:last-child td { border-bottom: 0; }
    .rp-table tbody tr:hover { background: var(--paper-2); }

    .rp-person { display: flex; align-items: center; gap: 10px; min-width: 180px; }
    .rp-avatar, .rp-initial { width: 32px; height: 32px; border-radius: 9px; flex-shrink: 0; }
    .rp-avatar { object-fit: cover; }
    .rp-initial { display: grid; place-items: center; color: #fff; font-weight: 700; font-size: 0.78rem; }
    .rp-name { font-weight: 600; color: var(--violet); text-decoration: none; }
    .rp-mail { font-size: 0.72rem; color: var(--ink-soft); }
    .rp-count { font-size: 0.78rem; color: var(--ink-soft); }
    .rp-open { font-size: 0.78rem; font-weight: 600; color: var(--violet); text-decoration: none; white-space: nowrap; }

    @media (max-width: 980px) { .rp-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
</style>
@endsection

@section('content')
@php
    $s = $stats;
    $rupees = fn ($n) => '₹' . number_format((float) $n);
    $flowMax = max(1, (float) $s['escrow'], (float) $s['released'], (float) $s['withdrawals_paid']);
@endphp

<div class="page-head">
    <div>
        <h2>Platform report</h2>
        <p>
            {{ number_format($s['users']) }} people, {{ number_format($s['campaigns']) }} kaam,
            {{ $rupees($s['fees']) }} earned in platform fees.
        </p>
    </div>
    <a href="{{ route('admin.payouts') }}" class="btn btn-outline">Open payouts</a>
</div>

<div class="rp-tiles">
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--violet)">{{ number_format($s['users']) }}</div>
        <div class="rp-label">People</div>
        <div class="rp-note">{{ $s['creators'] }} creators · {{ $s['brands'] }} startups · {{ $s['admins'] }} admins</div>
    </div>
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--pink)">{{ number_format($s['campaigns']) }}</div>
        <div class="rp-label">Kaam posted</div>
        <div class="rp-note">{{ $s['campaigns_open'] }} open · {{ $s['campaigns_progress'] }} in progress · {{ $s['campaigns_completed'] }} done</div>
    </div>
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--success)">{{ $rupees($s['fees']) }}</div>
        <div class="rp-label">Platform fees earned</div>
        <div class="rp-note">On released payments only</div>
    </div>
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--success)">{{ $rupees($s['released']) }}</div>
        <div class="rp-label">Released to creators</div>
        <div class="rp-note">Net of platform fees</div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div>
            <h3>Where the money is</h3>
            <p class="muted small" style="margin:2px 0 0">
                {{ $s['awaiting_release_count'] }} payment(s) waiting for release ·
                {{ $s['withdrawals_pending_count'] }} withdrawal(s) in progress ·
                {{ $rupees($s['wallet_unclaimed']) }} left in creator wallets
            </p>
        </div>
    </div>

    <div class="rp-flow">
        <div class="bar-row">
            <span>Held in escrow</span>
            <div class="progress"><span style="width:{{ min($s['escrow'] / $flowMax * 100, 100) }}%"></span></div>
            <span style="font-weight:600">{{ $rupees($s['escrow']) }}</span>
        </div>
        <div class="bar-row">
            <span>Released to creators</span>
            <div class="progress"><span style="width:{{ min($s['released'] / $flowMax * 100, 100) }}%"></span></div>
            <span style="font-weight:600">{{ $rupees($s['released']) }}</span>
        </div>
        <div class="bar-row">
            <span>Withdrawn by creators</span>
            <div class="progress"><span style="width:{{ min($s['withdrawals_paid'] / $flowMax * 100, 100) }}%"></span></div>
            <span style="font-weight:600">{{ $rupees($s['withdrawals_paid']) }}</span>
        </div>
    </div>
</div>

<div class="panel" id="people">
    <div class="panel-head" style="flex-direction:column;align-items:stretch;gap:12px">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h3>People</h3>
                <p class="muted small" style="margin:2px 0 0">Work and money per person — open a name for the full dossier.</p>
            </div>
            <span class="rp-count" id="rpCount">{{ $perUser->count() }} shown</span>
        </div>

        <div class="rp-bar" style="margin-bottom:0">
            <input type="search" id="rpSearch" class="rp-search" placeholder="Search name, email, craft or company…" aria-label="Search people">
            <div class="rp-pills" id="rpPills">
                <button type="button" class="rp-pill active" data-role="all">All</button>
                <button type="button" class="rp-pill" data-role="creator">Creators</button>
                <button type="button" class="rp-pill" data-role="brand">Startups</button>
                <button type="button" class="rp-pill" data-role="admin">Admins</button>
            </div>
        </div>
    </div>

    <div class="rp-table-wrap">
        <table class="rp-table">
            <thead>
                <tr>
                    <th>Person</th>
                    <th>Role</th>
                    <th class="num">Work</th>
                    <th class="num">Released</th>
                    <th class="num">In escrow</th>
                    <th class="num">Withdrawal pending</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="rpBody">
            @forelse($perUser as $u)
                @php
                    $haystack = strtolower(trim($u['name'] . ' ' . $u['email'] . ' ' . $u['role'] . ' ' . ($u['craft'] ?? '') . ' ' . ($u['company'] ?? '')));
                    $work = match ($u['role']) {
                        'creator' => $u['secured'] . ' kaam secured',
                        'brand' => $u['campaignsPosted'] . ' posted · ' . $u['campaignsFunded'] . ' funded',
                        default => '—',
                    };
                @endphp
                <tr data-role="{{ $u['role'] }}" data-search="{{ $haystack }}">
                    <td>
                        <div class="rp-person">
                            @if($u['avatar'])
                                <img src="{{ asset('storage/' . $u['avatar']) }}" alt="" class="rp-avatar">
                            @else
                                <span class="rp-initial" style="background:linear-gradient(135deg,{{ $u['avatarColor1'] }},{{ $u['avatarColor2'] }})">{{ mb_substr($u['name'], 0, 1) }}</span>
                            @endif
                            <div>
                                <a href="{{ route('admin.reports.user', $u['id']) }}" class="rp-name">{{ $u['name'] }}</a>
                                <div class="rp-mail">{{ $u['email'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-{{ $u['role'] === 'admin' ? 'danger' : ($u['role'] === 'brand' ? 'pink' : 'violet') }}">{{ ucfirst($u['role']) }}</span>
                        @if($u['adminRole'])
                            <div style="font-size:0.7rem;color:var(--ink-soft);margin-top:3px">{{ $u['adminRole'] }}</div>
                        @endif
                    </td>
                    <td class="num" style="color:var(--ink-soft)">{{ $work }}</td>
                    <td class="num" style="font-weight:600;color:var(--success)">{{ $rupees($u['earnedReleased']) }}</td>
                    <td class="num" style="color:var(--violet)">{{ $rupees($u['earnedEscrow']) }}</td>
                    <td class="num" style="color:var(--warning)">{{ $rupees($u['payoutPending']) }}</td>
                    <td class="num">
                        <a href="{{ route('admin.reports.user', $u['id']) }}" class="rp-open">Open →</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:32px">No people yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <p class="muted small" id="rpEmpty" style="padding:16px 12px 0;margin:0" hidden>No person matches that search.</p>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        var input = document.getElementById('rpSearch');
        var body = document.getElementById('rpBody');
        var count = document.getElementById('rpCount');
        var empty = document.getElementById('rpEmpty');
        var pills = document.getElementById('rpPills');
        if (!input || !body) return;

        var rows = Array.prototype.slice.call(body.querySelectorAll('tr[data-role]'));
        var role = 'all';

        function apply() {
            var term = input.value.trim().toLowerCase();
            var shown = 0;

            rows.forEach(function (row) {
                var matchesTerm = term === '' || (row.getAttribute('data-search') || '').indexOf(term) !== -1;
                var matchesRole = role === 'all' || row.getAttribute('data-role') === role;
                var visible = matchesTerm && matchesRole;
                row.hidden = !visible;
                if (visible) shown++;
            });

            if (count) count.textContent = shown + ' shown';
            if (empty) empty.hidden = shown !== 0 || rows.length === 0;
        }

        input.addEventListener('input', apply);

        if (pills) {
            pills.addEventListener('click', function (event) {
                var button = event.target.closest('.rp-pill');
                if (!button) return;
                role = button.getAttribute('data-role');
                Array.prototype.forEach.call(pills.querySelectorAll('.rp-pill'), function (pill) {
                    pill.classList.toggle('active', pill === button);
                });
                apply();
            });
        }
    })();
</script>
@endsection
