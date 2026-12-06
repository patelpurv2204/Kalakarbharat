<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        if ((int) $application->creator_id === (int) $user->id) {
            return true;
        }

        if ((int) ($application->campaign?->brand_id) === (int) $user->id) {
            return true;
        }

        return $user->isAdmin() && $user->canAdmin('user-details');
    }

    public function update(User $user, Application $application): bool
    {
        return $user->isBrand() && (int) ($application->campaign?->brand_id) === (int) $user->id;
    }
}
