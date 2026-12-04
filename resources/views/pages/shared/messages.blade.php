@extends('layouts.dashboard')
@section('title', 'Messages — KalakarBharat')
@section('page-title', $user->isAdmin() ? 'Support' : 'Messages')

@section('content')
<div class="panel chat">
    <div class="chat-list">
        @forelse($conversations as $conv)
            @php $other = $conv->getOtherParticipant($user); $last = $conv->messages->first(); @endphp
            <a href="{{ route('messages', ['chat' => $conv->id]) }}" class="chat-item {{ $activeChat && $activeChat->id === $conv->id ? 'active' : '' }}">
                <x-avatar :user="$other" size="md" />
                <div class="list-main">
                    <div style="display:flex;justify-content:space-between;gap:8px">
                        <span class="list-title">{{ $other->name ?? 'Unknown' }}</span>
                        <span class="muted small">{{ $last?->created_at->format('g:i A') }}</span>
                    </div>
                    <div class="list-sub" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $last?->body }}</div>
                </div>
            </a>
        @empty
            <div class="empty"><h3>No conversations yet</h3><p>Chats with startups and creators show up here.</p></div>
        @endforelse
    </div>

    <div class="chat-main">
        @if($activeChat)
            @php $other = $activeChat->getOtherParticipant($user); @endphp
            <div class="chat-head">
                <x-avatar :user="$other" size="md" />
                <div class="list-main">
                    <div class="list-title">{{ $other->name ?? 'Unknown' }}</div>
                    <div class="list-sub">{{ $activeChat->campaign->title ?? '' }}</div>
                </div>
            </div>
            <div class="chat-body" id="chatBody">
                @forelse($activeChat->messages->sortBy('created_at') as $msg)
                    <div class="bubble {{ $msg->sender_id == $user->id ? 'bubble-me' : 'bubble-them' }}">
                        {{ $msg->body }}
                        <time>{{ $msg->created_at->format('M d, g:i A') }}</time>
                    </div>
                @empty
                    <div class="chat-empty">No messages yet. Say hello!</div>
                @endforelse
            </div>
            <form class="chat-input" method="POST" action="{{ route('messages.send', $activeChat) }}">
                @csrf
                <input type="text" name="body" class="input" placeholder="Type a message…" required autocomplete="off">
                <button type="submit" class="btn btn-primary">Send</button>
            </form>
        @else
            <div class="chat-empty">Select a conversation</div>
        @endif
    </div>
</div>
@endsection
