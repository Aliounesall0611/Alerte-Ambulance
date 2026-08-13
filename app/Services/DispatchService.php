<?php

namespace App\Services;

use App\Models\AffectationService;
use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DispatchService
{
    public function __construct(
        protected NotificationService $notificationService,
        protected AuditService $auditService,
        protected AlerteWorkflowService $alerteWorkflowService
    ) {
    }

    /**
     * Cherche et affecte automatiquement la meilleure ambulance.
     */
    public function dispatcher( Alerte $alerte,
    array $ambulancesExclues = []): ?Intervention
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Vérifier les coordonnées GPS de l'alerte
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
        | 2. Une alerte finale ne peut plus être dispatchée
        |--------------------------------------------------------------------------
        */

        if (
            $this->alerteWorkflowService
                ->estFinale($alerte)
        ) {
            throw new RuntimeException(
                'Impossible de dispatcher une alerte clôturée ou annulée.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Vérifier s'il existe déjà une intervention active
        |--------------------------------------------------------------------------
        */

        $interventionActive = $alerte
            ->interventions()
            ->actives()
            ->latest('affectee_at')
            ->first();

        if ($interventionActive) {
            return $interventionActive;
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Mettre l'alerte en dispatch
        |--------------------------------------------------------------------------
        */

        $alerte = $this->mettreEnDispatchSiNecessaire(
            $alerte
        );

        /*
        |--------------------------------------------------------------------------
        | 5. Chercher les ressources disponibles
        |--------------------------------------------------------------------------
        */

        $candidats = $this->chercherCandidats(
            $alerte,
    $ambulancesExclues
        );

        /*
        |--------------------------------------------------------------------------
        | 6. Aucune ressource disponible
        |--------------------------------------------------------------------------
        */

        if ($candidats->isEmpty()) {
            $this->mettreEnAttenteRessource(
                $alerte
            );

            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | 7. Sélectionner le meilleur candidat
        |--------------------------------------------------------------------------
        */

        $meilleur = $candidats
            ->sortBy('score_dispatch')
            ->first();

        if (!$meilleur) {
            $this->mettreEnAttenteRessource(
                $alerte
            );

            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | 8. Créer l'intervention
        |--------------------------------------------------------------------------
        */

        return $this->creerIntervention(
            $alerte,
            $meilleur['ambulance'],
            $meilleur['affectation'],
            $meilleur
        );
    }

    /**
     * Cherche les ambulances pouvant prendre en charge l'alerte.
     */
    public function chercherCandidats(
        Alerte $alerte,
    array $ambulancesExclues = []
    ): Collection {
        /*
        |--------------------------------------------------------------------------
        | Ambulances techniquement opérationnelles et disponibles
        |--------------------------------------------------------------------------
        */

         $ambulances = Ambulance::query()
    ->disponible()
    ->when(
        !empty($ambulancesExclues),
        function ($query) use ($ambulancesExclues) {
            $query->whereNotIn(
                'id',
                $ambulancesExclues
            );
        }
    )
    ->whereNotNull('latitude')
    ->whereNotNull('longitude')
    ->get();
        $resultats = collect();

        foreach ($ambulances as $ambulance) {
            /*
            |--------------------------------------------------------------------------
            | L'ambulance ne doit pas avoir d'intervention active
            |--------------------------------------------------------------------------
            */

            if ($ambulance->aUneInterventionActive()) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Chercher l'affectation de service active
            |--------------------------------------------------------------------------
            */

            $affectation = AffectationService::query()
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

            $ambulancier = $affectation->ambulancier;

            /*
            |--------------------------------------------------------------------------
            | Vérifier l'ambulancier
            |--------------------------------------------------------------------------
            */

            if (!$ambulancier) {
                continue;
            }

            if (!$ambulancier->is_active) {
                continue;
            }

            if (!$ambulancier->isAmbulancier()) {
                continue;
            }

            if (
                $ambulancier
                    ->interventions()
                    ->actives()
                    ->exists()
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Calculer la distance
            |--------------------------------------------------------------------------
            */

            $distance = $this->calculerDistanceKm(
                (float) $alerte->latitude,
                (float) $alerte->longitude,
                (float) $ambulance->latitude,
                (float) $ambulance->longitude
            );

            /*
            |--------------------------------------------------------------------------
            | Calculer la durée estimée
            |--------------------------------------------------------------------------
            */

            $dureeEstimee =
                $this->estimerDureeMinutes(
                    $distance
                );

            /*
            |--------------------------------------------------------------------------
            | Calculer le score de dispatch
            |--------------------------------------------------------------------------
            */

            $score = $this->calculerScore(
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

    /**
     * Crée réellement l'intervention.
     */
    protected function creerIntervention(
        Alerte $alerte,
        Ambulance $ambulance,
        AffectationService $affectation,
        array $calcul
    ): Intervention {
        try {
            /*
            |--------------------------------------------------------------------------
            | Toute la partie base de données est transactionnelle
            |--------------------------------------------------------------------------
            */

            $intervention = DB::transaction(
                function () use (
                    $alerte,
                    $ambulance,
                    $affectation,
                    $calcul
                ) {
                    /*
                    |--------------------------------------------------------------------------
                    | 1. Verrouiller l'alerte
                    |--------------------------------------------------------------------------
                    */

                    $alerteVerrouillee =
                        Alerte::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $alerte->id
                            );

                    /*
                    |--------------------------------------------------------------------------
                    | 2. Vérifier que l'alerte n'est pas devenue finale
                    |--------------------------------------------------------------------------
                    */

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
                    |--------------------------------------------------------------------------
                    | 3. Vérifier qu'une intervention active n'est pas apparue
                    |--------------------------------------------------------------------------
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
                    |--------------------------------------------------------------------------
                    | 4. Verrouiller l'ambulance
                    |--------------------------------------------------------------------------
                    */

                    $ambulanceVerrouillee =
                        Ambulance::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $ambulance->id
                            );

                    /*
                    |--------------------------------------------------------------------------
                    | 5. Vérifier le statut technique
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $ambulanceVerrouillee
                            ->statut_technique
                        !== 'operationnelle'
                    ) {
                        throw new RuntimeException(
                            'L’ambulance sélectionnée n’est plus opérationnelle.'
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | 6. Vérifier la disponibilité
                    |--------------------------------------------------------------------------
                    */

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
                    |--------------------------------------------------------------------------
                    | 7. Verrouiller l'affectation de service
                    |--------------------------------------------------------------------------
                    */

                    $affectationVerrouillee =
                        AffectationService::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $affectation->id
                            );

                    /*
                    |--------------------------------------------------------------------------
                    | 8. Vérifier que l'affectation est toujours active
                    |--------------------------------------------------------------------------
                    */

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

                    /*
                    |--------------------------------------------------------------------------
                    | 9. Vérifier la correspondance ambulance / affectation
                    |--------------------------------------------------------------------------
                    */

                    if (
                        (int) $affectationVerrouillee
                            ->ambulance_id
                        !==
                        (int) $ambulanceVerrouillee
                            ->id
                    ) {
                        throw new RuntimeException(
                            'L’affectation de service ne correspond plus à cette ambulance.'
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | 10. Verrouiller l'ambulancier
                    |--------------------------------------------------------------------------
                    */

                    $ambulancier =
                        User::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $affectationVerrouillee
                                    ->ambulancier_user_id
                            );

                    /*
                    |--------------------------------------------------------------------------
                    | 11. Vérifier l'ambulancier
                    |--------------------------------------------------------------------------
                    */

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
                    |--------------------------------------------------------------------------
                    | 12. Créer l'intervention
                    |--------------------------------------------------------------------------
                    */

                    $maintenant = now();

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

                            /*
                             * NULL car l'affectation est automatique.
                             */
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

                    /*
                    |--------------------------------------------------------------------------
                    | 13. Rendre l'ambulance indisponible
                    |--------------------------------------------------------------------------
                    */

                    $ambulanceVerrouillee
                        ->update([
                            /*
                             * V2
                             */
                            'statut_disponibilite' =>
                                'en_intervention',

                            /*
                             * Compatibilité V1
                             */
                            'statut' =>
                                'en_service',
                        ]);

                    /*
                    |--------------------------------------------------------------------------
                    | 14. Créer l'historique
                    |--------------------------------------------------------------------------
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
                    |--------------------------------------------------------------------------
                    | 15. Faire passer l'alerte à "affectee"
                    |--------------------------------------------------------------------------
                    */

                    $alerteVerrouillee =
                        $this
                            ->alerteWorkflowService
                            ->transitionner(
                                $alerteVerrouillee,
                                'affectee'
                            );

                    /*
                    |--------------------------------------------------------------------------
                    | 16. Charger les relations
                    |--------------------------------------------------------------------------
                    */

                    $intervention->load([
                        'alerte.demandeur',
                        'ambulance',
                        'ambulancier',
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | 17. Journal d'audit
                    |--------------------------------------------------------------------------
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
            | Notifications APRÈS validation de la transaction
            |--------------------------------------------------------------------------
            */

            $this->envoyerNotifications(
                $intervention
            );

            return $intervention;

        } catch (QueryException $e) {
            /*
            |--------------------------------------------------------------------------
            | Protection supplémentaire contre les conflits concurrents
            |--------------------------------------------------------------------------
            */

            throw new RuntimeException(
                'Le dispatch n’a pas pu être finalisé car une ressource vient probablement d’être affectée à une autre intervention.',
                previous: $e
            );
        }
    }

    /**
     * Place l'alerte dans l'état "en_dispatch".
     */
    protected function mettreEnDispatchSiNecessaire(
        Alerte $alerte
    ): Alerte {
        /*
         * Déjà en dispatch.
         */
        if (
            $alerte->statut_v2
            === 'en_dispatch'
        ) {
            return $alerte;
        }

        /*
         * Nouvelle tentative après manque de ressources.
         */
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

        /*
         * Cas normal.
         */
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

        /*
         * L'alerte n'a pas encore été validée.
         */
        if (
            $alerte->statut_v2
            === 'soumise'
        ) {
            throw new RuntimeException(
                'L’alerte doit être validée avant le dispatch.'
            );
        }

        /*
         * Une alerte déjà affectée / en intervention ne peut pas
         * déclencher un nouveau dispatch directement.
         */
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

    /**
     * Place une alerte en attente lorsqu'aucune ressource
     * n'est disponible.
     */
    protected function mettreEnAttenteRessource(
        Alerte $alerte
    ): void {
        $alerte->refresh();

        if (
            $alerte->statut_v2
            !== 'en_dispatch'
        ) {
            return;
        }

        $this
            ->alerteWorkflowService
            ->transitionner(
                $alerte,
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
                    $alerte->id,

                newValues: [
                    'statut_v2' =>
                        'en_attente_ressource',
                ]
            );
    }

    /**
     * Envoie les notifications après la transaction.
     */
    protected function envoyerNotifications(
        Intervention $intervention
    ): void {
        $intervention->loadMissing([
            'alerte.demandeur',
            'ambulance',
            'ambulancier',
        ]);

        $this
            ->notificationService
            ->notifierAmbulancierAffectation(
                $intervention
            );

        $this
            ->notificationService
            ->notifierDemandeurAffectation(
                $intervention->alerte,
                $intervention
            );
    }

    /**
     * Calcule la distance entre deux coordonnées GPS
     * avec la formule de Haversine.
     */
    public function calculerDistanceKm(
        float $latitude1,
        float $longitude1,
        float $latitude2,
        float $longitude2
    ): float {
        $rayonTerre = 6371.0;

        $lat1 = deg2rad(
            $latitude1
        );

        $lon1 = deg2rad(
            $longitude1
        );

        $lat2 = deg2rad(
            $latitude2
        );

        $lon2 = deg2rad(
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

        /*
         * Protection contre les petits dépassements
         * dus aux calculs flottants.
         */
        $a = min(
            1.0,
            max(
                0.0,
                $a
            )
        );

        $c = 2 * atan2(
            sqrt($a),
            sqrt(1 - $a)
        );

        return round(
            $rayonTerre * $c,
            2
        );
    }

    /**
     * Estime le temps de trajet.
     */
    protected function estimerDureeMinutes(
        float $distanceKm
    ): float {
        /*
         * Première approximation :
         * vitesse moyenne = 30 km/h.
         */
        $vitesseMoyenneKmH = 30.0;

        if ($distanceKm <= 0) {
            return 1.0;
        }

        return max(
            1.0,
            round(
                ($distanceKm / $vitesseMoyenneKmH)
                * 60,
                2
            )
        );
    }

    /**
     * Calcule le score utilisé pour classer les ambulances.
     *
     * Plus le score est petit,
     * meilleure est la ressource.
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
        |--------------------------------------------------------------------------
        | Pénalité GPS
        |--------------------------------------------------------------------------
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
        |--------------------------------------------------------------------------
        | Pénalité maintenance proche
        |--------------------------------------------------------------------------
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

    /**
     * Génère une référence unique.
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
