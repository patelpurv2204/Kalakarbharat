<?php

namespace App\Policies;

use App\Models\Campaign;
use App\Models\User;

class CampaignPolicy
{
    public function view(User $user, Campaign $campaign): bool
    {
        if ((int) $campaign->brand_id === (int) $user->id) {
            return true;
        }

        if ($user->isAdmin()) {
            return $user->canAdmin('user-details');
        }

        if (! $user->isCreator() || ! $campaign->isFunded()) {
            return false;
        }

        // Creators can read funded, open kaam and any kaam they were hired for.
        return $campaign->status === 'open'
            || $campaign->applications()
                ->where('creator_id', $user->id)
                ->where('status', 'accepted')
                ->exists();
    }

    /**
     * Only the brand that posted the kaam can change its money, deadline,
     * milestones or approve the work.
     */
    public function update(User $user, Campaign $campaign): bool
    {
        return $user->isBrand() && (int) $campaign->brand_id === (int) $user->id;
    }

    public function apply(User $user, Campaign $campaign): bool
    {
        return $user->isCreator()
            && (int) $campaign->brand_id !== (int) $user->id
            && $campaign->isFunded()
            && $campaign->status === 'open';
    }

    public function upload(User $user, Campaign $campaign): bool
    {
        if (! $user->isCreator()) {
            return false;
        }

        return $campaign->applications()
            ->where('creator_id', $user->id)
            ->where('status', 'accepted')
            ->exists();
    }
}
