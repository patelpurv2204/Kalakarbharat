<?php

use Illuminate\Support\Facades\Broadcast;

/**
 * A person's own notification stream. Nobody else may listen, and a
 * suspended account loses its sockets on the next reauthorisation.
 */
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (bool) $user->is_active && (int) $user->id === (int) $id;
});

/**
 * Every active admin, regardless of role. Used for platform-wide alerts.
 */
Broadcast::channel('admins', function ($user) {
    return (bool) $user->is_active && $user->isAdmin();
});

/**
 * Only admins whose admin.can permission includes this section (payouts,
 * kyc, users, ...). Same rule the admin.can middleware enforces.
 */
Broadcast::channel('admin.permission.{permission}', function ($user, $permission) {
    return (bool) $user->is_active && $user->isAdmin() && $user->canAdmin((string) $permission);
});
