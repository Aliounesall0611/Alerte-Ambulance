<?php

namespace App\Http\Controllers;

use App\Models\AffectationService;
use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Intervention;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PAGE D'ACCUEIL PUBLIQUE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        /*
         * Un utilisateur déjà connecté doit accéder
         * directement à son espace métier.
         */
        if (auth()->check()) {
            return redirect()
                ->route('dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | FLOTTE
        |--------------------------------------------------------------------------
        */

        $ambulancesTotal =
            Ambulance::count();

        $ambulancesOperationnelles =
            Ambulance::query()
                ->where(
                    'statut_technique',
                    'operationnelle'
                )
                ->count();

        $ambulancesDisponibles =
            Ambulance::disponible()
                ->count();

        $ambulancesEnIntervention =
            Ambulance::query()
                ->where(
                    'statut_disponibilite',
                    'en_intervention'
                )
                ->count();

        $ambulancesIndisponibles =
            Ambulance::query()
                ->where(
                    'statut_disponibilite',
                    'indisponible'
                )
                ->count();

        /*
         * Une ambulance "disponible" n'est pas forcément
         * immédiatement exploitable par le moteur de dispatch.
         *
         * Pour être dispatchable en V2 :
         *
         * - état technique opérationnel ;
         * - disponibilité = disponible ;
         * - GPS renseigné ;
         * - affectation de service active ;
         * - ambulancier actif ;
         * - aucune intervention active.
         */
        $ambulancesDispatchables =
            Ambulance::query()
                ->where(
                    'statut_technique',
                    'operationnelle'
                )
                ->where(
                    'statut_disponibilite',
                    'disponible'
                )
                ->whereNotNull(
                    'latitude'
                )
                ->whereNotNull(
                    'longitude'
                )
                ->whereHas(
                    'affectationsService',
                    function ($query) {
                        $query
                            ->actives()
                            ->whereHas(
                                'ambulancier',
                                function ($query) {
                                    $query->where(
                                        'is_active',
                                        true
                                    );
                                }
                            );
                    }
                )
                ->whereDoesntHave(
                    'interventions',
                    function ($query) {
                        $query->actives();
                    }
                )
                ->count();

        /*
        |--------------------------------------------------------------------------
        | ÉQUIPES
        |--------------------------------------------------------------------------
        */

        $equipesEnService =
            AffectationService::query()
                ->actives()
                ->whereHas(
                    'ambulancier',
                    function ($query) {
                        $query->where(
                            'is_active',
                            true
                        );
                    }
                )
                ->distinct()
                ->count(
                    'ambulancier_user_id'
                );

        /*
        |--------------------------------------------------------------------------
        | INTERVENTIONS
        |--------------------------------------------------------------------------
        */

        $interventionsActives =
            Intervention::actives()
                ->count();

        $interventionsTermineesMois =
            Intervention::terminees()
                ->whereBetween(
                    'terminee_at',
                    [
                        now()
                            ->copy()
                            ->startOfMonth(),

                        now()
                            ->copy()
                            ->endOfMonth(),
                    ]
                )
                ->count();

        /*
        |--------------------------------------------------------------------------
        | ACTIVITÉ RÉCENTE AGRÉGÉE
        |--------------------------------------------------------------------------
        |
        | Aucun nom, aucune localisation et aucune donnée personnelle
        | n'est exposée sur la page publique.
        |--------------------------------------------------------------------------
        */

        $alertes30Jours =
            Alerte::query()
                ->where(
                    'date_heure',
                    '>=',
                    now()
                        ->subDays(30)
                        ->startOfDay()
                )
                ->count();

        /*
        |--------------------------------------------------------------------------
        | TEMPS MOYEN D'AFFECTATION
        |--------------------------------------------------------------------------
        |
        | Ce n'est pas un "temps d'arrivée".
        |
        | Il mesure :
        |
        | alerte créée -> intervention affectée
        |--------------------------------------------------------------------------
        */

        $tempsAffectationMoyen =
            $this
                ->calculerTempsAffectationMoyen();

        /*
        |--------------------------------------------------------------------------
        | RATIOS
        |--------------------------------------------------------------------------
        */

        $tauxFlotteOperationnelle =
            $ambulancesTotal > 0
                ? round(
                    (
                        $ambulancesOperationnelles
                        / $ambulancesTotal
                    )
                    * 100
                )
                : 0;

        $tauxCapaciteMobilisable =
            $ambulancesOperationnelles > 0
                ? round(
                    (
                        $ambulancesDispatchables
                        / $ambulancesOperationnelles
                    )
                    * 100
                )
                : 0;

        /*
        |--------------------------------------------------------------------------
        | GRAPHIQUE DES 7 DERNIERS JOURS
        |--------------------------------------------------------------------------
        */

        $activite7Jours =
            $this
                ->getActivite7Jours();

        /*
        |--------------------------------------------------------------------------
        | DONNÉES DE LA VUE
        |--------------------------------------------------------------------------
        */

        $stats = [
            /*
             * KPIs publics.
             */
            'ambulances_total' =>
                $ambulancesTotal,

            'ambulances_operationnelles' =>
                $ambulancesOperationnelles,

            'ambulances_disponibles' =>
                $ambulancesDisponibles,

            'ambulances_dispatchables' =>
                $ambulancesDispatchables,

            'ambulances_en_intervention' =>
                $ambulancesEnIntervention,

            'ambulances_indisponibles' =>
                $ambulancesIndisponibles,

            'equipes_en_service' =>
                $equipesEnService,

            'interventions_actives' =>
                $interventionsActives,

            'interventions_terminees_mois' =>
                $interventionsTermineesMois,

            'alertes_30_jours' =>
                $alertes30Jours,

            'temps_affectation_moyen' =>
                $tempsAffectationMoyen,

            'taux_flotte_operationnelle' =>
                $tauxFlotteOperationnelle,

            'taux_capacite_mobilisable' =>
                $tauxCapaciteMobilisable,

            /*
             * Graphiques.
             */
            'activite_7_jours' =>
                $activite7Jours,

            'repartition_flotte' => [
                [
                    'label' =>
                        'Disponibles',

                    'value' =>
                        $ambulancesDisponibles,

                    'key' =>
                        'disponible',
                ],

                [
                    'label' =>
                        'En intervention',

                    'value' =>
                        $ambulancesEnIntervention,

                    'key' =>
                        'en_intervention',
                ],

                [
                    'label' =>
                        'Indisponibles',

                    'value' =>
                        $ambulancesIndisponibles,

                    'key' =>
                        'indisponible',
                ],
            ],
        ];

        return view(
            'home',
            compact('stats')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEMPS MOYEN D'AFFECTATION
    |--------------------------------------------------------------------------
    */

    private function calculerTempsAffectationMoyen(): ?float
    {
        $interventions =
            Intervention::query()
                ->whereNotNull(
                    'affectee_at'
                )
                ->where(
                    'affectee_at',
                    '>=',
                    now()
                        ->subDays(30)
                )
                ->with([
                    'alerte:id,date_heure',
                ])
                ->get([
                    'id',
                    'alerte_id',
                    'affectee_at',
                ]);

        $minutes =
            $interventions
                ->map(
                    function (
                        Intervention $intervention
                    ) {
                        if (
                            !$intervention->alerte
                            ||
                            !$intervention
                                ->alerte
                                ->date_heure
                        ) {
                            return null;
                        }

                        $dateAlerte =
                            Carbon::parse(
                                $intervention
                                    ->alerte
                                    ->date_heure
                            );

                        $dateAffectation =
                            Carbon::parse(
                                $intervention
                                    ->affectee_at
                            );

                        /*
                         * Une valeur négative traduirait
                         * une incohérence de données.
                         */
                        if (
                            $dateAffectation
                                ->lt(
                                    $dateAlerte
                                )
                        ) {
                            return null;
                        }

                        return
                            $dateAlerte
                                ->diffInSeconds(
                                    $dateAffectation
                                )
                            / 60;
                    }
                )
                ->filter(
                    fn ($value) =>
                        $value !== null
                )
                ->values();

        if ($minutes->isEmpty()) {
            return null;
        }

        return round(
            $minutes->avg(),
            1
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIVITÉ DES 7 DERNIERS JOURS
    |--------------------------------------------------------------------------
    */

    private function getActivite7Jours(): Collection
    {
        $debut =
            now()
                ->subDays(6)
                ->startOfDay();

        /*
         * DATE() fonctionne avec PostgreSQL, MySQL
         * et SQLite pour ce besoin.
         */
        $alertes =
            Alerte::query()
                ->where(
                    'date_heure',
                    '>=',
                    $debut
                )
                ->selectRaw(
                    'DATE(date_heure) AS date, COUNT(*) AS total'
                )
                ->groupByRaw(
                    'DATE(date_heure)'
                )
                ->get()
                ->mapWithKeys(
                    fn ($item) => [
                        (string) $item->date =>
                            (int) $item->total,
                    ]
                );

        $interventions =
            Intervention::query()
                ->whereNotNull(
                    'affectee_at'
                )
                ->where(
                    'affectee_at',
                    '>=',
                    $debut
                )
                ->selectRaw(
                    'DATE(affectee_at) AS date, COUNT(*) AS total'
                )
                ->groupByRaw(
                    'DATE(affectee_at)'
                )
                ->get()
                ->mapWithKeys(
                    fn ($item) => [
                        (string) $item->date =>
                            (int) $item->total,
                    ]
                );

        return collect(
            range(6, 0)
        )
            ->map(
                function (
                    int $daysAgo
                ) use (
                    $alertes,
                    $interventions
                ) {
                    $date =
                        now()
                            ->subDays(
                                $daysAgo
                            )
                            ->toDateString();

                    return [
                        'date' =>
                            $date,

                        'label' =>
                            Carbon::parse(
                                $date
                            )
                            ->translatedFormat(
                                'D d'
                            ),

                        'alertes' =>
                            (int) $alertes->get(
                                $date,
                                0
                            ),

                        'interventions' =>
                            (int) $interventions->get(
                                $date,
                                0
                            ),
                    ];
                }
            )
            ->values();
    }
}
