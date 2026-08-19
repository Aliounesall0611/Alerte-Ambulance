<?php

namespace App\Services;

use App\Events\StatutAlerteChangeEvent;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class InterventionService
{
    public function __construct(
        protected NotificationService $notificationService,
        protected AuditService $auditService,
        protected DispatchQueueService $dispatchQueueService,
        protected AlerteWorkflowService $alerteWorkflowService
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | ACCEPTER
    |--------------------------------------------------------------------------
    */

    public function accepter(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        return $this->changerStatut(
            intervention:
                $intervention,

            user:
                $ambulancier,

            statutAttendu: [
                Intervention::STATUT_AFFECTEE,
            ],

            nouveauStatut:
                Intervention::STATUT_ACCEPTEE,

            champDate:
                'acceptee_at',

            messageNotification:
                'L’ambulancier a accepté votre demande.',

            typeNotification:
                'success',

            passerAlerteEnIntervention:
                true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | REFUSER
    |--------------------------------------------------------------------------
    */

    public function refuser(
        Intervention $intervention,
        User $ambulancier,
        string $motif
    ): Intervention {
        $motif =
            trim($motif);

        if ($motif === '') {
            throw new RuntimeException(
                'Le motif du refus est obligatoire.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 1. TRANSACTION DU REFUS
        |--------------------------------------------------------------------------
        */

        $interventionRefusee =
            DB::transaction(
                function () use (
                    $intervention,
                    $ambulancier,
                    $motif
                ) {
                    $intervention =
                        Intervention::query()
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
                        !==
                        Intervention::STATUT_AFFECTEE
                    ) {
                        throw new RuntimeException(
                            'Cette intervention ne peut plus être refusée.'
                        );
                    }

                    $ancienStatut =
                        $intervention->statut;

                    $maintenant =
                        now();

                    /*
                    |--------------------------------------------------------------------------
                    | INTERVENTION
                    |--------------------------------------------------------------------------
                    */

                    $intervention->update([
                        'statut' =>
                            Intervention::STATUT_REFUSEE,

                        'refusee_at' =>
                            $maintenant,

                        'motif_refus' =>
                            $motif,
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | AMBULANCE
                    |--------------------------------------------------------------------------
                    */

                    $ambulance =
                        $intervention
                            ->ambulance()
                            ->lockForUpdate()
                            ->first();

                    if ($ambulance) {
                        $ambulance->update([
                            'statut_disponibilite' =>
                                'disponible',

                            'statut' =>
                                'disponible',
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | ALERTE
                    |--------------------------------------------------------------------------
                    */

                    $alerte =
                        $intervention
                            ->alerte()
                            ->lockForUpdate()
                            ->first();

                    if ($alerte) {
                        $this
                            ->alerteWorkflowService
                            ->transitionner(
                                $alerte,
                                'en_attente_ressource'
                            );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | HISTORIQUE
                    |--------------------------------------------------------------------------
                    */

                    $this->historiser(
                        $intervention,
                        $ambulancier,
                        $ancienStatut,
                        Intervention::STATUT_REFUSEE,
                        $motif
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | NOTIFICATION
                    |--------------------------------------------------------------------------
                    */

                    $this
                        ->notificationService
                        ->notifierStatutIntervention(
                            $intervention,
                            'L’ambulancier a refusé l’intervention. Une nouvelle ressource sera recherchée selon la priorité des alertes en attente.',
                            'warning'
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | AUDIT
                    |--------------------------------------------------------------------------
                    */

                    $this
                        ->auditService
                        ->enregistrer(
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

                    return $intervention
                        ->refresh();
                },

                attempts:
                    3
            );

        /*
        |--------------------------------------------------------------------------
        | 2. TEMPS RÉEL
        |--------------------------------------------------------------------------
        */

        $this->diffuserMiseAJour(
            $interventionRefusee
        );

        /*
        |--------------------------------------------------------------------------
        | 3. RELANCE FILE
        |--------------------------------------------------------------------------
        */

        $alerte =
            $interventionRefusee
                ->alerte()
                ->first();

        if ($alerte) {
            try {
                $this
                    ->dispatchQueueService
                    ->traiter(
                        alerteAvecAmbulanceExclueId:
                            $alerte->id,

                        ambulancesExclues: [
                            $interventionRefusee
                                ->ambulance_id,
                        ]
                    );

            } catch (Throwable $e) {
                Log::error(
                    'Relance de la file après refus impossible',
                    [
                        'intervention_id' =>
                            $interventionRefusee->id,

                        'alerte_id' =>
                            $interventionRefusee->alerte_id,

                        'ambulance_id' =>
                            $interventionRefusee->ambulance_id,

                        'ambulancier_user_id' =>
                            $ambulancier->id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );
            }
        }

        return $interventionRefusee;
    }

    /*
    |--------------------------------------------------------------------------
    | DÉMARRER
    |--------------------------------------------------------------------------
    */

    public function demarrer(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        return $this->changerStatut(
            intervention:
                $intervention,

            user:
                $ambulancier,

            statutAttendu: [
                Intervention::STATUT_ACCEPTEE,
            ],

            nouveauStatut:
                Intervention::STATUT_EN_ROUTE,

            champDate:
                'depart_at',

            messageNotification:
                'L’ambulance est maintenant en route vers vous.',

            typeNotification:
                'info'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ARRIVER SUR PLACE
    |--------------------------------------------------------------------------
    */

    public function arriverSurPlace(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        return $this->changerStatut(
            intervention:
                $intervention,

            user:
                $ambulancier,

            statutAttendu: [
                Intervention::STATUT_EN_ROUTE,
            ],

            nouveauStatut:
                Intervention::STATUT_SUR_PLACE,

            champDate:
                'arrivee_at',

            messageNotification:
                'L’ambulance est arrivée sur place.',

            typeNotification:
                'success'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PRENDRE EN CHARGE
    |--------------------------------------------------------------------------
    */

    public function prendreEnCharge(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        return $this->changerStatut(
            intervention:
                $intervention,

            user:
                $ambulancier,

            statutAttendu: [
                Intervention::STATUT_SUR_PLACE,
            ],

            nouveauStatut:
                Intervention::STATUT_PRISE_EN_CHARGE,

            champDate:
                'prise_en_charge_at',

            messageNotification:
                'La victime est maintenant prise en charge.',

            typeNotification:
                'success'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | COMMENCER TRANSPORT
    |--------------------------------------------------------------------------
    */

    public function commencerTransport(
        Intervention $intervention,
        User $ambulancier,
        ?string $destination = null
    ): Intervention {
        $destination =
            $destination !== null
                ? trim($destination)
                : null;

        if ($destination === '') {
            $destination =
                null;
        }

        $interventionMiseAJour =
            DB::transaction(
                function () use (
                    $intervention,
                    $ambulancier,
                    $destination
                ) {
                    $intervention =
                        Intervention::query()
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
                        !==
                        Intervention::STATUT_PRISE_EN_CHARGE
                    ) {
                        throw new RuntimeException(
                            'Le transport ne peut commencer qu’après la prise en charge.'
                        );
                    }

                    $ancienStatut =
                        $intervention->statut;

                    $intervention->update([
                        'statut' =>
                            Intervention::STATUT_EN_TRANSPORT,

                        'transport_at' =>
                            now(),

                        'destination' =>
                            $destination,
                    ]);

                    $this->historiser(
                        $intervention,
                        $ambulancier,
                        $ancienStatut,
                        Intervention::STATUT_EN_TRANSPORT,
                        $destination
                            ? "Transport vers {$destination}"
                            : null
                    );

                    $this
                        ->notificationService
                        ->notifierStatutIntervention(
                            $intervention,
                            $destination
                                ? "La victime est en transport vers {$destination}."
                                : 'La victime est actuellement en transport.',
                            'info'
                        );

                    $this
                        ->auditService
                        ->enregistrer(
                            action:
                                'intervention_statut_change',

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
                                    Intervention::STATUT_EN_TRANSPORT,

                                'destination' =>
                                    $destination,
                            ],

                            user:
                                $ambulancier
                        );

                    return $intervention
                        ->refresh();
                },

                attempts:
                    3
            );

        $this->diffuserMiseAJour(
            $interventionMiseAJour
        );

        return $interventionMiseAJour;
    }

    /*
    |--------------------------------------------------------------------------
    | TERMINER
    |--------------------------------------------------------------------------
    */

    public function terminer(
        Intervention $intervention,
        User $ambulancier
    ): Intervention {
        $interventionTerminee =
            DB::transaction(
                function () use (
                    $intervention,
                    $ambulancier
                ) {
                    $intervention =
                        Intervention::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $intervention->id
                            );

                    $this->verifierAmbulancier(
                        $intervention,
                        $ambulancier
                    );

                    if (
                        !in_array(
                            $intervention->statut,
                            [
                                Intervention::STATUT_SUR_PLACE,
                                Intervention::STATUT_PRISE_EN_CHARGE,
                                Intervention::STATUT_EN_TRANSPORT,
                            ],
                            true
                        )
                    ) {
                        throw new RuntimeException(
                            'Cette intervention ne peut pas être terminée depuis son état actuel.'
                        );
                    }

                    $ancienStatut =
                        $intervention->statut;

                    $maintenant =
                        now();

                    /*
                    |--------------------------------------------------------------------------
                    | INTERVENTION
                    |--------------------------------------------------------------------------
                    */

                    $intervention->update([
                        'statut' =>
                            Intervention::STATUT_TERMINEE,

                        'terminee_at' =>
                            $maintenant,
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | AMBULANCE
                    |--------------------------------------------------------------------------
                    */

                    $ambulance =
                        $intervention
                            ->ambulance()
                            ->lockForUpdate()
                            ->first();

                    if ($ambulance) {
                        $ambulance->update([
                            'statut_disponibilite' =>
                                'disponible',

                            'statut' =>
                                'disponible',
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | ALERTE
                    |--------------------------------------------------------------------------
                    */

                    $alerte =
                        $intervention
                            ->alerte()
                            ->lockForUpdate()
                            ->first();

                    if ($alerte) {
                        $this
                            ->alerteWorkflowService
                            ->transitionner(
                                $alerte,
                                'cloturee'
                            );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | HISTORIQUE
                    |--------------------------------------------------------------------------
                    */

                    $this->historiser(
                        $intervention,
                        $ambulancier,
                        $ancienStatut,
                        Intervention::STATUT_TERMINEE,
                        'Intervention terminée.'
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | NOTIFICATION
                    |--------------------------------------------------------------------------
                    */

                    $this
                        ->notificationService
                        ->notifierStatutIntervention(
                            $intervention,
                            'L’intervention est terminée.',
                            'success'
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | AUDIT
                    |--------------------------------------------------------------------------
                    */

                    $this
                        ->auditService
                        ->enregistrer(
                            action:
                                'intervention_terminee',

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
                                    Intervention::STATUT_TERMINEE,
                            ],

                            user:
                                $ambulancier
                        );

                    return $intervention
                        ->refresh();
                },

                attempts:
                    3
            );

        /*
        |--------------------------------------------------------------------------
        | TEMPS RÉEL
        |--------------------------------------------------------------------------
        */

        $this->diffuserMiseAJour(
            $interventionTerminee
        );

        /*
        |--------------------------------------------------------------------------
        | FILE PRIORITAIRE
        |--------------------------------------------------------------------------
        */

        try {
            $this
                ->dispatchQueueService
                ->traiter();

        } catch (Throwable $e) {
            Log::error(
                'Relance de la file après fin d’intervention impossible',
                [
                    'intervention_id' =>
                        $interventionTerminee->id,

                    'alerte_id' =>
                        $interventionTerminee->alerte_id,

                    'ambulance_id' =>
                        $interventionTerminee->ambulance_id,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }

        return $interventionTerminee;
    }

    /*
    |--------------------------------------------------------------------------
    | ANNULER
    |--------------------------------------------------------------------------
    */

    public function annuler(
        Intervention $intervention,
        User $user,
        string $motif
    ): Intervention {
        $motif =
            trim($motif);

        if ($motif === '') {
            $motif =
                'Annulation demandée par l’utilisateur.';
        }

        $interventionAnnulee =
            DB::transaction(
                function () use (
                    $intervention,
                    $user,
                    $motif
                ) {
                    $intervention =
                        Intervention::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $intervention->id
                            );

                    if (
                        !$intervention
                            ->estActive()
                    ) {
                        throw new RuntimeException(
                            'Cette intervention ne peut plus être annulée.'
                        );
                    }

                    $ancienStatut =
                        $intervention->statut;

                    $maintenant =
                        now();

                    /*
                    |--------------------------------------------------------------------------
                    | INTERVENTION
                    |--------------------------------------------------------------------------
                    */

                    $intervention->update([
                        'statut' =>
                            Intervention::STATUT_ANNULEE,

                        'motif_annulation' =>
                            $motif,

                        'annulee_at' =>
                            $maintenant,
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | AMBULANCE
                    |--------------------------------------------------------------------------
                    */

                    $ambulance =
                        $intervention
                            ->ambulance()
                            ->lockForUpdate()
                            ->first();

                    if ($ambulance) {
                        $ambulance->update([
                            'statut_disponibilite' =>
                                'disponible',

                            'statut' =>
                                'disponible',
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | ALERTE
                    |--------------------------------------------------------------------------
                    */

                    $alerte =
                        $intervention
                            ->alerte()
                            ->lockForUpdate()
                            ->first();

                    if ($alerte) {
                        $this
                            ->alerteWorkflowService
                            ->transitionner(
                                $alerte,
                                'annulee'
                            );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | HISTORIQUE
                    |--------------------------------------------------------------------------
                    */

                    $this->historiser(
                        $intervention,
                        $user,
                        $ancienStatut,
                        Intervention::STATUT_ANNULEE,
                        $motif
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | NOTIFICATION
                    |--------------------------------------------------------------------------
                    */

                    $this
                        ->notificationService
                        ->notifierStatutIntervention(
                            $intervention,
                            'L’intervention a été annulée.',
                            'warning'
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | AUDIT
                    |--------------------------------------------------------------------------
                    */

                    $this
                        ->auditService
                        ->enregistrer(
                            action:
                                'intervention_annulee',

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
                                    Intervention::STATUT_ANNULEE,

                                'motif_annulation' =>
                                    $motif,
                            ],

                            user:
                                $user
                        );

                    return $intervention
                        ->refresh();
                },

                attempts:
                    3
            );

        /*
        |--------------------------------------------------------------------------
        | TEMPS RÉEL
        |--------------------------------------------------------------------------
        */

        $this->diffuserMiseAJour(
            $interventionAnnulee
        );

        /*
        |--------------------------------------------------------------------------
        | FILE PRIORITAIRE
        |--------------------------------------------------------------------------
        */

        try {
            $this
                ->dispatchQueueService
                ->traiter();

        } catch (Throwable $e) {
            Log::error(
                'Relance de la file après annulation d’intervention impossible',
                [
                    'intervention_id' =>
                        $interventionAnnulee->id,

                    'alerte_id' =>
                        $interventionAnnulee->alerte_id,

                    'ambulance_id' =>
                        $interventionAnnulee->ambulance_id,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }

        return $interventionAnnulee;
    }

    /*
    |--------------------------------------------------------------------------
    | CHANGEMENT GÉNÉRIQUE DE STATUT
    |--------------------------------------------------------------------------
    */

    protected function changerStatut(
        Intervention $intervention,
        User $user,
        array $statutAttendu,
        string $nouveauStatut,
        string $champDate,
        string $messageNotification,
        string $typeNotification = 'info',
        bool $passerAlerteEnIntervention = false
    ): Intervention {
        $interventionMiseAJour =
            DB::transaction(
                function () use (
                    $intervention,
                    $user,
                    $statutAttendu,
                    $nouveauStatut,
                    $champDate,
                    $messageNotification,
                    $typeNotification,
                    $passerAlerteEnIntervention
                ) {
                    $intervention =
                        Intervention::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $intervention->id
                            );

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

                    $ancienStatut =
                        $intervention->statut;

                    /*
                    |--------------------------------------------------------------------------
                    | INTERVENTION
                    |--------------------------------------------------------------------------
                    */

                    $intervention->update([
                        'statut' =>
                            $nouveauStatut,

                        $champDate =>
                            now(),
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | ALERTE -> EN INTERVENTION
                    |--------------------------------------------------------------------------
                    |
                    | Une alerte devient réellement "en_intervention"
                    | dès que l'ambulancier accepte la mission.
                    |
                    */

                    if ($passerAlerteEnIntervention) {
                        $alerte =
                            $intervention
                                ->alerte()
                                ->lockForUpdate()
                                ->first();

                        if (
                            $alerte
                            &&
                            $alerte->statut_v2
                            === 'affectee'
                        ) {
                            $this
                                ->alerteWorkflowService
                                ->transitionner(
                                    $alerte,
                                    'en_intervention'
                                );
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | HISTORIQUE
                    |--------------------------------------------------------------------------
                    */

                    $this->historiser(
                        $intervention,
                        $user,
                        $ancienStatut,
                        $nouveauStatut
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | NOTIFICATION
                    |--------------------------------------------------------------------------
                    */

                    $this
                        ->notificationService
                        ->notifierStatutIntervention(
                            $intervention,
                            $messageNotification,
                            $typeNotification
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | AUDIT
                    |--------------------------------------------------------------------------
                    */

                    $this
                        ->auditService
                        ->enregistrer(
                            action:
                                'intervention_statut_change',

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
                                    $nouveauStatut,
                            ],

                            user:
                                $user
                        );

                    return $intervention
                        ->refresh();
                },

                attempts:
                    3
            );

        /*
         * Après commit uniquement.
         */
        $this->diffuserMiseAJour(
            $interventionMiseAJour
        );

        return $interventionMiseAJour;
    }

    /*
    |--------------------------------------------------------------------------
    | VÉRIFICATION AMBULANCIER
    |--------------------------------------------------------------------------
    */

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
            (int) $intervention
                ->ambulancier_user_id
            !==
            (int) $user->id
        ) {
            throw new RuntimeException(
                'Cette intervention ne vous est pas affectée.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HISTORIQUE
    |--------------------------------------------------------------------------
    */

    protected function historiser(
        Intervention $intervention,
        ?User $user,
        ?string $ancienStatut,
        string $nouveauStatut,
        ?string $commentaire = null
    ): void {
        $intervention
            ->loadMissing(
                'ambulance'
            );

        $intervention
            ->historique()
            ->create([
                'modifie_par_user_id' =>
                    $user?->id,

                'ancien_statut' =>
                    $ancienStatut,

                'nouveau_statut' =>
                    $nouveauStatut,

                'commentaire' =>
                    $commentaire,

                'latitude' =>
                    $intervention
                        ->ambulance
                        ?->latitude,

                'longitude' =>
                    $intervention
                        ->ambulance
                        ?->longitude,

                'created_at' =>
                    now(),
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS RÉEL
    |--------------------------------------------------------------------------
    */

    protected function diffuserMiseAJour(
        Intervention $intervention
    ): void {
        try {
            $intervention->refresh();

            $intervention->load([
                'alerte.demandeur',
                'alerte.victimeEtudiant.user',
                'ambulance',
                'ambulancier',
            ]);

            $alerte =
                $intervention->alerte;

            if (!$alerte) {
                return;
            }

            broadcast(
                new StatutAlerteChangeEvent(
                    $alerte->refresh(),
                    $intervention
                )
            );

        } catch (Throwable $e) {
            Log::warning(
                'Broadcast intervention V2 impossible',
                [
                    'intervention_id' =>
                        $intervention->id,

                    'alerte_id' =>
                        $intervention->alerte_id,

                    'statut' =>
                        $intervention->statut,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }
    }
}