@extends('layouts.guest')
@section('title', 'Crafts — KalakarBharat')
@section('content')
<div class="section" style="text-align:center">
    <h1 style="font-family:var(--font-display);font-weight:800;font-size:clamp(2rem,4vw,3rem);margin-bottom:20px">Creator Crafts 🎨</h1>
    <p style="color:var(--ink-soft);max-width:52ch;margin:0 auto 40px">Browse creators by craft — each one pre-vetted and ready for real kaam.</p>
</div>
<div class="section" style="padding-top:0">
    <div class="grid-3" style="text-align:center">
        @foreach(['🎨 Illustration' => 'Logos, characters, editorial art', '🎬 Animation' => 'Motion graphics, explainers, VFX', '✏️ Writing' => 'Copy, blogs, scripts, UX writing', '📱 UI/UX' => 'App design, web design, prototyping', '📸 Photo' => 'Product, portrait, lifestyle', '📐 Brand Design' => 'Identity, guidelines, visual systems'] as $name => $desc)
        <div class="card" style="padding:28px;cursor:pointer"><div style="font-size:2rem;margin-bottom:10px">{{ Str::before($name, ' ') }}</div><h3 style="font-family:var(--font-display);font-weight:700;margin-bottom:6px">{{ Str::after($name, ' ') }}</h3><p style="color:var(--ink-soft);font-size:0.85rem">{{ $desc }}</p></div>
        @endforeach
    </div>
</div>
@endsection