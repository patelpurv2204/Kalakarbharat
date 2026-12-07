<?php

namespace App\Http\Controllers;

use App\Models\NotificationPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationPreferenceController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $preferences = NotificationPreference::forUser($user->id);
        $events = NotificationPreference::EVENTS;

        return view('pages.shared.notification-preferences', compact('user', 'preferences', 'events'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $input = $request->input('preferences', []);

        abort_unless(is_array($input), 422);

        foreach (array_keys(NotificationPreference::EVENTS) as $event) {
            $row = is_array($input[$event] ?? null) ? $input[$event] : [];

            NotificationPreference::updateOrCreate(
                ['user_id' => $user->id, 'event' => $event],
                [
                    'in_app' => ! empty($row['in_app']),
                    'email' => ! empty($row['email']),
                ]
            );
        }

        $user->update([
            'digest_opt_in' => $request->boolean('digest_opt_in'),
            'notification_sound' => $request->boolean('notification_sound'),
        ]);

        return back()->with('success', 'Notification preferences saved.');
    }
}
