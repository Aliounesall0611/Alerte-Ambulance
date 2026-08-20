<?php

namespace App\Policies;

use App\Models\FirstAidSession;
use App\Models\User;

class FirstAidSessionPolicy
{
    public function view(User $user, FirstAidSession $session): bool
    {
        return $user->is_active
            && ($user->isAdmin() || $session->user_id === $user->id);
    }

    public function update(User $user, FirstAidSession $session): bool
    {
        return $user->is_active
            && $user->isEtudiant()
            && $session->user_id === $user->id
            && $session->completed_at === null;
    }
}
