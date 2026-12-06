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

        <label style="display:flex;align-items:flex-start;gap:10px;margin:22px 0;font-size:0.86rem;cursor:pointer">
            <input type="checkbox" name="digest_opt_in" value="1" {{ $user->digest_opt_in ? 'checked' : '' }}
                style="accent-color:var(--violet);width:17px;height:17px;margin-top:2px">
            <span>
                <strong>Daily email digest</strong><br>
                <span style="color:var(--ink-soft);font-size:0.8rem">One morning email summarising unread activity, instead of an email per event.</span>
            </span>
        </label>

        <button type="submit" class="btn btn-primary">Save preferences</button>
    </form>
</div>
@endsection
