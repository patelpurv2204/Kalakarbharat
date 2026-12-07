@extends('layouts.dashboard')
@section('title', 'Notification settings — KalakarBharat')
@section('page-title', 'Notification settings')

@section('content')
<div class="card" style="max-width:760px">
    <div class="card-header">
        <h3 class="card-title">What reaches you, and how</h3>
        <a href="{{ route('notifications') }}" class="btn btn-ghost btn-sm" style="text-decoration:none">Back to notifications</a>
    </div>

    <p style="font-size:0.85rem;color:var(--ink-soft);margin:0 0 18px;line-height:1.6">
        Choose in-app alerts, email, or both for each event. Payment, payout and account-security messages
        are always delivered in-app even if you mute their email.
    </p>

    <form method="POST" action="{{ route('notifications.settings.update') }}">
        @csrf

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Event</th>
                        <th style="text-align:center">In-app</th>
                        <th style="text-align:center">Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event => $label)
                        @php $pref = $preferences[$event]; @endphp
                        <tr>
                            <td style="font-weight:600;font-size:0.86rem">{{ $label }}</td>
                            <td style="text-align:center">
                                <input type="checkbox" name="preferences[{{ $event }}][in_app]" value="1"
                                    {{ $pref['in_app'] ? 'checked' : '' }} style="accent-color:var(--violet);width:17px;height:17px">
                            </td>
                            <td style="text-align:center">
                                <input type="checkbox" name="preferences[{{ $event }}][email]" value="1"
                                    {{ $pref['email'] ? 'checked' : '' }} style="accent-color:var(--violet);width:17px;height:17px">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <label style="display:flex;align-items:flex-start;gap:10px;margin:22px 0 12px;font-size:0.86rem;cursor:pointer">
            <input type="checkbox" name="digest_opt_in" value="1" {{ $user->digest_opt_in ? 'checked' : '' }}
                style="accent-color:var(--violet);width:17px;height:17px;margin-top:2px">
            <span>
                <strong>Daily email digest</strong><br>
                <span style="color:var(--ink-soft);font-size:0.8rem">One morning email summarising unread activity, instead of an email per event.</span>
            </span>
        </label>

        <label style="display:flex;align-items:flex-start;gap:10px;margin:0 0 18px;font-size:0.86rem;cursor:pointer">
            <input type="checkbox" name="notification_sound" value="1" {{ $user->notification_sound ? 'checked' : '' }}
                style="accent-color:var(--violet);width:17px;height:17px;margin-top:2px">
            <span>
                <strong>Sound for new notifications</strong><br>
                <span style="color:var(--ink-soft);font-size:0.8rem">A short chime when a notification arrives while the dashboard is open.</span>
            </span>
        </label>

        <button type="submit" class="btn btn-primary">Save preferences</button>
    </form>

    @if(config('services.web_push.enabled'))
        <div style="margin-top:26px;padding-top:20px;border-top:1px solid var(--line)">
            <h4 style="margin:0 0 6px;font-size:0.95rem">Browser notifications</h4>
            <p style="margin:0 0 12px;font-size:0.82rem;color:var(--ink-soft);line-height:1.6">
                Get a system notification when a new alert arrives while this browser is closed or idle.
                Instant in-app alerts keep working either way.
            </p>
            <button type="button" class="btn btn-outline" id="kbPushEnable" data-subscribed="{{ $user->push_notifications ? '1' : '0' }}">
                {{ $user->push_notifications ? 'Update browser notifications' : 'Enable browser notifications' }}
            </button>
            <p id="kbPushStatus" style="margin:8px 0 0;font-size:0.78rem;color:var(--ink-soft)"></p>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    (function () {
        var button = document.getElementById('kbPushEnable');
        if (!button) return;

        var status = document.getElementById('kbPushStatus');
        var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        var publicKey = @json(config('services.web_push.public_key'));

        function say(message) { if (status) status.textContent = message; }

        button.addEventListener('click', function () {
            if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                say('This browser does not support push notifications.');
                return;
            }

            Notification.requestPermission().then(function (permission) {
                if (permission !== 'granted') {
                    say('Notifications were not allowed in this browser.');
                    return;
                }

                return navigator.serviceWorker.ready.then(function (registration) {
                    return registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: publicKey
                    });
                }).then(function (subscription) {
                    return fetch('{{ route('push.subscribe') }}', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify(subscription.toJSON())
                    });
                }).then(function (response) {
                    say(response.ok ? 'Browser notifications are on for this device.' : 'Could not save the subscription.');
                });
            }).catch(function () {
                say('Could not enable browser notifications.');
            });
        });
    })();
</script>
@endsection
