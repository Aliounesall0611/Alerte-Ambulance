<?php

namespace App\Policies;

use App\Models\Ambulance;
use App\Models\User;

class AmbulancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(
        User $user,
        Ambulance $ambulance
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAmbulancier()) {
            return $ambulance
                ->affectationsService()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->exists();
        }

        /*
         * L'étudiant n'a pas besoin de consulter
         * la fiche technique complète d'une ambulance.
         */
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(
        User $user,
        Ambulance $ambulance
    ): bool {
        return $user->isAdmin();
    }

    public function delete(
        User $user,
        Ambulance $ambulance
    ): bool {
        return $user->isAdmin()
            && !$ambulance->aUneInterventionActive();
    }

    public function updatePosition(
        User $user,
        Ambulance $ambulance
    ): bool {
        if (!$user->isAmbulancier()) {
            return false;
        }

        /*
         * L'ambulancier doit avoir une affectation active
         * sur cette ambulance.
         */
        return $ambulance
            ->affectationsService()
            ->actives()
            ->where(
                'ambulancier_user_id',
                $user->id
            )
            ->exists();
    }
}