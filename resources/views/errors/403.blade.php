@extends('layouts.guest')

@section('title', '403 — Access denied | KalakarBharat')

@push('head')
<style>
.error-page { min-height: 72vh; display: flex; align-items: center; justify-content: center; padding: 60px 24px; text-align: center; }
.error-code { font-family: var(--font-display); font-weight: 800; font-size: clamp(5rem, 18vw, 10rem); line-height: 1; background: linear-gradient(135deg, var(--pink), var(--violet)); -webkit-background-clip: text; background-clip: text; color: transparent; margin: 0 0 8px; }
.error-title { font-family: var(--font-display); font-weight: 700; font-size: clamp(1.3rem, 3vw, 1.8rem); margin: 0 0 12px; }
.error-sub { color: var(--ink-soft); max-width: 46ch; margin: 0 auto 30px; }
.error-emoji { font-size: 2.2rem; display: block; margin-bottom: 12px; }
.error-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
</style>
@endpush

@section('content')
<div class="error-page">
  <div>
    <span class="error-emoji">🔒</span>
    <h1 class="error-code">403</h1>
    <h2 class="error-title">VIP zone only.</h2>
    <p class="error-sub">You don't have permission to view this page. If you think this is a mistake, try logging in with the right account or reach out to our team.</p>
    <div class="error-actions">
      <a href="{{ route('home') }}" class="btn btn-primary btn-lg">Back to home</a>
      <a href="{{ route('login') }}" class="btn btn-ghost btn-lg">Log in</a>
    </div>
  </div>
</div>
@endsection
