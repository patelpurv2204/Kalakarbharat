@extends('layouts.guest')
@section('title', 'Stories — KalakarBharat')
@section('content')
<div class="section" style="text-align:center">
    <h1 style="font-family:var(--font-display);font-weight:800;font-size:clamp(2rem,4vw,3rem);margin-bottom:20px">Creator Stories 📖</h1>
    <p style="color:var(--ink-soft);max-width:52ch;margin:0 auto 40px">Real creators, real kaam, real payments. Here's what's happening on KalakarBharat.</p>
</div>
<div class="section" style="padding-top:0">
    <div class="grid-2">
        @foreach([
            ['Ritu D.', 'Illustrator · Mumbai', 'From 0 to ₹2.85L in 6 months', 'I joined KalakarBharat as a student. Now I have 42 completed kaam and I make more than most full-time designers.'],
            ['Anmol S.', 'Animator · Delhi', 'Landed my dream startup gig', 'I was doing random freelance work. KalakarBharat connected me with FinLeap for a brand animation — my biggest project yet.'],
            ['Kavya N.', 'Brand Designer · Kochi', 'LV 15 — highest rated on platform', 'The escrow system changed everything. No more chasing invoices. Clients trust the platform, and I trust the payments.'],
        ] as [$name, $role, $headline, $quote])
        <div class="card" style="padding:28px">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                <div class="avatar avatar-placeholder" style="width:48px;height:48px;border-radius:14px;font-size:0.9rem;background:linear-gradient(135deg,var(--violet),var(--pink))">{{ $name[0] }}</div>
                <div><p style="font-weight:700">{{ $name }}</p><p style="font-size:0.78rem;color:var(--ink-soft)">{{ $role }}</p></div>
            </div>
            <h3 style="font-family:var(--font-display);font-weight:700;font-size:1.05rem;margin-bottom:8px">{{ $headline }}</h3>
            <p style="color:var(--ink-soft);font-size:0.9rem;line-height:1.6">"{{ $quote }}"</p>
        </div>
        @endforeach
    </div>
</div>
@endsection