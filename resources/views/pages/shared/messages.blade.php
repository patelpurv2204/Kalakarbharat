@extends('layouts.dashboard')
@section('title', 'Messages — KalakarBharat')
@section('page-title', $user->isAdmin() ? 'Platform Support' : 'Messages')
@section('head')
<style>
.msg-layout { display: grid; grid-template-columns: 320px 1fr; height: calc(100vh - 64px); overflow: hidden; }
.msg-list { border-right: 1px solid var(--line); overflow-y: auto; background: var(--paper-2); }
.msg-item { display: flex; gap: 12px; padding: 16px 20px; cursor: pointer; border-bottom: 1px solid var(--line); transition: background 0.15s; }
.msg-item:hover, .msg-item.active { background: rgba(108,60,233,0.05); }
.msg-item.active { border-left: 3px solid var(--violet); }
.msg-chat { display: flex; flex-direction: column; background: var(--paper); }
.msg-chat-header { padding: 16px 24px; border-bottom: 1px solid var(--line); display: flex; align-items: center; gap: 12px; background: var(--paper-2); }
.msg-chat-header h3 { font-family: var(--font-display); font-weight: 700; font-size: 1rem; }
.msg-messages { flex: 1; overflow-y: auto; padding: 24px; display: flex; flex-direction: column; gap: 16px; }
.msg-bubble { max-width: 70%; padding: 12px 16px; border-radius: 16px; font-size: 0.88rem; line-height: 1.5; }
.msg-them { background: var(--paper-2); border: 1px solid var(--line); align-self: flex-start; border-bottom-left-radius: 4px; }
.msg-you { background: var(--violet); color: #fff; align-self: flex-end; border-bottom-right-radius: 4px; }
.msg-time { font-size: 0.65rem; color: var(--ink-soft); margin-top: 4px; }
.msg-you .msg-time { color: rgba(255,255,255,0.6); }
.msg-input-area { padding: 16px 24px; border-top: 1px solid var(--line); display: flex; gap: 10px; background: var(--paper-2); }
.msg-input-area input { flex: 1; border-radius: 999px; padding: 12px 20px; border: 1.5px solid var(--line); background: var(--paper); }
.msg-unread { min-width: 20px; padding: 1px 6px; border-radius: 999px; background: var(--violet); color: #fff; font-size: 0.66rem; font-weight: 700; text-align: center; }
@media (max-width: 768px) { .msg-layout { grid-template-columns: 1fr; } }
</style>
@endsection
@section('content')
<div class="msg-layout">
    <div class="msg-list">
        @forelse($conversations as $conv)
            @php $other = $conv->otherParticipant($user); @endphp
            <div class="msg-item {{ $activeChat && $activeChat->id === $conv->id ? 'active' : '' }}" onclick="location.href='{{ route('messages') }}?chat={{ $conv->id }}'">
                <div class="avatar avatar-placeholder" style="width:42px;height:42px;border-radius:12px;font-size:0.85rem;flex-shrink:0;background:linear-gradient(135deg,var(--violet),var(--pink))">{{ $other ? $other->getAvatarInitial() : '?' }}</div>
                <div style="flex:1;min-width:0">
                    <div style="display:flex;justify-content:space-between;gap:8px;align-items:center">
                        <span style="font-weight:600;font-size:0.88rem">{{ $other->name ?? 'Unknown' }}</span>
                        <span style="font-size:0.68rem;color:var(--ink-soft)">{{ $conv->latestMessage?->created_at?->diffForHumans(short: true) ?? '' }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;gap:8px;align-items:center">
                        <p style="font-size:0.78rem;color:var(--ink-soft);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin:0">{{ $conv->latestMessage?->body ?? 'Start the conversation' }}</p>
                        @if($conv->unread_count > 0)
                            <span class="msg-unread">{{ $conv->unread_count > 99 ? '99+' : $conv->unread_count }}</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div style="padding:40px 20px;text-align:center;color:var(--ink-soft)">
                <p>No conversations yet</p>
                <p style="font-size:0.8rem">A thread opens here when a brand hires a creator.</p>
            </div>
        @endforelse
    </div>

    <div class="msg-chat">
        @if($activeChat)
            @php $other = $activeChat->otherParticipant($user); @endphp
            <div class="msg-chat-header">
                <div class="avatar avatar-placeholder" style="width:38px;height:38px;border-radius:10px;font-size:0.8rem;background:linear-gradient(135deg,var(--violet),var(--pink))">{{ $other ? $other->getAvatarInitial() : '?' }}</div>
                <div>
                    <h3 style="margin:0">{{ $other->name ?? 'Unknown' }}</h3>
                    <p style="font-size:0.78rem;color:var(--ink-soft);margin:0">{{ $activeChat->campaign->title ?? 'Direct message' }}</p>
                </div>
            </div>
            <div class="msg-messages" id="chatMessages">
                @forelse($activeChat->messages->sortBy('created_at') as $msg)
                    <div class="msg-bubble {{ $msg->sender_id === $user->id ? 'msg-you' : 'msg-them' }}">
                        <p style="margin:0">{{ $msg->body }}</p>
                        <div class="msg-time">{{ $msg->created_at->format('g:i A') }}</div>
                    </div>
                @empty
                    <p style="color:var(--ink-soft);text-align:center;margin:auto">No messages yet. Say hello 👋</p>
                @endforelse
            </div>
            @if($user->isAdmin())
                <div class="msg-input-area" style="justify-content:center;color:var(--ink-soft);font-size:0.82rem">
                    Read-only support view — admins cannot send messages.
                </div>
            @else
                <form class="msg-input-area" method="POST" action="{{ route('messages.send', $activeChat) }}">
                    @csrf
                    <input type="text" name="body" placeholder="Type a message..." maxlength="2000" required autocomplete="off">
                    <button type="submit" class="btn btn-primary">Send</button>
                </form>
            @endif
        @else
            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:var(--ink-soft)">
                <p>Select a conversation</p>
            </div>
        @endif
    </div>
</div>
@endsection
