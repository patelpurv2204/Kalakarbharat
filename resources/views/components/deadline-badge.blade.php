@props(['campaign'])

@php
    $state = $campaign->deadlineState();
    $colors = [
        'overdue' => ['#ef4444', 'rgba(239,68,68,0.1)'],
        'due-soon' => ['#d97706', 'rgba(245,158,11,0.12)'],
        'on-track' => ['#16a34a', 'rgba(34,197,94,0.1)'],
        'closed' => ['#6b7280', 'rgba(107,114,128,0.1)'],
        'none' => ['#6b7280', 'rgba(107,114,128,0.1)'],
    ];
    [$color, $bg] = $colors[$state] ?? $colors['none'];
@endphp

@if($campaign->deadline)
    <span title="Project deadline: {{ $campaign->deadline->format('M d, Y') }}"
          style="display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:8px;font-size:0.72rem;font-weight:700;color:{{ $color }};background:{{ $bg }};white-space:nowrap">
        🗓 {{ $campaign->deadlineLabel() }}
    </span>
@endif
