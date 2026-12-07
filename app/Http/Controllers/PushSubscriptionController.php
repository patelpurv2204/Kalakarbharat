<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Web Push is an optional extra on top of the websocket/polling bell. It stays
 * behind WEB_PUSH_ENABLED until VAPID keys are configured; the endpoints only
 * store/remove the browser subscription.
 */
class PushSubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        abort_unless(config('services.web_push.enabled'), 404);

        $validated = $request->validate([
            'endpoint' => ['required', 'string', 'max:500'],
            'keys.p256dh' => ['nullable', 'string', 'max:255'],
            'keys.auth' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();

        $user->pushSubscriptions()->updateOrCreate(
            ['endpoint' => $validated['endpoint']],
            [
                'public_key' => $validated['keys']['p256dh'] ?? null,
                'auth_token' => $validated['keys']['auth'] ?? null,
            ]
        );

        $user->update(['push_notifications' => true]);

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request): JsonResponse
    {
        abort_unless(config('services.web_push.enabled'), 404);

        $request->validate(['endpoint' => ['nullable', 'string', 'max:500']]);

        $user = Auth::user();
        $endpoint = $request->input('endpoint');

        $query = $user->pushSubscriptions();

        if ($endpoint) {
            $query->where('endpoint', $endpoint);
        }

        $query->delete();
        $user->update(['push_notifications' => false]);

        return response()->json(['success' => true]);
    }
}
