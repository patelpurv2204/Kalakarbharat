@extends('layouts.dashboard')
@section('title', 'Applications — KalakarBharat')
@section('page-title', 'My Applications')

@section('content')
<div class="page-head">
    <div>
        <h2>My applications</h2>
        <p>Every kaam you've applied for and where it stands.</p>
    </div>
</div>

<div class="panel">
    @forelse($applications as $app)
        <a href="{{ route('campaigns.show', $app->campaign) }}" class="list-row">
            <div class="list-main">
                <div class="list-title">{{ $app->campaign->title }}</div>
                <div class="list-sub">{{ $app->campaign->brand->name ?? 'Startup' }} · Applied {{ $app->created_at->diffForHumans() }}</div>
            </div>
            <x-status :value="$app->status" />
        </a>
    @empty
        <div class="empty">
            <h3>No applications yet</h3>
            <p>Browse open kaam and apply to get started.</p>
            <a href="{{ route('campaigns.index') }}" class="btn btn-primary">Browse kaam</a>
        </div>
    @endforelse
</div>
@endsection
