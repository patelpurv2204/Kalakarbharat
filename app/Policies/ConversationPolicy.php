<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    /**
     * Participants read their own thread; admins with user-details access may
     * read any thread for support, but never write to it.
     */
    public function view(User $user, Conversation $conversation): bool
    {
        if ($conversation->hasParticipant($user)) {
            return true;
        }

        return $user->isAdmin() && $user->canAdmin('user-details');
    }

    public function send(User $user, Conversation $conversation): bool
    {
        return ! $user->isAdmin() && $conversation->hasParticipant($user);
    }
}
