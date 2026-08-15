<?php

namespace App\Services;

use App\Models\Alerte;
use App\Models\Intervention;
use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public function creer(
        User $user,
        string $titre,
        string $message,
        string $type = 'info',
        string $canal = 'in_app',
        ?Alerte $alerte = null,
        ?Intervention $intervention = null,
        ?string $lien = null,
        ?array $data = null
    ): Notification {
        return Notification::create([
            'user_id' =>
                $user->id,

            'alerte_id' =>
                $alerte?->id,

            'intervention_id' =>
                $intervention?->id,

            'titre' =>
                $titre,

            'message' =>
                $message,

            'data' =>
                $data,

            'type' =>
                $type,

            'canal' =>
                $canal,

            'statut_envoi' =>
                $canal === 'in_app'
                    ? 'envoye'
                    : 'en_attente',

            'lien' =>
                $lien,

            'is_read' =>
                false,

            'sent_at' =>
                $canal === 'in_app'
                    ? now()
                    : null,
        ]);
    }


    public function notifierDemandeurAffectation(
        Alerte $alerte,
        Intervention $intervention
    ): ?Notification {
        $demandeur =
            $alerte->demandeur;

        if (!$demandeur) {
            return null;
        }

        return $this->creer(
            user:
                $demandeur,

            titre:
                'Ambulance affectée',

            message:
                sprintf(
                    'Une ambulance a été affectée à votre alerte %s.',
                    $alerte->reference
                ),

            type:
                'success',

            alerte:
                $alerte,

            intervention:
                $intervention,

            lien:
                route(
                    'alertes.show',
                    $alerte->id,
                    false
                ),

            data: [
                'ambulance_id' =>
                    $intervention->ambulance_id,

                'ambulancier_user_id' =>
                    $intervention->ambulancier_user_id,

                'eta_at' =>
                    $intervention
                        ->eta_at
                        ?->toISOString(),
            ]
        );
    }


    public function notifierAmbulancierAffectation(
        Intervention $intervention
    ): ?Notification {
        $ambulancier =
            $intervention->ambulancier;

        if (!$ambulancier) {
            return null;
        }

        return $this->creer(
            user:
                $ambulancier,

            titre:
                'Nouvelle intervention',

            message:
                sprintf(
                    'Vous avez été affecté à l’intervention %s.',
                    $intervention->reference
                ),

            type:
                'danger',

            intervention:
                $intervention,

            alerte:
                $intervention->alerte,

            lien:
                route(
                    'alertes.show',
                    $intervention->alerte_id,
                    false
                ),

            data: [
                'intervention_id' =>
                    $intervention->id,

                'alerte_id' =>
                    $intervention->alerte_id,

                'ambulance_id' =>
                    $intervention->ambulance_id,
            ]
        );
    }


    public function notifierStatutIntervention(
        Intervention $intervention,
        string $message,
        string $type = 'info'
    ): ?Notification {
        $alerte =
            $intervention->alerte;

        if (!$alerte?->demandeur) {
            return null;
        }

        return $this->creer(
            user:
                $alerte->demandeur,

            titre:
                'Mise à jour de l’intervention',

            message:
                $message,

            type:
                $type,

            alerte:
                $alerte,

            intervention:
                $intervention,

            lien:
                route(
                    'alertes.show',
                    $alerte->id,
                    false
                ),

            data: [
                'intervention_id' =>
                    $intervention->id,

                'statut' =>
                    $intervention->statut,

                'statut_label' =>
                    $intervention->statut_label,
            ]
        );
    }
}
