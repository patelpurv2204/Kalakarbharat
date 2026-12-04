<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminCan
{
    /**
     * Only let an admin into the section their admin role allows.
     * Usage: ->middleware('admin.can:payouts')
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! $user?->isAdmin() || ! $user->canAdmin($permission)) {
            abort(403, 'Your admin role does not include this section.');
        }

        return $next($request);
    }
}
