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
        protected DispatchService $dispatchService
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
            intervention: $intervention,
            user: $ambulancier,
            statutAttendu: [
                Intervention::STATUT_AFFECTEE,
            ],
            nouveauStatut: 'acceptee',
            champDate: 'acceptee_at',
            messageNotification:
                'L’ambulancier a accepté votre demande.',
            typeNotification: 'success'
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
        $motif = trim($motif);

        if ($motif === '') {
            throw new RuntimeException(
                'Le motif du refus est obligatoire.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 1. ENREGISTRER LE REFUS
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

                /*
                 * Vérifier que l'intervention appartient
                 * bien à l'ambulancier connecté.
                 */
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

                $maintenant =
                    now();

                /*
                 * Refuser l'intervention.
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
                 * Libérer l'ambulance.
                 */
                $ambulance =
                    $intervention
                        ->ambulance()
                        ->lockForUpdate()
                        ->first();

                if ($ambulance) {
                    $ambulance->update([
                        /*
                         * V2
                         */
                        'statut_disponibilite' =>
                            'disponible',

                        /*
                         * Compatibilité V1
                         */
                        'statut' =>
                            'disponible',
                    ]);
                }

                /*
                 * L'alerte n'est PAS annulée.
                 *
                 * Elle retourne dans le moteur
                 * de dispatch.
                 */
                $alerte =
                    $intervention
                        ->alerte()
                        ->lockForUpdate()
                        ->first();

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
                 * Notification persistée
                 * destinée au demandeur.
                 */
                $this
                    ->notificationService
                    ->notifierStatutIntervention(
                        $intervention,
                        'L’ambulancier a refusé l’intervention. Une nouvelle ambulance est recherchée automatiquement.',
                        'warning'
                    );

                /*
                 * Audit.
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

                return $intervention->refresh();
            },
            attempts: 3
        );

        /*
        |--------------------------------------------------------------------------
        | 2. DIFFUSER LE REFUS APRÈS COMMIT
        |--------------------------------------------------------------------------
        */

        $this->diffuserMiseAJour(
            $interventionRefusee
        );

        /*
        |--------------------------------------------------------------------------
        | 3. RÉCUPÉRER L'ALERTE
        |--------------------------------------------------------------------------
        */

        $alerte =
            $interventionRefusee
                ->alerte()
                ->first();

        if (!$alerte) {
            return $interventionRefusee;
        }

        /*
        |--------------------------------------------------------------------------
        | 4. REDISPATCH
        |--------------------------------------------------------------------------
        |
        | IMPORTANT :
        |
        | DispatchService est désormais responsable de :
        |
        | - rechercher une nouvelle ambulance ;
        | - créer la nouvelle intervention ;
        | - passer l'alerte à "affectee" ;
        | - créer les notifications d'affectation ;
        | - diffuser l'affectation Pusher ;
        | - gérer le cas "en_attente_ressource" ;
        | - diffuser également ce cas.
        |
        | InterventionService ne doit donc rien dupliquer ici.
        |
        */

        try {
            $this
                ->dispatchService
                ->dispatcher(
                    $alerte,
                    [
                        $interventionRefusee
                            ->ambulance_id,
                    ]
                );

        } catch (Throwable $e) {
            /*
             * Le refus est déjà enregistré.
             *
             * Une erreur technique du moteur de dispatch
             * ne doit pas faire croire que le refus
             * n'a pas été pris en compte.
             */
            Log::error(
                'Redispatch après refus impossible',
                [
                    'intervention_id' =>
                        $interventionRefusee->id,

                    'alerte_id' =>
                        $interventionRefusee->alerte_id,

                    'ambulancier_user_id' =>
                        $ambulancier->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }

        /*
         * Le contrat de la méthode reste :
         * retourner l'intervention qui vient d'être refusée.
         */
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
            intervention: $intervention,
            user: $ambulancier,
            statutAttendu: [
                'acceptee',
            ],
            nouveauStatut: 'en_route',
            champDate: 'depart_at',
            messageNotification:
                'L’ambulance est maintenant en route vers vous.',
            typeNotification: 'info'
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
            intervention: $intervention,
            user: $ambulancier,
            statutAttendu: [
                'en_route',
            ],
            nouveauStatut: 'sur_place',
            champDate: 'arrivee_at',
            messageNotification:
                'L’ambulance est arrivée sur place.',
            typeNotification: 'success'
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
            intervention: $intervention,
            user: $ambulancier,
            statutAttendu: [
                'sur_place',
            ],
            nouveauStatut: 'prise_en_charge',
            champDate: 'prise_en_charge_at',
            messageNotification:
                'La victime est maintenant prise en charge.',
            typeNotification: 'success'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | COMMENCER LE TRANSPORT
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
            $destination = null;
        }

        $interventionMiseAJour = DB::transaction(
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
                    !== 'prise_en_charge'
                ) {
                    throw new RuntimeException(
                        'Le transport ne peut commencer qu’après la prise en charge.'
                    );
                }

                $ancienStatut =
                    $intervention->statut;

                $intervention->update([
                    'statut' =>
                        'en_transport',

                    'transport_at' =>
                        now(),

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
                                'en_transport',

                            'destination' =>
                                $destination,
                        ],

                        user:
                            $ambulancier
                    );

                return $intervention->refresh();
            },
            attempts: 3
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
        $interventionTerminee = DB::transaction(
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

                $ancienStatut =
                    $intervention->statut;

                $maintenant =
                    now();

                $intervention->update([
                    'statut' =>
                        'terminee',

                    'terminee_at' =>
                        $maintenant,
                ]);

                /*
                 * Libérer l'ambulance.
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

                        /*
                         * Compatibilité V1.
                         */
                        'statut' =>
                            'disponible',
                    ]);
                }

                /*
                 * Clôturer l'alerte.
                 */
                $alerte =
                    $intervention
                        ->alerte()
                        ->lockForUpdate()
                        ->first();

                if ($alerte) {
                    $alerte->update([
                        /*
                         * Compatibilité V1
                         */
                        'statut' =>
                            'terminee',

                        'terminee_at' =>
                            $maintenant,

                        /*
                         * V2
                         */
                        'statut_v2' =>
                            'cloturee',

                        'cloturee_at' =>
                            $maintenant,
                    ]);
                }

                $this->historiser(
                    $intervention,
                    $ambulancier,
                    $ancienStatut,
                    'terminee',
                    'Intervention terminée.'
                );

                $this
                    ->notificationService
                    ->notifierStatutIntervention(
                        $intervention,
                        'L’intervention est terminée.',
                        'success'
                    );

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
                                'terminee',
                        ],

                        user:
                            $ambulancier
                    );

                return $intervention->refresh();
            },
            attempts: 3
        );

        $this->diffuserMiseAJour(
            $interventionTerminee
        );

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

        $interventionAnnulee = DB::transaction(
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

                if (!$intervention->estActive()) {
                    throw new RuntimeException(
                        'Cette intervention ne peut plus être annulée.'
                    );
                }

                $ancienStatut =
                    $intervention->statut;

                $maintenant =
                    now();

                $intervention->update([
                    'statut' =>
                        'annulee',

                    'motif_annulation' =>
                        $motif,

                    'annulee_at' =>
                        $maintenant,
                ]);

                /*
                 * Libérer l'ambulance.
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

                        /*
                         * Compatibilité V1.
                         */
                        'statut' =>
                            'disponible',
                    ]);
                }

                /*
                 * Annuler l'alerte.
                 */
                $alerte =
                    $intervention
                        ->alerte()
                        ->lockForUpdate()
                        ->first();

                if ($alerte) {
                    $alerte->update([
                        /*
                         * Compatibilité V1.
                         */
                        'statut' =>
                            'annulee',

                        /*
                         * V2.
                         */
                        'statut_v2' =>
                            'annulee',

                        'annulee_at' =>
                            $maintenant,
                    ]);
                }

                $this->historiser(
                    $intervention,
                    $user,
                    $ancienStatut,
                    'annulee',
                    $motif
                );

                $this
                    ->notificationService
                    ->notifierStatutIntervention(
                        $intervention,
                        'L’intervention a été annulée.',
                        'warning'
                    );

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
                                'annulee',

                            'motif_annulation' =>
                                $motif,
                        ],

                        user:
                            $user
                    );

                return $intervention->refresh();
            },
            attempts: 3
        );

        $this->diffuserMiseAJour(
            $interventionAnnulee
        );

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
        string $typeNotification = 'info'
    ): Intervention {
        $interventionMiseAJour = DB::transaction(
            function () use (
                $intervention,
                $user,
                $statutAttendu,
                $nouveauStatut,
                $champDate,
                $messageNotification,
                $typeNotification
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

                $intervention->update([
                    'statut' =>
                        $nouveauStatut,

                    $champDate =>
                        now(),
                ]);

                $this->historiser(
                    $intervention,
                    $user,
                    $ancienStatut,
                    $nouveauStatut
                );

                $this
                    ->notificationService
                    ->notifierStatutIntervention(
                        $intervention,
                        $messageNotification,
                        $typeNotification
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
                                $nouveauStatut,
                        ],

                        user:
                            $user
                    );

                return $intervention->refresh();
            },
            attempts: 3
        );

        /*
         * Broadcast uniquement après validation
         * de la transaction.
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
            (int) $intervention->ambulancier_user_id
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
            ->loadMissing('ambulance');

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
            /*
             * Le temps réel reste complémentaire.
             *
             * Une panne Pusher ne doit jamais
             * invalider une transition déjà commitée.
             */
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
