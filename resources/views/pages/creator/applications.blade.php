@extends('layouts.dashboard')
@section('title', 'Applications — KalakarBharat')
@section('page-title', 'My Applications')
@section('content')
@if($applications->count())
    <div class="card">
        @foreach($applications as $app)
        <div style="display:flex;align-items:center;gap:12px;padding:16px 0;border-bottom:1px solid var(--line)">
            <div style="flex:1">
                <p style="font-weight:600;font-size:0.95rem">{{ $app->campaign->title }}</p>
                <p style="font-size:0.78rem;color:var(--ink-soft)">{{ $app->campaign->brand->name ?? 'Startup' }} · Applied {{ $app->created_at->diffForHumans() }}</p>
            </div>
            <span class="badge badge-{{ match($app->status) { 'accepted' => 'success', 'pending' => 'warning', 'rejected' => 'danger', default => 'violet' } }}">{{ $app->status }}</span>
        </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <h3>No applications yet</h3>
        <p style="color:var(--ink-soft);margin-top:8px">Browse campaigns and apply to get started.</p>
        <a href="{{ route('campaigns.index') }}" class="btn btn-primary" style="margin-top:16px">Browse Kaam</a>
    </div>
@endif
@endsection