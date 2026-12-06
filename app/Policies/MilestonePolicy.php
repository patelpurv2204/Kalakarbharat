<?php

namespace App\Policies;

use App\Models\Milestone;
use App\Models\User;

class MilestonePolicy
{
    public function update(User $user, Milestone $milestone): bool
    {
        if (! $user->isCreator()) {
            return false;
        }

        if ((int) $milestone->creator_id === (int) $user->id) {
            return true;
        }

        // A milestone created before anyone was hired belongs to the creator
        // the brand eventually accepted.
        return (bool) $milestone->campaign?->applications()
            ->where('creator_id', $user->id)
            ->where('status', 'accepted')
            ->exists();
    }

    public function review(User $user, Milestone $milestone): bool
    {
        return $user->isBrand() && (int) ($milestone->campaign?->brand_id) === (int) $user->id;
    }

    public function delete(User $user, Milestone $milestone): bool
    {
        return $this->review($user, $milestone) && $milestone->status !== 'approved';
    }

    /**
     * The creator who submitted the file, the brand holding the kaam and
     * support admins may download a milestone delivery.
     */
    public function download(User $user, Milestone $milestone): bool
    {
        if ($milestone->creator_id && (int) $milestone->creator_id === (int) $user->id) {
            return true;
        }

        if ((int) ($milestone->campaign?->brand_id) === (int) $user->id) {
            return true;
        }

        return $user->isAdmin() && $user->canAdmin('user-details');
    }
}
