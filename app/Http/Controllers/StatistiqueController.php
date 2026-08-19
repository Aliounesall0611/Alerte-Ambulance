<?php

namespace App\Http\Controllers;

use App\Services\StatisticsExcelExportService;
use App\Support\SafeSqlIdentifier;
use App\Models\AffectationService;
use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Etudiant;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class StatistiqueController extends Controller
{
    /**
     * Colonnes autorisées dans les expressions SQL statistiques internes.
     * Les noms de colonnes ne peuvent pas être liés par PDO comme les valeurs.
     */
    private const SQL_DATE_COLUMNS = [
        'date_heure',
        'affectee_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | PAGE PRINCIPALE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $stats = $this->buildStats();

        return view(
            'statistiques',
            compact('stats')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES V2
    |--------------------------------------------------------------------------
    */

    private function getAlerteStats(
        int $periode = 30
    ): array {
        $periode = max(
            1,
            min($periode, 365)
        );

        $debutPeriode =
            now()
                ->subDays($periode - 1)
                ->startOfDay();

        $debutMois =
            now()
                ->copy()
                ->startOfMonth();

        $finMois =
            now()
                ->copy()
                ->endOfMonth();

        $debutMoisPrecedent =
            now()
                ->copy()
                ->subMonthNoOverflow()
                ->startOfMonth();

        $finMoisPrecedent =
            now()
                ->copy()
                ->subMonthNoOverflow()
                ->endOfMonth();

        $alertesMois =
            Alerte::query()
                ->whereBetween(
                    'date_heure',
                    [
                        $debutMois,
                        $finMois,
                    ]
                )
                ->count();

        $alertesMoisPrecedent =
            Alerte::query()
                ->whereBetween(
                    'date_heure',
                    [
                        $debutMoisPrecedent,
                        $finMoisPrecedent,
                    ]
                )
                ->count();

        return [
            'total' =>
                Alerte::count(),

            'en_cours' =>
                $this
                    ->alertesActivesQuery()
                    ->count(),

            'terminees' =>
                $this
                    ->alertesClotureesQuery()
                    ->count(),

            'annulees' =>
                $this
                    ->alertesAnnuleesQuery()
                    ->count(),

            'critiques_actives' =>
                $this
                    ->alertesActivesQuery()
                    ->where(
                        function (Builder $query) {
                            $query
                                ->where(
                                    'niveau_evalue',
                                    'critique'
                                )
                                ->orWhere(
                                    function (
                                        Builder $query
                                    ) {
                                        $query
                                            ->whereNull(
                                                'niveau_evalue'
                                            )
                                            ->where(
                                                'niveau_signale',
                                                'critique'
                                            );
                                    }
                                );
                        }
                    )
                    ->count(),

            'aujourdhui' =>
                Alerte::query()
                    ->whereDate(
                        'date_heure',
                        today()
                    )
                    ->count(),

            'semaine' =>
                Alerte::query()
                    ->whereBetween(
                        'date_heure',
                        [
                            now()
                                ->copy()
                                ->startOfWeek(),

                            now()
                                ->copy()
                                ->endOfWeek(),
                        ]
                    )
                    ->count(),

            'mois' =>
                $alertesMois,

            'mois_precedent' =>
                $alertesMoisPrecedent,

            'variation_mois' =>
                $this->calculerVariation(
                    $alertesMois,
                    $alertesMoisPrecedent
                ),

            'par_statut' =>
                $this
                    ->getAlertesParStatut(),

            'par_niveau' =>
                $this
                    ->getAlertesParNiveau(),

            'par_jour' =>
                $this
                    ->getAlerteParJour(
                        $debutPeriode
                    ),

            'par_heure' =>
                $this
                    ->getAlertesParHeure(),

            'par_jour_semaine' =>
                $this
                    ->getAlertesParJourSemaine(),

            'periode' =>
                $periode,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES ACTIVES
    |--------------------------------------------------------------------------
    |
    | V2 prioritaire.
    |
    | Le fallback V1 n'est utilisé que si statut_v2 est NULL.
    |--------------------------------------------------------------------------
    */

    private function alertesActivesQuery(): Builder
    {
        return Alerte::query()
            ->where(
                function (
                    Builder $query
                ) {
                    $query
                        ->where(
                            function (
                                Builder $query
                            ) {
                                $query
                                    ->whereNotNull(
                                        'statut_v2'
                                    )
                                    ->whereNotIn(
                                        'statut_v2',
                                        [
                                            'cloturee',
                                            'annulee',
                                        ]
                                    );
                            }
                        )
                        ->orWhere(
                            function (
                                Builder $query
                            ) {
                                $query
                                    ->whereNull(
                                        'statut_v2'
                                    )
                                    ->where(
                                        function (
                                            Builder $query
                                        ) {
                                            $query
                                                ->whereNull(
                                                    'statut'
                                                )
                                                ->orWhereNotIn(
                                                    'statut',
                                                    [
                                                        'terminee',
                                                        'annulee',
                                                    ]
                                                );
                                        }
                                    );
                            }
                        );
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES CLÔTURÉES
    |--------------------------------------------------------------------------
    */

    private function alertesClotureesQuery(): Builder
    {
        return Alerte::query()
            ->where(
                function (
                    Builder $query
                ) {
                    $query
                        ->where(
                            'statut_v2',
                            'cloturee'
                        )
                        ->orWhere(
                            function (
                                Builder $query
                            ) {
                                $query
                                    ->whereNull(
                                        'statut_v2'
                                    )
                                    ->where(
                                        'statut',
                                        'terminee'
                                    );
                            }
                        );
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES ANNULÉES
    |--------------------------------------------------------------------------
    */

    private function alertesAnnuleesQuery(): Builder
    {
        return Alerte::query()
            ->where(
                function (
                    Builder $query
                ) {
                    $query
                        ->where(
                            'statut_v2',
                            'annulee'
                        )
                        ->orWhere(
                            function (
                                Builder $query
                            ) {
                                $query
                                    ->whereNull(
                                        'statut_v2'
                                    )
                                    ->where(
                                        'statut',
                                        'annulee'
                                    );
                            }
                        );
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES PAR STATUT
    |--------------------------------------------------------------------------
    */

    private function getAlertesParStatut(): Collection
    {
        $raw =
            Alerte::query()
                ->select([
                    'statut_v2',
                    'statut',
                ])
                ->selectRaw(
                    'COUNT(*) AS total'
                )
                ->groupBy(
                    'statut_v2',
                    'statut'
                )
                ->get();

        $counts =
            collect();

        foreach ($raw as $item) {
            $statut =
                $item->statut_v2
                ?: $this
                    ->normaliserStatutLegacy(
                        $item->statut
                    );

            $counts->put(
                $statut,
                (int) $counts->get(
                    $statut,
                    0
                )
                + (int) $item->total
            );
        }

        $ordre = [
            'soumise',
            'validee',
            'en_dispatch',
            'en_attente_ressource',
            'affectee',
            'en_intervention',
            'cloturee',
            'annulee',
        ];

        $result =
            collect($ordre)
                ->map(
                    fn (string $statut) => [
                        'statut' =>
                            $statut,

                        'label' =>
                            $this
                                ->labelStatutAlerte(
                                    $statut
                                ),

                        'total' =>
                            (int) $counts->get(
                                $statut,
                                0
                            ),
                    ]
                );

        /*
         * Conserver également un éventuel statut non reconnu.
         */
        $extras =
            $counts
                ->keys()
                ->diff($ordre)
                ->map(
                    fn ($statut) => [
                        'statut' =>
                            $statut,

                        'label' =>
                            ucfirst(
                                str_replace(
                                    '_',
                                    ' ',
                                    (string) $statut
                                )
                            ),

                        'total' =>
                            (int) $counts->get(
                                $statut,
                                0
                            ),
                    ]
                );

        return $result
            ->concat($extras)
            ->values();
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES PAR NIVEAU
    |--------------------------------------------------------------------------
    */

    private function getAlertesParNiveau(): Collection
    {
        $raw =
            Alerte::query()
                ->select([
                    'niveau_evalue',
                    'niveau_signale',
                ])
                ->selectRaw(
                    'COUNT(*) AS total'
                )
                ->groupBy(
                    'niveau_evalue',
                    'niveau_signale'
                )
                ->get();

        $counts =
            collect();

        foreach ($raw as $item) {
            $niveau =
                $item->niveau_evalue
                ?: $item->niveau_signale
                ?: 'non_renseigne';

            $counts->put(
                $niveau,
                (int) $counts->get(
                    $niveau,
                    0
                )
                + (int) $item->total
            );
        }

        $ordre = [
            'normale',
            'elevee',
            'critique',
            'non_renseigne',
        ];

        $labels = [
            'normale' =>
                'Normale',

            'elevee' =>
                'Élevée',

            'critique' =>
                'Critique',

            'non_renseigne' =>
                'Non renseigné',
        ];

        $result =
            collect($ordre)
                ->map(
                    fn (string $niveau) => [
                        'niveau' =>
                            $niveau,

                        'label' =>
                            $labels[$niveau]
                            ?? ucfirst($niveau),

                        'total' =>
                            (int) $counts->get(
                                $niveau,
                                0
                            ),
                    ]
                );

        $extras =
            $counts
                ->keys()
                ->diff($ordre)
                ->map(
                    fn ($niveau) => [
                        'niveau' =>
                            $niveau,

                        'label' =>
                            ucfirst(
                                str_replace(
                                    '_',
                                    ' ',
                                    (string) $niveau
                                )
                            ),

                        'total' =>
                            (int) $counts->get(
                                $niveau,
                                0
                            ),
                    ]
                );

        return $result
            ->concat($extras)
            ->values();
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES PAR JOUR
    |--------------------------------------------------------------------------
    */

    private function getAlerteParJour(
        Carbon $debut
    ): Collection {
        $expression =
            $this
                ->dateExpression(
                    'date_heure'
                );

        $data =
            Alerte::query()
                ->selectRaw(
                    "{$expression} AS date, COUNT(*) AS total"
                )
                ->where(
                    'date_heure',
                    '>=',
                    $debut
                )
                ->groupByRaw(
                    $expression
                )
                ->orderByRaw(
                    "{$expression} ASC"
                )
                ->get();

        return $data
            ->map(
                fn ($item) => [
                    'date' =>
                        (string) $item->date,

                    'total' =>
                        (int) $item->total,
                ]
            );
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES PAR HEURE
    |--------------------------------------------------------------------------
    */

    private function getAlertesParHeure(): Collection
    {
        $expression =
            $this
                ->hourExpression(
                    'date_heure'
                );

        return Alerte::query()
            ->selectRaw(
                "{$expression} AS heure, COUNT(*) AS total"
            )
            ->groupByRaw(
                $expression
            )
            ->orderByRaw(
                "{$expression} ASC"
            )
            ->get()
            ->map(
                fn ($item) => [
                    'heure' =>
                        str_pad(
                            (string) $item->heure,
                            2,
                            '0',
                            STR_PAD_LEFT
                        ),

                    'total' =>
                        (int) $item->total,
                ]
            );
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES PAR JOUR DE LA SEMAINE
    |--------------------------------------------------------------------------
    */

    private function getAlertesParJourSemaine(): Collection
    {
        $expression =
            $this
                ->dayOfWeekExpression(
                    'date_heure'
                );

        $jours = [
            0 => 'Dimanche',
            1 => 'Lundi',
            2 => 'Mardi',
            3 => 'Mercredi',
            4 => 'Jeudi',
            5 => 'Vendredi',
            6 => 'Samedi',
        ];

        $raw =
            Alerte::query()
                ->selectRaw(
                    "{$expression} AS jour, COUNT(*) AS total"
                )
                ->groupByRaw(
                    $expression
                )
                ->orderByRaw(
                    "{$expression} ASC"
                )
                ->get();

        $counts =
            $raw
                ->mapWithKeys(
                    fn ($item) => [
                        (int) $item->jour =>
                            (int) $item->total,
                    ]
                );

        return collect($jours)
            ->map(
                fn (
                    string $label,
                    int $jour
                ) => [
                    'jour' =>
                        $jour,

                    'label' =>
                        $label,

                    'total' =>
                        (int) $counts->get(
                            $jour,
                            0
                        ),
                ]
            )
            ->values();
    }


    /*
    |--------------------------------------------------------------------------
    | INTERVENTIONS V2
    |--------------------------------------------------------------------------
    */

    private function getInterventionStats(
        int $periode = 30
    ): array {
        $periode = max(
            1,
            min($periode, 365)
        );

        $debut =
            now()
                ->subDays($periode - 1)
                ->startOfDay();

        $statuts = [
            'affectee',
            'acceptee',
            'en_route',
            'sur_place',
            'prise_en_charge',
            'en_transport',
            'terminee',
            'refusee',
            'annulee',
        ];

        $labels = [
            'affectee' =>
                'Affectée',

            'acceptee' =>
                'Acceptée',

            'en_route' =>
                'En route',

            'sur_place' =>
                'Sur place',

            'prise_en_charge' =>
                'Prise en charge',

            'en_transport' =>
                'En transport',

            'terminee' =>
                'Terminée',

            'refusee' =>
                'Refusée',

            'annulee' =>
                'Annulée',
        ];

        $raw =
            Intervention::query()
                ->select(
                    'statut'
                )
                ->selectRaw(
                    'COUNT(*) AS total'
                )
                ->groupBy(
                    'statut'
                )
                ->get()
                ->keyBy(
                    'statut'
                );

        $parStatut =
            collect($statuts)
                ->map(
                    fn (string $statut) => [
                        'statut' =>
                            $statut,

                        'label' =>
                            $labels[$statut]
                            ?? ucfirst($statut),

                        'total' =>
                            (int) (
                                $raw->get(
                                    $statut
                                )?->total
                                ?? 0
                            ),
                    ]
                );

        $dateExpression =
            $this
                ->dateExpression(
                    'affectee_at'
                );

        $parJour =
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
                    "{$dateExpression} AS date, COUNT(*) AS total"
                )
                ->groupByRaw(
                    $dateExpression
                )
                ->orderByRaw(
                    "{$dateExpression} ASC"
                )
                ->get()
                ->map(
                    fn ($item) => [
                        'date' =>
                            (string) $item->date,

                        'total' =>
                            (int) $item->total,
                    ]
                );

        return [
            'total' =>
                Intervention::count(),

            'actives' =>
                Intervention::actives()
                    ->count(),

            'terminees' =>
                Intervention::terminees()
                    ->count(),

            'refusees' =>
                Intervention::query()
                    ->where(
                        'statut',
                        'refusee'
                    )
                    ->count(),

            'annulees' =>
                Intervention::query()
                    ->where(
                        'statut',
                        'annulee'
                    )
                    ->count(),

            'aujourdhui' =>
                Intervention::query()
                    ->whereDate(
                        'affectee_at',
                        today()
                    )
                    ->count(),

            'par_statut' =>
                $parStatut,

            'par_jour' =>
                $parJour,

            'periode' =>
                $periode,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | AMBULANCES V2
    |--------------------------------------------------------------------------
    */

    private function getAmbulanceStats(): array
    {
        $avecServiceActif =
            Ambulance::query()
                ->whereHas(
                    'affectationsService',
                    function ($query) {
                        $query->actives();
                    }
                )
                ->count();

        /*
         * Ambulances réellement éligibles au dispatch :
         *
         * - opérationnelle ;
         * - disponible ;
         * - GPS disponible ;
         * - service actif ;
         * - aucune intervention active.
         */
        $disponiblesDispatch =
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
                        $query->actives();
                    }
                )
                ->whereDoesntHave(
                    'interventions',
                    function ($query) {
                        $query->actives();
                    }
                )
                ->count();

        return [
            'total' =>
                Ambulance::count(),

            /*
             * Technique.
             */
            'operationnelles' =>
                Ambulance::query()
                    ->where(
                        'statut_technique',
                        'operationnelle'
                    )
                    ->count(),

            'maintenance' =>
                Ambulance::query()
                    ->where(
                        'statut_technique',
                        'maintenance'
                    )
                    ->count(),

            'hors_service' =>
                Ambulance::query()
                    ->where(
                        'statut_technique',
                        'hors_service'
                    )
                    ->count(),

            /*
             * Disponibilité.
             */
            'disponibles' =>
                Ambulance::disponible()
                    ->count(),

            'en_intervention' =>
                Ambulance::query()
                    ->where(
                        'statut_disponibilite',
                        'en_intervention'
                    )
                    ->count(),

            'indisponibles' =>
                Ambulance::query()
                    ->where(
                        'statut_disponibilite',
                        'indisponible'
                    )
                    ->count(),

            /*
             * Exploitation V2.
             */
            'avec_service_actif' =>
                $avecServiceActif,

            'sans_service_actif' =>
                Ambulance::query()
                    ->whereDoesntHave(
                        'affectationsService',
                        function ($query) {
                            $query->actives();
                        }
                    )
                    ->count(),

            'avec_gps' =>
                Ambulance::query()
                    ->whereNotNull(
                        'latitude'
                    )
                    ->whereNotNull(
                        'longitude'
                    )
                    ->count(),

            'disponibles_dispatch' =>
                $disponiblesDispatch,

            /*
             * Répartitions.
             */
            'par_statut_technique' =>
                Ambulance::query()
                    ->select(
                        'statut_technique'
                    )
                    ->selectRaw(
                        'COUNT(*) AS total'
                    )
                    ->groupBy(
                        'statut_technique'
                    )
                    ->get()
                    ->map(
                        fn ($item) => [
                            'statut' =>
                                $item->statut_technique
                                ?: 'non_renseigne',

                            'total' =>
                                (int) $item->total,
                        ]
                    ),

            'par_disponibilite' =>
                Ambulance::query()
                    ->select(
                        'statut_disponibilite'
                    )
                    ->selectRaw(
                        'COUNT(*) AS total'
                    )
                    ->groupBy(
                        'statut_disponibilite'
                    )
                    ->get()
                    ->map(
                        fn ($item) => [
                            'statut' =>
                                $item->statut_disponibilite
                                ?: 'non_renseigne',

                            'total' =>
                                (int) $item->total,
                        ]
                    ),

            'kilometrage_moyen' =>
                round(
                    (float) (
                        Ambulance::avg(
                            'kilometrage'
                        )
                        ?? 0
                    ),
                    2
                ),

            'total_kilometrage' =>
                (float) Ambulance::sum(
                    'kilometrage'
                ),
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | ÉTUDIANTS
    |--------------------------------------------------------------------------
    */

    private function getEtudiantStats(): array
    {
        $debutMois =
            now()
                ->copy()
                ->startOfMonth();

        $finMois =
            now()
                ->copy()
                ->endOfMonth();

        $debutAnnee =
            now()
                ->copy()
                ->startOfYear();

        $finAnnee =
            now()
                ->copy()
                ->endOfYear();

        return [
            'total' =>
                Etudiant::count(),

            'actifs' =>
                Etudiant::query()
                    ->whereHas(
                        'user',
                        fn ($query) =>
                            $query->where(
                                'is_active',
                                true
                            )
                    )
                    ->count(),

            'inactifs' =>
                Etudiant::query()
                    ->whereHas(
                        'user',
                        fn ($query) =>
                            $query->where(
                                'is_active',
                                false
                            )
                    )
                    ->count(),

            'par_classe' =>
                Etudiant::query()
                    ->select(
                        'classe'
                    )
                    ->selectRaw(
                        'COUNT(*) AS total'
                    )
                    ->whereNotNull(
                        'classe'
                    )
                    ->groupBy(
                        'classe'
                    )
                    ->orderBy(
                        'classe'
                    )
                    ->get()
                    ->map(
                        fn ($item) => [
                            'classe' =>
                                $item->classe,

                            'total' =>
                                (int) $item->total,
                        ]
                    ),

            'par_filiere' =>
                Etudiant::query()
                    ->select(
                        'filiere'
                    )
                    ->selectRaw(
                        'COUNT(*) AS total'
                    )
                    ->whereNotNull(
                        'filiere'
                    )
                    ->groupBy(
                        'filiere'
                    )
                    ->orderByDesc(
                        'total'
                    )
                    ->get()
                    ->map(
                        fn ($item) => [
                            'filiere' =>
                                $item->filiere,

                            'total' =>
                                (int) $item->total,
                        ]
                    ),

            'inscrits_mois' =>
                Etudiant::query()
                    ->whereBetween(
                        'created_at',
                        [
                            $debutMois,
                            $finMois,
                        ]
                    )
                    ->count(),

            'inscrits_annee' =>
                Etudiant::query()
                    ->whereBetween(
                        'created_at',
                        [
                            $debutAnnee,
                            $finAnnee,
                        ]
                    )
                    ->count(),
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | AMBULANCIERS
    |--------------------------------------------------------------------------
    */

    private function getAmbulancierStats(): array
    {
        return [
            'total' =>
                User::query()
                    ->where(
                        'role',
                        'ambulancier'
                    )
                    ->count(),

            'actifs' =>
                User::query()
                    ->where(
                        'role',
                        'ambulancier'
                    )
                    ->where(
                        'is_active',
                        true
                    )
                    ->count(),

            'inactifs' =>
                User::query()
                    ->where(
                        'role',
                        'ambulancier'
                    )
                    ->where(
                        'is_active',
                        false
                    )
                    ->count(),

            'en_service' =>
                AffectationService::query()
                    ->actives()
                    ->distinct()
                    ->count(
                        'ambulancier_user_id'
                    ),
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | TEMPS MOYENS V2
    |--------------------------------------------------------------------------
    |
    | On utilise Intervention plutôt que les anciens timestamps métier
    | placés sur Alerte.
    |
    | - dispatch : alerte -> affectation de l'intervention
    | - mission  : affectation -> fin d'intervention
    | - total    : alerte -> fin d'intervention
    |--------------------------------------------------------------------------
    */

    private function calculerTempsMoyen(): ?array
    {
        $interventions =
            Intervention::query()
                ->where(
                    'statut',
                    'terminee'
                )
                ->whereNotNull(
                    'affectee_at'
                )
                ->whereNotNull(
                    'terminee_at'
                )
                ->with([
                    'alerte:id,date_heure',
                ])
                ->get([
                    'id',
                    'alerte_id',
                    'affectee_at',
                    'terminee_at',
                ]);

        if ($interventions->isEmpty()) {
            return null;
        }

        $tempsDispatch =
            collect();

        $tempsMission =
            collect();

        $tempsTotal =
            collect();

        foreach ($interventions as $intervention) {
            $affecteeAt =
                Carbon::parse(
                    $intervention->affectee_at
                );

            $termineeAt =
                Carbon::parse(
                    $intervention->terminee_at
                );

            $tempsMission->push(
                $affecteeAt
                    ->diffInSeconds(
                        $termineeAt
                    )
                / 60
            );

            if (
                $intervention->alerte
                &&
                $intervention
                    ->alerte
                    ->date_heure
            ) {
                $alerteAt =
                    Carbon::parse(
                        $intervention
                            ->alerte
                            ->date_heure
                    );

                $tempsDispatch->push(
                    $alerteAt
                        ->diffInSeconds(
                            $affecteeAt
                        )
                    / 60
                );

                $tempsTotal->push(
                    $alerteAt
                        ->diffInSeconds(
                            $termineeAt
                        )
                    / 60
                );
            }
        }

        return [
            'dispatch' =>
                $tempsDispatch->isNotEmpty()
                    ? round(
                        $tempsDispatch->avg(),
                        2
                    )
                    : null,

            'mission' =>
                $tempsMission->isNotEmpty()
                    ? round(
                        $tempsMission->avg(),
                        2
                    )
                    : null,

            'total' =>
                $tempsTotal->isNotEmpty()
                    ? round(
                        $tempsTotal->avg(),
                        2
                    )
                    : null,

            'nombre' =>
                $interventions->count(),
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES PAR PÉRIODE
    |--------------------------------------------------------------------------
    */

    private function getPeriodStats(): array
    {
        $monthExpression =
            $this
                ->monthExpression(
                    'date_heure'
                );

        $yearExpression =
            $this
                ->yearExpression(
                    'date_heure'
                );

        $parMois =
            Alerte::query()
                ->selectRaw(
                    "{$monthExpression} AS mois, COUNT(*) AS total"
                )
                ->groupByRaw(
                    $monthExpression
                )
                ->orderByRaw(
                    "{$monthExpression} DESC"
                )
                ->limit(12)
                ->get()
                ->map(
                    fn ($item) => [
                        'mois' =>
                            (string) $item->mois,

                        'total' =>
                            (int) $item->total,
                    ]
                )
                ->reverse()
                ->values();

        $parAnnee =
            Alerte::query()
                ->selectRaw(
                    "{$yearExpression} AS annee, COUNT(*) AS total"
                )
                ->groupByRaw(
                    $yearExpression
                )
                ->orderByRaw(
                    "{$yearExpression} ASC"
                )
                ->get()
                ->map(
                    fn ($item) => [
                        'annee' =>
                            (string) $item->annee,

                        'total' =>
                            (int) $item->total,
                    ]
                );

        return [
            'par_mois' =>
                $parMois,

            'par_annee' =>
                $parAnnee,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | TOP ÉTUDIANTS / VICTIMES
    |--------------------------------------------------------------------------
    |
    | V2 :
    |
    | victime_etudiant_id est prioritaire.
    |
    | etudiant_id sert uniquement de fallback pour les anciennes alertes.
    |--------------------------------------------------------------------------
    */

    private function getTopEtudiants(): Collection
    {
        $rows =
            Alerte::query()
                ->whereRaw(
                    'COALESCE(victime_etudiant_id, etudiant_id) IS NOT NULL'
                )
                ->selectRaw(
                    '
                        COALESCE(victime_etudiant_id, etudiant_id)
                        AS etudiant_id,
                        COUNT(*) AS total
                    '
                )
                ->groupByRaw(
                    'COALESCE(victime_etudiant_id, etudiant_id)'
                )
                ->orderByDesc(
                    'total'
                )
                ->limit(10)
                ->get();

        $etudiants =
            Etudiant::query()
                ->whereIn(
                    'id',
                    $rows->pluck(
                        'etudiant_id'
                    )
                )
                ->get()
                ->keyBy(
                    'id'
                );

        return $rows
            ->map(
                function ($item) use ($etudiants) {
                    $etudiant =
                        $etudiants->get(
                            $item->etudiant_id
                        );

                    return [
                        'id' =>
                            (int) $item->etudiant_id,

                        'nom' =>
                            $etudiant
                                ? trim(
                                    ($etudiant->prenom ?? '')
                                    .' '
                                    .($etudiant->nom ?? '')
                                )
                                : 'Étudiant inconnu',

                        'code' =>
                            $etudiant
                                ? $etudiant->code_permanent
                                : '---',

                        'classe' =>
                            $etudiant
                                ? $etudiant->classe
                                : null,

                        'total' =>
                            (int) $item->total,
                    ];
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | TOP AMBULANCES
    |--------------------------------------------------------------------------
    |
    | Une utilisation réelle V2 correspond à une Intervention,
    | pas à alerte.ambulance_id.
    |--------------------------------------------------------------------------
    */

    private function getTopAmbulances(): Collection
    {
        $rows =
            Intervention::query()
                ->whereNotNull(
                    'ambulance_id'
                )
                ->select(
                    'ambulance_id'
                )
                ->selectRaw(
                    'COUNT(*) AS total'
                )
                ->groupBy(
                    'ambulance_id'
                )
                ->orderByDesc(
                    'total'
                )
                ->limit(10)
                ->get();

        $ambulances =
            Ambulance::query()
                ->whereIn(
                    'id',
                    $rows->pluck(
                        'ambulance_id'
                    )
                )
                ->get()
                ->keyBy(
                    'id'
                );

        return $rows
            ->map(
                function ($item) use ($ambulances) {
                    $ambulance =
                        $ambulances->get(
                            $item->ambulance_id
                        );

                    return [
                        'id' =>
                            (int) $item->ambulance_id,

                        'immatriculation' =>
                            $ambulance
                                ? $ambulance->immatriculation
                                : 'Inconnue',

                        'marque' =>
                            $ambulance
                                ? $ambulance->marque
                                : null,

                        'modele' =>
                            $ambulance
                                ? $ambulance->modele
                                : null,

                        'total' =>
                            (int) $item->total,
                    ];
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | TOP AMBULANCIERS
    |--------------------------------------------------------------------------
    */

    private function getTopAmbulanciers(): Collection
    {
        $rows =
            Intervention::query()
                ->whereNotNull(
                    'ambulancier_user_id'
                )
                ->select(
                    'ambulancier_user_id'
                )
                ->selectRaw(
                    'COUNT(*) AS total'
                )
                ->selectRaw(
                    "
                        SUM(
                            CASE
                                WHEN statut = 'terminee'
                                THEN 1
                                ELSE 0
                            END
                        ) AS terminees
                    "
                )
                ->groupBy(
                    'ambulancier_user_id'
                )
                ->orderByDesc(
                    'total'
                )
                ->limit(10)
                ->get();

        $users =
            User::query()
                ->whereIn(
                    'id',
                    $rows->pluck(
                        'ambulancier_user_id'
                    )
                )
                ->get()
                ->keyBy(
                    'id'
                );

        return $rows
            ->map(
                function ($item) use ($users) {
                    $user =
                        $users->get(
                            $item->ambulancier_user_id
                        );

                    return [
                        'id' =>
                            (int) $item->ambulancier_user_id,

                        'nom' =>
                            $user?->name
                            ?? 'Ambulancier inconnu',

                        'total' =>
                            (int) $item->total,

                        'terminees' =>
                            (int) $item->terminees,
                    ];
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | API GRAPHIQUES
    |--------------------------------------------------------------------------
    */

    public function chartData(
        Request $request
    ) {
        $periode =
            max(
                1,
                min(
                    (int) $request->input(
                        'periode',
                        30
                    ),
                    365
                )
            );

        $alertes =
            $this
                ->getAlerteStats(
                    $periode
                );

        $interventions =
            $this
                ->getInterventionStats(
                    $periode
                );

        $ambulances =
            $this
                ->getAmbulanceStats();

        $etudiants =
            $this
                ->getEtudiantStats();

        return response()->json([
            'success' =>
                true,

            'data' => [
                'alertes_par_jour' =>
                    $alertes[
                        'par_jour'
                    ],

                'alertes_par_statut' =>
                    $alertes[
                        'par_statut'
                    ],

                'alertes_par_niveau' =>
                    $alertes[
                        'par_niveau'
                    ],

                'interventions_par_jour' =>
                    $interventions[
                        'par_jour'
                    ],

                'interventions_par_statut' =>
                    $interventions[
                        'par_statut'
                    ],

                'ambulances_par_disponibilite' =>
                    $ambulances[
                        'par_disponibilite'
                    ],

                'ambulances_par_statut_technique' =>
                    $ambulances[
                        'par_statut_technique'
                    ],

                'etudiants_par_classe' =>
                    $etudiants[
                        'par_classe'
                    ],

                'periode' =>
                    $periode,
            ],
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | EXPORTS
    |--------------------------------------------------------------------------
    */

    public function exportPDF()
    {
        $generatedAt = now();
        $filename = 'rapport-statistiques-'
            .$generatedAt->format('Y-m-d-His')
            .'.pdf';

        return Pdf::loadView(
            'exports.statistiques-pdf',
            [
                'stats' => $this->buildStats(),
                'generatedAt' => $generatedAt,
            ]
        )
            ->setPaper('a4', 'portrait')
            ->download($filename);
    }


    public function exportExcel(
        StatisticsExcelExportService $exportService
    )
    {
        $generatedAt = now();
        $filename = 'rapport-statistiques-'
            .$generatedAt->format('Y-m-d-His')
            .'.xlsx';

        $spreadsheet = $exportService->build(
            $this->buildStats(),
            $generatedAt
        );

        return response()->streamDownload(
            function () use ($spreadsheet): void {
                (new Xlsx($spreadsheet))
                    ->save('php://output');

                $spreadsheet->disconnectWorksheets();
            },
            $filename,
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' =>
                    'private, no-store, max-age=0',
            ]
        );
    }


    /**
     * Construit la même photographie statistique pour la page et les exports.
     */
    private function buildStats(): array
    {
        return Cache::remember(
            'statistiques:rapport:v1',
            now()->addSeconds(30),
            fn (): array => [
                'alertes' => $this->getAlerteStats(),
                'interventions' => $this->getInterventionStats(),
                'ambulances' => $this->getAmbulanceStats(),
                'etudiants' => $this->getEtudiantStats(),
                'ambulanciers' => $this->getAmbulancierStats(),
                'temps_moyen' => $this->calculerTempsMoyen(),
                'periodes' => $this->getPeriodStats(),
                'top_etudiants' => $this->getTopEtudiants(),
                'top_ambulances' => $this->getTopAmbulances(),
                'top_ambulanciers' => $this->getTopAmbulanciers(),
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | HELPERS STATUT
    |--------------------------------------------------------------------------
    */

    private function normaliserStatutLegacy(
        ?string $statut
    ): string {
        return match ($statut) {
            'envoyee' =>
                'soumise',

            'recue' =>
                'validee',

            'en_route',
            'arrivee' =>
                'en_intervention',

            'terminee' =>
                'cloturee',

            'annulee' =>
                'annulee',

            default =>
                $statut
                ?: 'soumise',
        };
    }


    private function labelStatutAlerte(
        string $statut
    ): string {
        return match ($statut) {
            'soumise' =>
                'Soumise',

            'validee' =>
                'Validée',

            'en_dispatch' =>
                'En dispatch',

            'en_attente_ressource' =>
                'Attente ressource',

            'affectee' =>
                'Affectée',

            'en_intervention' =>
                'En intervention',

            'cloturee' =>
                'Clôturée',

            'annulee' =>
                'Annulée',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $statut
                    )
                ),
        };
    }


    /*
    |--------------------------------------------------------------------------
    | VARIATION
    |--------------------------------------------------------------------------
    */

    private function calculerVariation(
        int $actuel,
        int $precedent
    ): float {
        if ($precedent === 0) {
            return $actuel > 0
                ? 100.0
                : 0.0;
        }

        return round(
            (
                ($actuel - $precedent)
                / $precedent
            )
            * 100,
            1
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EXPRESSIONS SQL MULTI-DRIVER
    |--------------------------------------------------------------------------
    |
    | Cela évite de dépendre uniquement de strftime().
    |--------------------------------------------------------------------------
    */

    private function databaseDriver(): string
    {
        return DB::connection()
            ->getDriverName();
    }


    private function dateExpression(
        string $column
    ): string {
        $column = $this->safeDateColumn($column);

        return match (
            $this->databaseDriver()
        ) {
            'pgsql',
            'mysql',
            'sqlite' =>
                "DATE({$column})",

            default =>
                "DATE({$column})",
        };
    }


    private function hourExpression(
        string $column
    ): string {
        $column = $this->safeDateColumn($column);

        return match (
            $this->databaseDriver()
        ) {
            'pgsql' =>
                "EXTRACT(HOUR FROM {$column})::int",

            'mysql' =>
                "HOUR({$column})",

            'sqlite' =>
                "CAST(strftime('%H', {$column}) AS INTEGER)",

            default =>
                "EXTRACT(HOUR FROM {$column})",
        };
    }


    private function dayOfWeekExpression(
        string $column
    ): string {
        $column = $this->safeDateColumn($column);

        return match (
            $this->databaseDriver()
        ) {
            'pgsql' =>
                "EXTRACT(DOW FROM {$column})::int",

            'mysql' =>
                "(DAYOFWEEK({$column}) - 1)",

            'sqlite' =>
                "CAST(strftime('%w', {$column}) AS INTEGER)",

            default =>
                "EXTRACT(DOW FROM {$column})",
        };
    }


    private function monthExpression(
        string $column
    ): string {
        $column = $this->safeDateColumn($column);

        return match (
            $this->databaseDriver()
        ) {
            'pgsql' =>
                "TO_CHAR({$column}, 'YYYY-MM')",

            'mysql' =>
                "DATE_FORMAT({$column}, '%Y-%m')",

            'sqlite' =>
                "strftime('%Y-%m', {$column})",

            default =>
                "TO_CHAR({$column}, 'YYYY-MM')",
        };
    }


    private function yearExpression(
        string $column
    ): string {
        $column = $this->safeDateColumn($column);

        return match (
            $this->databaseDriver()
        ) {
            'pgsql' =>
                "TO_CHAR({$column}, 'YYYY')",

            'mysql' =>
                "DATE_FORMAT({$column}, '%Y')",

            'sqlite' =>
                "strftime('%Y', {$column})",

            default =>
                "TO_CHAR({$column}, 'YYYY')",
        };
    }


    private function safeDateColumn(string $column): string
    {
        return SafeSqlIdentifier::column(
            DB::connection(),
            $column,
            self::SQL_DATE_COLUMNS
        );
    }
}
