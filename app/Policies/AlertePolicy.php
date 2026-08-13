<?php

namespace App\Policies;

use App\Models\Alerte;
use App\Models\User;

class AlertePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(
        User $user,
        Alerte $alerte
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEtudiant()) {
            return
                $alerte->demandeur_user_id === $user->id
                ||
                $alerte->victime_etudiant_id
                    === $user->etudiant?->id
                ||
                $alerte->etudiant_id
                    === $user->etudiant?->id;
        }

        if ($user->isAmbulancier()) {
            return $alerte
                ->interventions()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->is_active
            && (
                $user->isEtudiant()
                || $user->isAdmin()
            );
    }

    public function update(
        User $user,
        Alerte $alerte
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        /*
         * L'étudiant ne doit plus pouvoir modifier une alerte
         * dès qu'une intervention est active.
         */
        return $user->isEtudiant()
            && $alerte->demandeur_user_id === $user->id
            && !$alerte->aUneInterventionActive();
    }

    public function cancel(
        User $user,
        Alerte $alerte
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isEtudiant()
            && $alerte->demandeur_user_id === $user->id;
    }

    public function delete(
        User $user,
        Alerte $alerte
    ): bool {
        /*
         * On ne supprime pas les alertes médicales depuis
         * l'interface utilisateur : on les annule / clôture.
         */
        return false;
    }

    public function restore(
        User $user,
        Alerte $alerte
    ): bool {
        return false;
    }

    public function forceDelete(
        User $user,
        Alerte $alerte
    ): bool {
        return false;
    }
}