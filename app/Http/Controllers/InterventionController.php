<?php

namespace App\Http\Controllers;

use App\Http\Resources\InterventionResource;
use App\Models\Intervention;
use App\Models\User;
use App\Services\InterventionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class InterventionController extends Controller
{
    public function __construct(
        protected InterventionService $interventionService
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(
        Request $request
    ) {
        $user =
            $request->user();

        if (
            !$user
            ||
            !(
                $user->isAdmin()
                ||
                $user->isAmbulancier()
            )
        ) {
            abort(
                403,
                'Accès non autorisé.'
            );
        }

        $baseQuery =
            Intervention::query();

        /*
         * Ambulancier :
         * uniquement ses propres missions.
         */
        if ($user->isAmbulancier()) {
            $baseQuery->where(
                'ambulancier_user_id',
                $user->id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | API
        |--------------------------------------------------------------------------
        */

        if ($this->veutJson($request)) {
            $interventions =
                (clone $baseQuery)
                    ->with([
                        'alerte',
                        'ambulance',
                        'ambulancier',
                    ])
                    ->actives()
                    ->latest(
                        'affectee_at'
                    )
                    ->get();

            return response()->json([
                'success' =>
                    true,

                'data' =>
                    InterventionResource::collection(
                        $interventions
                    )->resolve(
                        $request
                    ),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES WEB
        |--------------------------------------------------------------------------
        */

        $stats = [
            'actives' =>
                (clone $baseQuery)
                    ->actives()
                    ->count(),

            'a_accepter' =>
                (clone $baseQuery)
                    ->where(
                        'statut',
                        Intervention::STATUT_AFFECTEE
                    )
                    ->count(),

            'deplacement' =>
                (clone $baseQuery)
                    ->whereIn(
                        'statut',
                        [
                            Intervention::STATUT_ACCEPTEE,
                            Intervention::STATUT_EN_ROUTE,
                        ]
                    )
                    ->count(),

            'terminees' =>
                (clone $baseQuery)
                    ->where(
                        'statut',
                        Intervention::STATUT_TERMINEE
                    )
                    ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | ACTIVES
        |--------------------------------------------------------------------------
        */

        $interventions =
            (clone $baseQuery)
                ->with([
                    'alerte.victimeEtudiant',
                    'alerte.etudiant',
                    'alerte.demandeur',
                    'ambulance',
                    'ambulancier',
                ])
                ->actives()
                ->latest(
                    'affectee_at'
                )
                ->get();

        /*
        |--------------------------------------------------------------------------
        | HISTORIQUE
        |--------------------------------------------------------------------------
        |
        | Pour un ambulancier, une ancienne tentative dont l'alerte est
        | encore active et désormais prise en charge par quelqu'un d'autre
        | ne doit pas réexposer les données actuelles de cette alerte.
        |
        */

        $historiqueQuery =
            (clone $baseQuery)
                ->whereIn(
                    'statut',
                    [
                        Intervention::STATUT_TERMINEE,
                        Intervention::STATUT_REFUSEE,
                        Intervention::STATUT_ANNULEE,
                    ]
                );

        if ($user->isAmbulancier()) {
            $historiqueQuery
                ->whereHas(
                    'alerte',
                    function ($query) {
                        $query->where(
                            function ($query) {
                                /*
                                 * Finale V2.
                                 */
                                $query
                                    ->whereIn(
                                        'statut_v2',
                                        [
                                            'cloturee',
                                            'annulee',
                                        ]
                                    )

                                    /*
                                     * Finale V1.
                                     */
                                    ->orWhere(
                                        function ($query) {
                                            $query
                                                ->whereNull(
                                                    'statut_v2'
                                                )
                                                ->whereIn(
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

        $historique =
            $historiqueQuery
                ->with([
                    'alerte.victimeEtudiant',
                    'alerte.etudiant',
                    'ambulance',
                    'ambulancier',
                ])
                ->latest(
                    'updated_at'
                )
                ->limit(20)
                ->get();

        return view(
            'alertes.en-cours',
            compact(
                'interventions',
                'historique',
                'stats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCEPTER
    |--------------------------------------------------------------------------
    */

    public function accepter(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $this->autoriserAmbulancier(
            $request->user(),
            $intervention
        );

        try {
            $intervention =
                $this
                    ->interventionService
                    ->accepter(
                        $intervention,
                        $request->user()
                    );

            return $this->reponseIntervention(
                $request,
                $intervention,
                'Intervention acceptée.'
            );

        } catch (RuntimeException $e) {
            return $this->reponseErreurMetier(
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | REFUSER
    |--------------------------------------------------------------------------
    */

    public function refuser(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $this->autoriserAmbulancier(
            $request->user(),
            $intervention
        );

        $validated =
            $request->validate([
                'motif' => [
                    'required',
                    'string',
                    'max:1000',
                ],
            ]);

        try {
            $intervention =
                $this
                    ->interventionService
                    ->refuser(
                        $intervention,
                        $request->user(),
                        $validated['motif']
                    );

            /*
             * IMPORTANT :
             *
             * On ne renvoie PAS l'intervention active
             * éventuellement créée après redispatch.
             *
             * Elle pourrait appartenir à un autre ambulancier.
             */
            return response()->json([
                'success' =>
                    true,

                'message' =>
                    'Intervention refusée. La file prioritaire a été relancée.',

                'data' => [
                    'intervention_refusee' =>
                        (new InterventionResource(
                            $intervention
                        ))->resolve(
                            $request
                        ),
                ],
            ]);

        } catch (RuntimeException $e) {
            return $this->reponseErreurMetier(
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DÉMARRER
    |--------------------------------------------------------------------------
    */

    public function demarrer(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $this->autoriserAmbulancier(
            $request->user(),
            $intervention
        );

        try {
            $intervention =
                $this
                    ->interventionService
                    ->demarrer(
                        $intervention,
                        $request->user()
                    );

            return $this->reponseIntervention(
                $request,
                $intervention,
                'Intervention démarrée.'
            );

        } catch (RuntimeException $e) {
            return $this->reponseErreurMetier(
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ARRIVÉE SUR PLACE
    |--------------------------------------------------------------------------
    */

    public function arriverSurPlace(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $this->autoriserAmbulancier(
            $request->user(),
            $intervention
        );

        try {
            $intervention =
                $this
                    ->interventionService
                    ->arriverSurPlace(
                        $intervention,
                        $request->user()
                    );

            return $this->reponseIntervention(
                $request,
                $intervention,
                'Arrivée sur place enregistrée.'
            );

        } catch (RuntimeException $e) {
            return $this->reponseErreurMetier(
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PRISE EN CHARGE
    |--------------------------------------------------------------------------
    */

    public function prendreEnCharge(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $this->autoriserAmbulancier(
            $request->user(),
            $intervention
        );

        try {
            $intervention =
                $this
                    ->interventionService
                    ->prendreEnCharge(
                        $intervention,
                        $request->user()
                    );

            return $this->reponseIntervention(
                $request,
                $intervention,
                'Prise en charge enregistrée.'
            );

        } catch (RuntimeException $e) {
            return $this->reponseErreurMetier(
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSPORT
    |--------------------------------------------------------------------------
    */

    public function commencerTransport(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $this->autoriserAmbulancier(
            $request->user(),
            $intervention
        );

        $validated =
            $request->validate([
                'destination' => [
                    'nullable',
                    'string',
                    'max:255',
                ],
            ]);

        try {
            $intervention =
                $this
                    ->interventionService
                    ->commencerTransport(
                        $intervention,
                        $request->user(),
                        $validated['destination']
                            ?? null
                    );

            return $this->reponseIntervention(
                $request,
                $intervention,
                'Transport commencé.'
            );

        } catch (RuntimeException $e) {
            return $this->reponseErreurMetier(
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TERMINER
    |--------------------------------------------------------------------------
    */

    public function terminer(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $this->autoriserAmbulancier(
            $request->user(),
            $intervention
        );

        try {
            $intervention =
                $this
                    ->interventionService
                    ->terminer(
                        $intervention,
                        $request->user()
                    );

            return $this->reponseIntervention(
                $request,
                $intervention,
                'Intervention terminée.'
            );

        } catch (RuntimeException $e) {
            return $this->reponseErreurMetier(
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ANNULER
    |--------------------------------------------------------------------------
    */

    public function annuler(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        /*
         * CRITIQUE :
         *
         * InterventionService::annuler() ne réalise pas lui-même
         * actuellement cette vérification d'ownership.
         */
        $this->autoriserAmbulancier(
            $request->user(),
            $intervention
        );

        $validated =
            $request->validate([
                'motif' => [
                    'required',
                    'string',
                    'max:1000',
                ],
            ]);

        try {
            $intervention =
                $this
                    ->interventionService
                    ->annuler(
                        $intervention,
                        $request->user(),
                        $validated['motif']
                    );

            return $this->reponseIntervention(
                $request,
                $intervention,
                'Intervention annulée.'
            );

        } catch (RuntimeException $e) {
            return $this->reponseErreurMetier(
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AUTORISATION
    |--------------------------------------------------------------------------
    */

    private function autoriserAmbulancier(
        ?User $user,
        Intervention $intervention
    ): void {
        if (
            !$user
            ||
            !$user->isAmbulancier()
        ) {
            abort(
                403,
                'Accès réservé aux ambulanciers.'
            );
        }

        if (
            (int) $intervention
                ->ambulancier_user_id
            !==
            (int) $user->id
        ) {
            abort(
                403,
                'Cette intervention ne vous est pas affectée.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RESOURCE
    |--------------------------------------------------------------------------
    */

    private function reponseIntervention(
        Request $request,
        Intervention $intervention,
        string $message
    ): JsonResponse {
        return response()->json([
            'success' =>
                true,

            'message' =>
                $message,

            'data' =>
                (new InterventionResource(
                    $intervention
                ))->resolve(
                    $request
                ),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ERREUR MÉTIER
    |--------------------------------------------------------------------------
    */

    private function reponseErreurMetier(
        RuntimeException $exception
    ): JsonResponse {
        return response()->json([
            'success' =>
                false,

            'message' =>
                $exception->getMessage(),
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | JSON ?
    |--------------------------------------------------------------------------
    */

    private function veutJson(
        Request $request
    ): bool {
        return
            $request->is('api/*')
            ||
            $request->expectsJson();
    }
}