@extends('layouts.guest')
@section('title', 'How it works — KalakarBharat')
@section('content')
<div class="section" style="text-align:center">
    <p style="font-family:var(--font-mono);font-size:0.78rem;font-weight:700;color:var(--violet);margin-bottom:18px">✨ simple as 1-2-3</p>
    <h1 style="font-family:var(--font-display);font-weight:800;font-size:clamp(2rem,4vw,3rem);margin-bottom:20px">How KalakarBharat works</h1>
</div>
<div class="section" style="padding-top:0">
    <div class="how-steps">
        <div class="how-card"><div class="how-num">01</div><h3>Build your card</h3><p>Showcase your craft, portfolio, and rates. Takes 5 minutes.</p></div>
        <div class="how-card"><div class="how-num">02</div><h3>Get discovered</h3><p>Startups browse by craft, level, and location. No cold emails.</p></div>
        <div class="how-card"><div class="how-num">03</div><h3>Apply for kaam</h3><p>Found a match? Apply with your rate. Startups accept within 48h.</p></div>
        <div class="how-card"><div class="how-num">04</div><h3>Work & deliver</h3><p>Milestones tracked. Feedback built in. Scope creep protected.</p></div>
        <div class="how-card"><div class="how-num">05</div><h3>Get paid</h3><p>Escrow-protected payments. Released when milestones approved. 5% platform fee.</p></div>
        <div class="how-card"><div class="how-num">06</div><h3>Level up</h3><p>Complete kaam → earn levels → unlock priority listing & higher rates.</p></div>
    </div>
</div>
<section class="cta-band" style="text-align:center;padding:80px 24px;background:linear-gradient(135deg,var(--ink) 0%,#1a0e3e 100%);color:var(--paper)">
    <h2 style="font-family:var(--font-display);font-weight:800;font-size:clamp(1.6rem,4vw,2.4rem);margin-bottom:16px">Ready to start?</h2>
    <p style="color:rgba(255,255,255,0.7);margin-bottom:28px;max-width:48ch;margin-left:auto;margin-right:auto">Join 4,200+ creators and 180+ startups.</p>
    <a class="btn btn-primary btn-lg" href="{{ route('register') }}">Join free →</a>
</section>
@endsection