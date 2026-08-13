<?php

namespace App\Policies;

use App\Models\Intervention;
use App\Models\User;

class InterventionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(
        User $user,
        Intervention $intervention
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAmbulancier()) {
            return $intervention->ambulancier_user_id
                === $user->id;
        }

        if ($user->isEtudiant()) {
            $alerte = $intervention->alerte;

            return $alerte
                && (
                    $alerte->demandeur_user_id === $user->id
                    ||
                    $alerte->victime_etudiant_id
                        === $user->etudiant?->id
                );
        }

        return false;
    }

    public function accept(
        User $user,
        Intervention $intervention
    ): bool {
        return $this->estAmbulancierAffecte(
            $user,
            $intervention
        )
            && $intervention->statut === 'affectee';
    }

    public function refuse(
        User $user,
        Intervention $intervention
    ): bool {
        return $this->estAmbulancierAffecte(
            $user,
            $intervention
        )
            && $intervention->statut === 'affectee';
    }

    public function start(
        User $user,
        Intervention $intervention
    ): bool {
        return $this->estAmbulancierAffecte(
            $user,
            $intervention
        )
            && $intervention->statut === 'acceptee';
    }

    public function arrive(
        User $user,
        Intervention $intervention
    ): bool {
        return $this->estAmbulancierAffecte(
            $user,
            $intervention
        )
            && $intervention->statut === 'en_route';
    }

    public function takeCharge(
        User $user,
        Intervention $intervention
    ): bool {
        return $this->estAmbulancierAffecte(
            $user,
            $intervention
        )
            && $intervention->statut === 'sur_place';
    }

    public function transport(
        User $user,
        Intervention $intervention
    ): bool {
        return $this->estAmbulancierAffecte(
            $user,
            $intervention
        )
            && $intervention->statut === 'prise_en_charge';
    }

    public function complete(
        User $user,
        Intervention $intervention
    ): bool {
        return $this->estAmbulancierAffecte(
            $user,
            $intervention
        )
            && in_array(
                $intervention->statut,
                [
                    'sur_place',
                    'prise_en_charge',
                    'en_transport',
                ],
                true
            );
    }

    public function cancel(
        User $user,
        Intervention $intervention
    ): bool {
        if ($user->isAdmin()) {
            return $intervention->estActive();
        }

        /*
         * Un ambulancier peut demander/faire l'annulation
         * uniquement de sa propre intervention.
         */
        return $this->estAmbulancierAffecte(
            $user,
            $intervention
        )
            && $intervention->estActive();
    }

    private function estAmbulancierAffecte(
        User $user,
        Intervention $intervention
    ): bool {
        return $user->is_active
            && $user->isAmbulancier()
            && $intervention->ambulancier_user_id
                === $user->id;
    }
}