<?php

namespace App\Services;

use App\Events\StatutAlerteChangeEvent;
use App\Models\AffectationService;
use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class DispatchService
{
    public function __construct(
        protected NotificationService $notificationService,
        protected AuditService $auditService,
        protected AlerteWorkflowService $alerteWorkflowService
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | DISPATCHER
    |--------------------------------------------------------------------------
    */

    /**
     * Cherche et affecte automatiquement la meilleure ambulance.
     *
     * @param  array<int>  $ambulancesExclues
     */
    public function dispatcher(
        Alerte $alerte,
        array $ambulancesExclues = []
    ): ?Intervention {
        /*
         * Nettoyage des IDs exclus.
         */
        $ambulancesExclues =
            collect($ambulancesExclues)
                ->filter(
                    fn ($id) =>
                        is_numeric($id)
                )
                ->map(
                    fn ($id) =>
                        (int) $id
                )
                ->filter(
                    fn ($id) =>
                        $id > 0
                )
                ->unique()
                ->values()
                ->all();

        /*
        |--------------------------------------------------------------------------
        | 1. GPS obligatoire
        |--------------------------------------------------------------------------
        */

        if (
            $alerte->latitude === null
            || $alerte->longitude === null
        ) {
            throw new RuntimeException(
                'Impossible de dispatcher une alerte sans coordonnées GPS.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Recharger l'alerte
        |--------------------------------------------------------------------------
        */

        $alerte->refresh();

        /*
        |--------------------------------------------------------------------------
        | 3. Alerte finale
        |--------------------------------------------------------------------------
        */

        if (
            $this
                ->alerteWorkflowService
                ->estFinale($alerte)
        ) {
            throw new RuntimeException(
                'Impossible de dispatcher une alerte clôturée ou annulée.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Intervention déjà active
        |--------------------------------------------------------------------------
        |
        | Idempotence.
        */

        $interventionActive =
            $alerte
                ->interventions()
                ->actives()
                ->latest('affectee_at')
                ->first();

        if ($interventionActive) {
            return $interventionActive;
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Passer en dispatch
        |--------------------------------------------------------------------------
        */

        $alerte =
            $this->mettreEnDispatchSiNecessaire(
                $alerte
            );

        /*
        |--------------------------------------------------------------------------
        | 6. Candidats
        |--------------------------------------------------------------------------
        */

        $candidats =
            $this->chercherCandidats(
                $alerte,
                $ambulancesExclues
            );

        /*
        |--------------------------------------------------------------------------
        | 7. Aucune ressource
        |--------------------------------------------------------------------------
        */

        if ($candidats->isEmpty()) {
            $this->mettreEnAttenteRessource(
                $alerte,
                $ambulancesExclues
            );

            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | 8. Trier les candidats
        |--------------------------------------------------------------------------
        */

        $candidats =
            $candidats
                ->sortBy('score_dispatch')
                ->values();

        /*
        |--------------------------------------------------------------------------
        | 9. Essayer les candidats
        |--------------------------------------------------------------------------
        |
        | Une ambulance peut devenir indisponible entre
        | la recherche et le verrouillage transactionnel.
        |
        | On peut donc essayer le candidat suivant.
        */

        $derniereErreur =
            null;

        foreach ($candidats as $candidat) {
            try {
                return $this->creerIntervention(
                    $alerte,
                    $candidat['ambulance'],
                    $candidat['affectation'],
                    $candidat
                );

            } catch (RuntimeException $e) {
                $derniereErreur =
                    $e;

                Log::warning(
                    'Candidat de dispatch devenu indisponible',
                    [
                        'alerte_id' =>
                            $alerte->id,

                        'ambulance_id' =>
                            $candidat[
                                'ambulance'
                            ]->id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );

                /*
                 * Vérifier si un autre processus a finalement
                 * déjà créé une intervention active.
                 */
                $interventionActive =
                    $alerte
                        ->interventions()
                        ->actives()
                        ->latest('affectee_at')
                        ->first();

                if ($interventionActive) {
                    return $interventionActive;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 10. Aucun candidat n'a finalement pu être utilisé
        |--------------------------------------------------------------------------
        */

        $this->mettreEnAttenteRessource(
            $alerte->refresh(),
            $ambulancesExclues
        );

        if ($derniereErreur) {
            Log::warning(
                'Tous les candidats de dispatch ont échoué',
                [
                    'alerte_id' =>
                        $alerte->id,

                    'derniere_erreur' =>
                        $derniereErreur
                            ->getMessage(),
                ]
            );
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | RECHERCHE DES CANDIDATS
    |--------------------------------------------------------------------------
    */

    /**
     * @param  array<int>  $ambulancesExclues
     */
    public function chercherCandidats(
        Alerte $alerte,
        array $ambulancesExclues = []
    ): Collection {
        $ambulances =
            Ambulance::query()
                ->disponible()
                ->when(
                    !empty($ambulancesExclues),
                    function ($query) use (
                        $ambulancesExclues
                    ) {
                        $query->whereNotIn(
                            'id',
                            $ambulancesExclues
                        );
                    }
                )
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get();

        $resultats =
            collect();

        foreach ($ambulances as $ambulance) {
            /*
             * Ambulance déjà occupée.
             */
            if (
                $ambulance
                    ->aUneInterventionActive()
            ) {
                continue;
            }

            /*
             * Affectation de service active.
             */
            $affectation =
                AffectationService::query()
                    ->with('ambulancier')
                    ->where(
                        'ambulance_id',
                        $ambulance->id
                    )
                    ->actives()
                    ->first();

            if (!$affectation) {
                continue;
            }

            $ambulancier =
                $affectation->ambulancier;

            if (!$ambulancier) {
                continue;
            }

            if (!$ambulancier->is_active) {
                continue;
            }

            if (!$ambulancier->isAmbulancier()) {
                continue;
            }

            /*
             * Un ambulancier ne peut avoir
             * qu'une seule intervention active.
             */
            if (
                $ambulancier
                    ->interventions()
                    ->actives()
                    ->exists()
            ) {
                continue;
            }

            /*
             * Distance.
             */
            $distance =
                $this->calculerDistanceKm(
                    (float) $alerte->latitude,
                    (float) $alerte->longitude,
                    (float) $ambulance->latitude,
                    (float) $ambulance->longitude
                );

            /*
             * Durée estimée.
             */
            $dureeEstimee =
                $this->estimerDureeMinutes(
                    $distance
                );

            /*
             * Score.
             */
            $score =
                $this->calculerScore(
                    $ambulance,
                    $distance
                );

            $resultats->push([
                'ambulance' =>
                    $ambulance,

                'affectation' =>
                    $affectation,

                'ambulancier' =>
                    $ambulancier,

                'distance_estimee_km' =>
                    $distance,

                'duree_estimee_min' =>
                    $dureeEstimee,

                'score_dispatch' =>
                    $score,
            ]);
        }

        return $resultats;
    }

    /*
    |--------------------------------------------------------------------------
    | CRÉER L'INTERVENTION
    |--------------------------------------------------------------------------
    */

    protected function creerIntervention(
        Alerte $alerte,
        Ambulance $ambulance,
        AffectationService $affectation,
        array $calcul
    ): Intervention {
        /*
         * Permet d'éviter les notifications
         * et broadcasts en double lorsqu'une
         * autre requête a déjà créé l'intervention.
         */
        $interventionCreee =
            false;

        try {
            $intervention =
                DB::transaction(
                    function () use (
                        $alerte,
                        $ambulance,
                        $affectation,
                        $calcul,
                        &$interventionCreee
                    ) {
                        /*
                         * Verrouiller l'alerte.
                         */
                        $alerteVerrouillee =
                            Alerte::query()
                                ->lockForUpdate()
                                ->findOrFail(
                                    $alerte->id
                                );

                        if (
                            $this
                                ->alerteWorkflowService
                                ->estFinale(
                                    $alerteVerrouillee
                                )
                        ) {
                            throw new RuntimeException(
                                'L’alerte n’est plus disponible pour le dispatch.'
                            );
                        }

                        /*
                         * Vérifier qu'une intervention
                         * active n'est pas apparue.
                         */
                        $interventionExistante =
                            $alerteVerrouillee
                                ->interventions()
                                ->actives()
                                ->latest(
                                    'affectee_at'
                                )
                                ->first();

                        if ($interventionExistante) {
                            return $interventionExistante;
                        }

                        /*
                         * Verrouiller l'ambulance.
                         */
                        $ambulanceVerrouillee =
                            Ambulance::query()
                                ->lockForUpdate()
                                ->findOrFail(
                                    $ambulance->id
                                );

                        if (
                            $ambulanceVerrouillee
                                ->statut_technique
                            !== 'operationnelle'
                        ) {
                            throw new RuntimeException(
                                'L’ambulance sélectionnée n’est plus opérationnelle.'
                            );
                        }

                        if (
                            $ambulanceVerrouillee
                                ->statut_disponibilite
                            !== 'disponible'
                        ) {
                            throw new RuntimeException(
                                'L’ambulance sélectionnée n’est plus disponible.'
                            );
                        }

                        if (
                            $ambulanceVerrouillee
                                ->aUneInterventionActive()
                        ) {
                            throw new RuntimeException(
                                'Cette ambulance possède déjà une intervention active.'
                            );
                        }

                        /*
                         * Verrouiller l'affectation.
                         */
                        $affectationVerrouillee =
                            AffectationService::query()
                                ->lockForUpdate()
                                ->findOrFail(
                                    $affectation->id
                                );

                        $affectationEncoreActive =
                            AffectationService::query()
                                ->where(
                                    'id',
                                    $affectationVerrouillee->id
                                )
                                ->actives()
                                ->exists();

                        if (!$affectationEncoreActive) {
                            throw new RuntimeException(
                                'L’affectation de service n’est plus active.'
                            );
                        }

                        if (
                            (int)
                            $affectationVerrouillee
                                ->ambulance_id
                            !==
                            (int)
                            $ambulanceVerrouillee
                                ->id
                        ) {
                            throw new RuntimeException(
                                'L’affectation de service ne correspond plus à cette ambulance.'
                            );
                        }

                        /*
                         * Verrouiller l'ambulancier.
                         */
                        $ambulancier =
                            User::query()
                                ->lockForUpdate()
                                ->findOrFail(
                                    $affectationVerrouillee
                                        ->ambulancier_user_id
                                );

                        if (!$ambulancier->is_active) {
                            throw new RuntimeException(
                                'L’ambulancier affecté n’est plus actif.'
                            );
                        }

                        if (!$ambulancier->isAmbulancier()) {
                            throw new RuntimeException(
                                'L’utilisateur affecté n’est pas un ambulancier.'
                            );
                        }

                        if (
                            $ambulancier
                                ->interventions()
                                ->actives()
                                ->exists()
                        ) {
                            throw new RuntimeException(
                                'L’ambulancier possède déjà une intervention active.'
                            );
                        }

                        /*
                         * Création.
                         */
                        $maintenant =
                            now();

                        $intervention =
                            Intervention::create([
                                'reference' =>
                                    $this->genererReference(),

                                'alerte_id' =>
                                    $alerteVerrouillee->id,

                                'ambulance_id' =>
                                    $ambulanceVerrouillee->id,

                                'ambulancier_user_id' =>
                                    $ambulancier->id,

                                'affectee_par_user_id' =>
                                    null,

                                'mode_affectation' =>
                                    Intervention::MODE_AUTOMATIQUE,

                                'statut' =>
                                    Intervention::STATUT_AFFECTEE,

                                'score_dispatch' =>
                                    $calcul[
                                        'score_dispatch'
                                    ],

                                'distance_estimee_km' =>
                                    $calcul[
                                        'distance_estimee_km'
                                    ],

                                'duree_estimee_min' =>
                                    $calcul[
                                        'duree_estimee_min'
                                    ],

                                'eta_at' =>
                                    $maintenant
                                        ->copy()
                                        ->addMinutes(
                                            (int) ceil(
                                                $calcul[
                                                    'duree_estimee_min'
                                                ]
                                            )
                                        ),

                                'affectee_at' =>
                                    $maintenant,
                            ]);

                        $interventionCreee =
                            true;

                        /*
                         * Ambulance indisponible.
                         */
                        $ambulanceVerrouillee->update([
                            'statut_disponibilite' =>
                                'en_intervention',

                            /*
                             * Compatibilité V1.
                             */
                            'statut' =>
                                'en_service',
                        ]);

                        /*
                         * Historique.
                         */
                        $intervention
                            ->historique()
                            ->create([
                                'modifie_par_user_id' =>
                                    null,

                                'ancien_statut' =>
                                    null,

                                'nouveau_statut' =>
                                    Intervention::STATUT_AFFECTEE,

                                'commentaire' =>
                                    'Affectation automatique par le moteur de dispatch.',

                                'created_at' =>
                                    $maintenant,
                            ]);

                        /*
                         * Alerte -> affectee.
                         */
                        $alerteVerrouillee =
                            $this
                                ->alerteWorkflowService
                                ->transitionner(
                                    $alerteVerrouillee,
                                    'affectee'
                                );

                        /*
                         * Relations.
                         */
                        $intervention->load([
                            'alerte.demandeur',
                            'alerte.victimeEtudiant.user',
                            'ambulance',
                            'ambulancier',
                        ]);

                        /*
                         * Audit.
                         */
                        $this
                            ->auditService
                            ->enregistrer(
                                action:
                                    'dispatch_automatique',

                                entityType:
                                    'intervention',

                                entityId:
                                    $intervention->id,

                                newValues: [
                                    'alerte_id' =>
                                        $alerteVerrouillee->id,

                                    'ambulance_id' =>
                                        $ambulanceVerrouillee->id,

                                    'ambulancier_user_id' =>
                                        $ambulancier->id,

                                    'score_dispatch' =>
                                        $calcul[
                                            'score_dispatch'
                                        ],

                                    'distance_estimee_km' =>
                                        $calcul[
                                            'distance_estimee_km'
                                        ],

                                    'duree_estimee_min' =>
                                        $calcul[
                                            'duree_estimee_min'
                                        ],
                                ]
                            );

                        return $intervention;
                    },

                    attempts: 3
                );

            /*
            |--------------------------------------------------------------------------
            | APRÈS COMMIT
            |--------------------------------------------------------------------------
            */

            if ($interventionCreee) {
                /*
                 * Notifications persistées.
                 *
                 * Une panne du système de notification
                 * ne doit pas invalider un dispatch
                 * déjà commit.
                 */
                $this->envoyerNotifications(
                    $intervention
                );

                /*
                 * Temps réel.
                 */
                $this->diffuserMiseAJour(
                    $intervention
                );
            }

            return $intervention;

        } catch (QueryException $e) {
            throw new RuntimeException(
                'Le dispatch n’a pas pu être finalisé car une ressource vient probablement d’être affectée à une autre intervention.',
                previous: $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PASSAGE EN DISPATCH
    |--------------------------------------------------------------------------
    */

    protected function mettreEnDispatchSiNecessaire(
        Alerte $alerte
    ): Alerte {
        $alerte->refresh();

        if (
            $alerte->statut_v2
            === 'en_dispatch'
        ) {
            return $alerte;
        }

        if (
            $alerte->statut_v2
            === 'en_attente_ressource'
        ) {
            return $this
                ->alerteWorkflowService
                ->transitionner(
                    $alerte,
                    'en_dispatch'
                );
        }

        if (
            $alerte->statut_v2
            === 'validee'
        ) {
            return $this
                ->alerteWorkflowService
                ->transitionner(
                    $alerte,
                    'en_dispatch'
                );
        }

        if (
            $alerte->statut_v2
            === 'soumise'
        ) {
            throw new RuntimeException(
                'L’alerte doit être validée avant le dispatch.'
            );
        }

        if (
            in_array(
                $alerte->statut_v2,
                [
                    'affectee',
                    'en_intervention',
                ],
                true
            )
        ) {
            throw new RuntimeException(
                "Impossible de lancer un dispatch depuis le statut {$alerte->statut_v2}."
            );
        }

        throw new RuntimeException(
            'État de l’alerte incompatible avec le dispatch.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AUCUNE RESSOURCE
    |--------------------------------------------------------------------------
    */

    /**
     * @param  array<int>  $ambulancesExclues
     */
    protected function mettreEnAttenteRessource(
        Alerte $alerte,
        array $ambulancesExclues = []
    ): void {
        $transitionEffectuee =
            false;

        DB::transaction(
            function () use (
                $alerte,
                $ambulancesExclues,
                &$transitionEffectuee
            ) {
                $alerteVerrouillee =
                    Alerte::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $alerte->id
                        );

                /*
                 * L'état a peut-être changé entre-temps.
                 */
                if (
                    $alerteVerrouillee->statut_v2
                    !== 'en_dispatch'
                ) {
                    return;
                }

                /*
                 * Une intervention a peut-être été créée
                 * par un autre processus.
                 */
                if (
                    $alerteVerrouillee
                        ->interventions()
                        ->actives()
                        ->exists()
                ) {
                    return;
                }

                $this
                    ->alerteWorkflowService
                    ->transitionner(
                        $alerteVerrouillee,
                        'en_attente_ressource'
                    );

                $this
                    ->auditService
                    ->enregistrer(
                        action:
                            'dispatch_sans_ressource',

                        entityType:
                            'alerte',

                        entityId:
                            $alerteVerrouillee->id,

                        newValues: [
                            'statut_v2' =>
                                'en_attente_ressource',

                            'ambulances_exclues' =>
                                array_values(
                                    $ambulancesExclues
                                ),
                        ]
                    );

                $transitionEffectuee =
                    true;
            },
            attempts: 3
        );

        if (!$transitionEffectuee) {
            return;
        }

        $alerte->refresh();

        /*
         * Notification persistée.
         */
        $this->notifierAttenteRessource(
            $alerte
        );

        /*
         * Temps réel.
         */
        $this->diffuserAlerteSansRessource(
            $alerte
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS D'AFFECTATION
    |--------------------------------------------------------------------------
    */

    protected function envoyerNotifications(
        Intervention $intervention
    ): void {
        $intervention->loadMissing([
            'alerte.demandeur',
            'ambulance',
            'ambulancier',
        ]);

        /*
         * Ambulancier.
         */
        if ($intervention->ambulancier) {
            try {
                $this
                    ->notificationService
                    ->notifierAmbulancierAffectation(
                        $intervention
                    );

            } catch (Throwable $e) {
                Log::error(
                    'Notification affectation ambulancier impossible',
                    [
                        'intervention_id' =>
                            $intervention->id,

                        'ambulancier_user_id' =>
                            $intervention
                                ->ambulancier_user_id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );
            }
        }

        /*
         * Demandeur.
         */
        if (
            $intervention->alerte
            && $intervention->alerte->demandeur
        ) {
            try {
                $this
                    ->notificationService
                    ->notifierDemandeurAffectation(
                        $intervention->alerte,
                        $intervention
                    );

            } catch (Throwable $e) {
                Log::error(
                    'Notification affectation demandeur impossible',
                    [
                        'intervention_id' =>
                            $intervention->id,

                        'alerte_id' =>
                            $intervention->alerte_id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATION ATTENTE RESSOURCE
    |--------------------------------------------------------------------------
    */

    protected function notifierAttenteRessource(
        Alerte $alerte
    ): void {
        try {
            $alerte->loadMissing(
                'demandeur'
            );

            $demandeur =
                $alerte->demandeur;

            if (!$demandeur) {
                return;
            }

            $this
                ->notificationService
                ->creer(
                    user:
                        $demandeur,

                    titre:
                        'Recherche d’une ambulance',

                    message:
                        'Aucune ambulance disponible immédiatement. Votre alerte reste prioritaire et une nouvelle recherche sera nécessaire dès qu’une ressource sera disponible.',

                    type:
                        'warning',

                    alerte:
                        $alerte,

                    lien:
                        '/alertes/'
                        . $alerte->id,

                    data: [
                        'statut_v2' =>
                            'en_attente_ressource',
                    ]
                );

        } catch (Throwable $e) {
            Log::error(
                'Notification attente ressource impossible',
                [
                    'alerte_id' =>
                        $alerte->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS RÉEL — AFFECTATION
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

            if (!$intervention->alerte) {
                return;
            }

            broadcast(
                new StatutAlerteChangeEvent(
                    $intervention
                        ->alerte
                        ->refresh(),

                    $intervention
                )
            );

        } catch (Throwable $e) {
            Log::warning(
                'Broadcast dispatch V2 impossible',
                [
                    'intervention_id' =>
                        $intervention->id,

                    'alerte_id' =>
                        $intervention->alerte_id,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS RÉEL — AUCUNE RESSOURCE
    |--------------------------------------------------------------------------
    */

    protected function diffuserAlerteSansRessource(
        Alerte $alerte
    ): void {
        try {
            $alerte->loadMissing([
                'demandeur',
                'victimeEtudiant.user',
            ]);

            /*
             * Aucune intervention contextuelle ici.
             *
             * Cela évite d'envoyer la nouvelle situation
             * à l'ancien ambulancier ayant refusé.
             */
            broadcast(
                new StatutAlerteChangeEvent(
                    $alerte
                )
            );

        } catch (Throwable $e) {
            Log::warning(
                'Broadcast attente ressource impossible',
                [
                    'alerte_id' =>
                        $alerte->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DISTANCE
    |--------------------------------------------------------------------------
    */

    public function calculerDistanceKm(
        float $latitude1,
        float $longitude1,
        float $latitude2,
        float $longitude2
    ): float {
        $rayonTerre =
            6371.0;

        $lat1 =
            deg2rad(
                $latitude1
            );

        $lon1 =
            deg2rad(
                $longitude1
            );

        $lat2 =
            deg2rad(
                $latitude2
            );

        $lon2 =
            deg2rad(
                $longitude2
            );

        $deltaLat =
            $lat2 - $lat1;

        $deltaLon =
            $lon2 - $lon1;

        $a =
            sin(
                $deltaLat / 2
            ) ** 2
            +
            cos($lat1)
            *
            cos($lat2)
            *
            sin(
                $deltaLon / 2
            ) ** 2;

        $a =
            min(
                1.0,
                max(
                    0.0,
                    $a
                )
            );

        $c =
            2
            *
            atan2(
                sqrt($a),
                sqrt(1 - $a)
            );

        return round(
            $rayonTerre * $c,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DURÉE ESTIMÉE
    |--------------------------------------------------------------------------
    */

    protected function estimerDureeMinutes(
        float $distanceKm
    ): float {
        /*
         * Première approximation :
         * vitesse moyenne 30 km/h.
         */
        $vitesseMoyenneKmH =
            30.0;

        if ($distanceKm <= 0) {
            return 1.0;
        }

        return max(
            1.0,
            round(
                (
                    $distanceKm
                    / $vitesseMoyenneKmH
                )
                * 60,
                2
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCORE
    |--------------------------------------------------------------------------
    */

    protected function calculerScore(
        Ambulance $ambulance,
        float $distanceKm
    ): float {
        /*
         * Distance :
         * 1 km = 10 points.
         */
        $score =
            $distanceKm * 10;

        /*
         * GPS absent ou ancien.
         */
        if (
            !$ambulance
                ->position_updated_at
        ) {
            $score += 25;

        } elseif (
            $ambulance
                ->position_updated_at
                ->lt(
                    now()
                        ->subMinutes(5)
                )
        ) {
            $score += 15;
        }

        /*
         * Maintenance proche.
         */
        if (
            $ambulance
                ->prochaine_maintenance
            &&
            $ambulance
                ->prochaine_maintenance
                ->lte(
                    now()
                        ->addDays(7)
                )
        ) {
            $score += 10;
        }

        return round(
            $score,
            3
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RÉFÉRENCE
    |--------------------------------------------------------------------------
    */

    protected function genererReference(): string
    {
        do {
            $reference =
                'INT-'
                . now()->format('Ymd')
                . '-'
                . strtoupper(
                    substr(
                        bin2hex(
                            random_bytes(4)
                        ),
                        0,
                        8
                    )
                );

        } while (
            Intervention::query()
                ->where(
                    'reference',
                    $reference
                )
                ->exists()
        );

        return $reference;
    }
}
