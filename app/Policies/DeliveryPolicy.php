<?php

namespace App\Policies;

use App\Models\Delivery;
use App\Models\User;

class DeliveryPolicy
{
    /**
     * Uploaded work is private: only the creator who uploaded it, the brand
     * running the kaam and permitted admins may download it.
     */
    public function download(User $user, Delivery $delivery): bool
    {
        if ((int) $delivery->creator_id === (int) $user->id) {
            return true;
        }

        if ((int) ($delivery->campaign?->brand_id) === (int) $user->id) {
            return true;
        }

        return $user->isAdmin() && $user->canAdmin('user-details');
    }

    public function delete(User $user, Delivery $delivery): bool
    {
        return $user->isCreator() && (int) $delivery->creator_id === (int) $user->id;
    }
}
