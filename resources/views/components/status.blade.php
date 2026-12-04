@props(['value'])
@php
    $color = match(strtolower((string) $value)) {
        'open', 'accepted', 'approved', 'released', 'active', 'completed', 'paid' => 'green',
        'pending', 'revision', 'escrow' => 'amber',
        'rejected', 'suspended', 'closed', 'cancelled', 'failed' => 'red',
        'in-progress', 'submitted' => 'blue',
        'admin', 'brand', 'creator' => 'accent',
        default => '',
    };
@endphp
<span {{ $attributes->merge(['class' => 'badge' . ($color ? " badge-{$color}" : '')]) }}>{{ str_replace('-', ' ', $value) }}</span>
