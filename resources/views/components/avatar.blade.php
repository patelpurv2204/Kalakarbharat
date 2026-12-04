@props(['user' => null, 'size' => 'md'])
@php
    $bg = $user && $user->avatar_color_1
        ? "background:linear-gradient(135deg,{$user->avatar_color_1},{$user->avatar_color_2})"
        : '';
@endphp
<div {{ $attributes->merge(['class' => "avatar avatar-{$size}"]) }} style="{{ $bg }}">
    @if($user && $user->avatar)
        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}">
    @else
        {{ $user ? $user->getAvatarInitial() : '?' }}
    @endif
</div>
