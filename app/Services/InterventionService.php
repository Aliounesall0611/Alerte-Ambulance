<?php

namespace App\Services;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InterventionService
{
    public function __construct(
          protected NotificationService $notificationService,
    protected AuditService $auditService,
    protected DispatchService $dispatchService
    ) {
    }

    public function accepter(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        return $this->changerStatut(
            intervention: $intervention,
            user: $ambulancier,
            statutAttendu: ['affectee'],
            nouveauStatut: 'acceptee',
            champDate: 'acceptee_at',
            messageNotification:
                'L’ambulancier a accepté votre demande.',
            typeNotification: 'success'
        );
    }

       public function refuser(
    Intervention $intervention,
    User $ambulancier,
    string $motif
): Intervention {
    /*
    |--------------------------------------------------------------------------
    | 1. Refuser l'intervention actuelle
    |--------------------------------------------------------------------------
    */

    $interventionRefusee = DB::transaction(
        function () use (
            $intervention,
            $ambulancier,
            $motif
        ) {
            $intervention = Intervention::query()
                ->lockForUpdate()
                ->findOrFail(
                    $intervention->id
                );

            $this->verifierAmbulancier(
                $intervention,
                $ambulancier
            );

            if (
                $intervention->statut
                !== Intervention::STATUT_AFFECTEE
            ) {
                throw new RuntimeException(
                    'Cette intervention ne peut plus être refusée.'
                );
            }

            $ancienStatut =
                $intervention->statut;

            /*
             * Passage de l'intervention à REFUSEE.
             */
            $intervention->update([
                'statut' =>
                    Intervention::STATUT_REFUSEE,

                'refusee_at' =>
                    now(),

                'motif_refus' =>
                    $motif,
            ]);

            /*
             * Libérer l'ambulance.
             */
            $intervention->ambulance->update([
                'statut_disponibilite' =>
                    'disponible',

                // Compatibilité V1.
                'statut' =>
                    'disponible',
            ]);

            /*
             * L'alerte n'est PAS annulée.
             *
             * Elle repart dans le moteur de dispatch.
             */
            $alerte = $intervention->alerte;

            if ($alerte) {
                $alerte->update([
                    'statut_v2' =>
                        'en_dispatch',
                ]);
            }

            /*
             * Historique.
             */
            $this->historiser(
                $intervention,
                $ambulancier,
                $ancienStatut,
                Intervention::STATUT_REFUSEE,
                $motif
            );

            /*
             * Notification du demandeur.
             */
            $this->notificationService
                ->notifierStatutIntervention(
                    $intervention,
                    'L’ambulancier a refusé l’intervention. Une nouvelle ambulance est recherchée automatiquement.',
                    'warning'
                );

            /*
             * Audit.
             */
            $this->auditService->enregistrer(
                action:
                    'intervention_refusee',

                entityType:
                    'intervention',

                entityId:
                    $intervention->id,

                oldValues: [
                    'statut' =>
                        $ancienStatut,
                ],

                newValues: [
                    'statut' =>
                        Intervention::STATUT_REFUSEE,

                    'motif_refus' =>
                        $motif,
                ],

                user:
                    $ambulancier
            );

            return $intervention->refresh();
        },
        attempts: 3
    );

    /*
    |--------------------------------------------------------------------------
    | 2. Redispatch automatique
    |--------------------------------------------------------------------------
    |
    | Important :
    | l'ancien véhicule est exclu afin qu'il ne reçoive pas immédiatement
    | la même intervention.
    |
    */

    $alerte = $interventionRefusee
        ->alerte()
        ->first();

    if (!$alerte) {
        return $interventionRefusee;
    }

    $nouvelleIntervention =
        $this->dispatchService->dispatcher(
            $alerte,
            [
                $interventionRefusee
                    ->ambulance_id,
            ]
        );

    /*
    |--------------------------------------------------------------------------
    | 3. Aucun autre véhicule disponible
    |--------------------------------------------------------------------------
    */

    if (!$nouvelleIntervention) {
        $alerte->update([
            'statut_v2' =>
                'en_attente_ressource',
        ]);

        $this->auditService->enregistrer(
            action:
                'redispatch_sans_ressource',

            entityType:
                'alerte',

            entityId:
                $alerte->id,

            newValues: [
                'statut_v2' =>
                    'en_attente_ressource',

                'ambulance_exclue_id' =>
                    $interventionRefusee
                        ->ambulance_id,
            ]
        );
    }

    /*
     * On retourne l'intervention refusée.
     *
     * La nouvelle intervention est accessible avec :
     *
     * $alerte->interventions()->latest()->first()
     */
    return $interventionRefusee;
}

    public function demarrer(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        return $this->changerStatut(
            intervention: $intervention,
            user: $ambulancier,
            statutAttendu: ['acceptee'],
            nouveauStatut: 'en_route',
            champDate: 'depart_at',
            messageNotification:
                'L’ambulance est maintenant en route vers vous.',
            typeNotification: 'info'
        );
    }

    public function arriverSurPlace(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        return $this->changerStatut(
            intervention: $intervention,
            user: $ambulancier,
            statutAttendu: ['en_route'],
            nouveauStatut: 'sur_place',
            champDate: 'arrivee_at',
            messageNotification:
                'L’ambulance est arrivée sur place.',
            typeNotification: 'success'
        );
    }

    public function prendreEnCharge(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        return $this->changerStatut(
            intervention: $intervention,
            user: $ambulancier,
            statutAttendu: ['sur_place'],
            nouveauStatut: 'prise_en_charge',
            champDate: 'prise_en_charge_at',
            messageNotification:
                'La victime est maintenant prise en charge.',
            typeNotification: 'success'
        );
    }

    public function commencerTransport(
        Intervention $intervention,
        User $ambulancier,
        ?string $destination = null
    ): Intervention {
        return DB::transaction(function () use (
            $intervention,
            $ambulancier,
            $destination
        ) {
            $intervention = Intervention::query()
                ->lockForUpdate()
                ->findOrFail($intervention->id);

            $this->verifierAmbulancier(
                $intervention,
                $ambulancier
            );

            if (
                $intervention->statut !==
                'prise_en_charge'
            ) {
                throw new RuntimeException(
                    'Le transport ne peut commencer qu’après la prise en charge.'
                );
            }

            $ancienStatut = $intervention->statut;

            $intervention->update([
                'statut' => 'en_transport',

                'transport_at' => now(),

                'destination' =>
                    $destination,
            ]);

            $this->historiser(
                $intervention,
                $ambulancier,
                $ancienStatut,
                'en_transport',
                $destination
                    ? "Transport vers {$destination}"
                    : null
            );

            $this->notificationService
                ->notifierStatutIntervention(
                    $intervention,
                    $destination
                        ? "La victime est en transport vers {$destination}."
                        : 'La victime est actuellement en transport.',
                    'info'
                );

            return $intervention->refresh();
        });
    }

    public function terminer(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        return DB::transaction(function () use (
            $intervention,
            $ambulancier
        ) {
            $intervention = Intervention::query()
                ->lockForUpdate()
                ->findOrFail($intervention->id);

            $this->verifierAmbulancier(
                $intervention,
                $ambulancier
            );

            if (
                !in_array(
                    $intervention->statut,
                    [
                        'sur_place',
                        'prise_en_charge',
                        'en_transport',
                    ],
                    true
                )
            ) {
                throw new RuntimeException(
                    'Cette intervention ne peut pas être terminée depuis son état actuel.'
                );
            }

            $ancienStatut = $intervention->statut;

            $intervention->update([
                'statut' => 'terminee',
                'terminee_at' => now(),
            ]);

            $intervention->ambulance->update([
                'statut_disponibilite' =>
                    'disponible',

                // Compatibilité V1.
                'statut' =>
                    'disponible',
            ]);

            $alerte = $intervention->alerte;

            if ($alerte) {
    $maintenant = now();

    $alerte->update([
        // Compatibilité V1
        'statut' => 'terminee',
        'terminee_at' => $maintenant,

        // V2
        'statut_v2' => 'cloturee',
        'cloturee_at' => $maintenant,
    ]);
}

            $this->historiser(
                $intervention,
                $ambulancier,
                $ancienStatut,
                'terminee',
                'Intervention terminée.'
            );

            $this->notificationService
                ->notifierStatutIntervention(
                    $intervention,
                    'L’intervention est terminée.',
                    'success'
                );

            $this->auditService->enregistrer(
                action: 'intervention_terminee',
                entityType: 'intervention',
                entityId: $intervention->id,
                oldValues: [
                    'statut' => $ancienStatut,
                ],
                newValues: [
                    'statut' => 'terminee',
                ],
                user: $ambulancier
            );

            return $intervention->refresh();
        });
    }

     public function annuler(
    Intervention $intervention,
    User $user,
    string $motif
): Intervention {
    return DB::transaction(function () use (
        $intervention,
        $user,
        $motif
    ) {
        /*
         * On recharge et verrouille l'intervention
         * pour éviter deux modifications concurrentes.
         */
        $intervention = Intervention::query()
            ->lockForUpdate()
            ->findOrFail($intervention->id);

        /*
         * Une intervention déjà terminée, refusée
         * ou annulée ne peut plus être annulée.
         */
        if (!$intervention->estActive()) {
            throw new RuntimeException(
                'Cette intervention ne peut plus être annulée.'
            );
        }

        $ancienStatut = $intervention->statut;

        /*
         * 1. Annulation de l'intervention.
         */
        $intervention->update([
            'statut' => 'annulee',
            'motif_annulation' => $motif,
            'annulee_at' => now(),
        ]);

        /*
         * 2. L'ambulance redevient disponible.
         */
        $intervention->ambulance->update([
            'statut_disponibilite' => 'disponible',

            // Compatibilité V1.
            'statut' => 'disponible',
        ]);

        /*
         * 3. Synchronisation de l'alerte.
         */
        $alerte = $intervention->alerte;

        if ($alerte) {
            $maintenant = now();

            $alerte->update([
                // Compatibilité V1.
                'statut' => 'annulee',

                // Workflow V2.
                'statut_v2' => 'annulee',
                'annulee_at' => $maintenant,
            ]);
        }

        /*
         * 4. Historique de l'intervention.
         */
        $this->historiser(
            $intervention,
            $user,
            $ancienStatut,
            'annulee',
            $motif
        );

        /*
         * 5. Notification.
         */
        $this->notificationService
            ->notifierStatutIntervention(
                $intervention,
                'L’intervention a été annulée.',
                'warning'
            );

        /*
         * 6. Audit.
         */
        $this->auditService->enregistrer(
            action: 'intervention_annulee',
            entityType: 'intervention',
            entityId: $intervention->id,
            oldValues: [
                'statut' => $ancienStatut,
            ],
            newValues: [
                'statut' => 'annulee',
                'motif_annulation' => $motif,
            ],
            user: $user
        );

        return $intervention->refresh();
    });
}

    protected function changerStatut(
        Intervention $intervention,
        User $user,
        array $statutAttendu,
        string $nouveauStatut,
        string $champDate,
        string $messageNotification,
        string $typeNotification = 'info'
    ): Intervention {
        return DB::transaction(function () use (
            $intervention,
            $user,
            $statutAttendu,
            $nouveauStatut,
            $champDate,
            $messageNotification,
            $typeNotification
        ) {
            $intervention = Intervention::query()
                ->lockForUpdate()
                ->findOrFail($intervention->id);

            $this->verifierAmbulancier(
                $intervention,
                $user
            );

            if (
                !in_array(
                    $intervention->statut,
                    $statutAttendu,
                    true
                )
            ) {
                throw new RuntimeException(
                    sprintf(
                        'Transition impossible depuis le statut %s.',
                        $intervention->statut
                    )
                );
            }

            $ancienStatut = $intervention->statut;

            $intervention->update([
                'statut' => $nouveauStatut,
                $champDate => now(),
            ]);

            $this->historiser(
                $intervention,
                $user,
                $ancienStatut,
                $nouveauStatut
            );

            $this->notificationService
                ->notifierStatutIntervention(
                    $intervention,
                    $messageNotification,
                    $typeNotification
                );

            $this->auditService->enregistrer(
                action: 'intervention_statut_change',
                entityType: 'intervention',
                entityId: $intervention->id,
                oldValues: [
                    'statut' => $ancienStatut,
                ],
                newValues: [
                    'statut' => $nouveauStatut,
                ],
                user: $user
            );

            return $intervention->refresh();
        });
    }

    protected function verifierAmbulancier(
        Intervention $intervention,
        User $user
    ): void {
        if (!$user->isAmbulancier()) {
            throw new RuntimeException(
                'Seul un ambulancier peut effectuer cette action.'
            );
        }

        if (
            $intervention->ambulancier_user_id
            !== $user->id
        ) {
            throw new RuntimeException(
                'Cette intervention ne vous est pas affectée.'
            );
        }
    }

    protected function historiser(
        Intervention $intervention,
        ?User $user,
        ?string $ancienStatut,
        string $nouveauStatut,
        ?string $commentaire = null
    ): void {
        $intervention->historique()->create([
            'modifie_par_user_id' =>
                $user?->id,

            'ancien_statut' =>
                $ancienStatut,

            'nouveau_statut' =>
                $nouveauStatut,

            'commentaire' =>
                $commentaire,

            'latitude' =>
                $intervention->ambulance?->latitude,

            'longitude' =>
                $intervention->ambulance?->longitude,

            'created_at' =>
                now(),
        ]);
    }
}
