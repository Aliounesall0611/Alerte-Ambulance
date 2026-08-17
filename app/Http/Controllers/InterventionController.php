<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Services\InterventionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class InterventionController extends Controller
{
    public function __construct(
        protected InterventionService $interventionService
    ) {
    }

    /**
     * Accepter une intervention.
     */
    public function accepter(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        try {
            $intervention = $this->interventionService->accepter(
                $intervention,
                $request->user()
            );

            return response()->json([
                'success' => true,
                'message' => 'Intervention acceptée.',
                'data' => $intervention,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

  
    /**
 * Liste des interventions.
 *
 * WEB :
 * - page opérationnelle ambulancier ;
 * - interventions actives ;
 * - historique récent ;
 * - statistiques personnelles.
 *
 * API :
 * - conserve le comportement V2 actuel ;
 * - retourne uniquement les interventions actives.
 */
public function index(Request $request)
{
    $user =
        $request->user();

    /*
    |--------------------------------------------------------------------------
    | REQUÊTE DE BASE
    |--------------------------------------------------------------------------
    */

    $baseQuery =
        Intervention::query();

    /*
     * Ambulancier :
     * uniquement ses propres missions.
     */
    if (
        $user->isAmbulancier()
    ) {
        $baseQuery->where(
            'ambulancier_user_id',
            $user->id
        );
    }

    /*
    |--------------------------------------------------------------------------
    | API
    |--------------------------------------------------------------------------
    |
    | Pour l'API, on conserve le contrat actuel :
    | uniquement les interventions actives.
    |
    */

    if (
        $request->is('api/*')
        ||
        $request->expectsJson()
    ) {
        $interventions =
            (clone $baseQuery)
                ->with([
                    'alerte.victimeEtudiant',
                    'alerte.demandeur',
                    'ambulance',
                    'ambulancier',
                ])
                ->actives()
                ->latest('affectee_at')
                ->get();

        return response()->json([
            'success' =>
                true,

            'data' =>
                $interventions,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES WEB
    |--------------------------------------------------------------------------
    */

    $stats = [
        /*
         * Toutes les missions actuellement actives.
         */
        'actives' =>
            (clone $baseQuery)
                ->actives()
                ->count(),

        /*
         * Missions reçues mais pas encore acceptées.
         */
        'a_accepter' =>
            (clone $baseQuery)
                ->where(
                    'statut',
                    'affectee'
                )
                ->count(),

        /*
         * Missions dont le déplacement a commencé.
         */
        'deplacement' =>
            (clone $baseQuery)
                ->whereIn(
                    'statut',
                    [
                        'acceptee',
                        'en_route',
                    ]
                )
                ->count(),

        /*
         * Historique des missions terminées.
         */
        'terminees' =>
            (clone $baseQuery)
                ->where(
                    'statut',
                    'terminee'
                )
                ->count(),
    ];

    /*
    |--------------------------------------------------------------------------
    | INTERVENTIONS ACTIVES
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
            ->latest('affectee_at')
            ->get();

    /*
    |--------------------------------------------------------------------------
    | HISTORIQUE RÉCENT
    |--------------------------------------------------------------------------
    |
    | Une intervention terminée, refusée ou annulée
    | ne doit pas disparaître de l'espace ambulancier.
    |
    */

    $historique =
        (clone $baseQuery)
            ->with([
                'alerte.victimeEtudiant',
                'alerte.etudiant',
                'ambulance',
                'ambulancier',
            ])
            ->whereIn(
                'statut',
                [
                    'terminee',
                    'refusee',
                    'annulee',
                ]
            )
            ->latest('updated_at')
            ->limit(20)
            ->get();

    /*
    |--------------------------------------------------------------------------
    | VUE
    |--------------------------------------------------------------------------
    */

    return view(
        'alertes.en-cours',
        compact(
            'interventions',
            'historique',
            'stats'
        )
    );

}

    /**
     * Refuser une intervention.
     */
    public function refuser(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $validated = $request->validate([
            'motif' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        try {
            $intervention = $this->interventionService->refuser(
                $intervention,
                $request->user(),
                $validated['motif']
            );

            return response()->json([
                'success' => true,
                'message' =>
                    'Intervention refusée. Un redispatch automatique a été lancé.',
                'data' => [
                    'intervention_refusee' =>
                        $intervention,

                    'intervention_active' =>
                        $intervention
                            ->alerte
                            ?->interventions()
                            ->actives()
                            ->first(),
                ],
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Démarrer le déplacement.
     */
    public function demarrer(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        try {
            $intervention = $this->interventionService->demarrer(
                $intervention,
                $request->user()
            );

            return response()->json([
                'success' => true,
                'message' => 'Intervention démarrée.',
                'data' => $intervention,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Signaler l'arrivée sur place.
     */
    public function arriverSurPlace(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        try {
            $intervention =
                $this->interventionService
                    ->arriverSurPlace(
                        $intervention,
                        $request->user()
                    );

            return response()->json([
                'success' => true,
                'message' =>
                    'Arrivée sur place enregistrée.',
                'data' => $intervention,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Signaler la prise en charge de la victime.
     */
    public function prendreEnCharge(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        try {
            $intervention =
                $this->interventionService
                    ->prendreEnCharge(
                        $intervention,
                        $request->user()
                    );

            return response()->json([
                'success' => true,
                'message' =>
                    'Prise en charge enregistrée.',
                'data' => $intervention,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Commencer le transport.
     */
    public function commencerTransport(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $validated = $request->validate([
            'destination' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        try {
            $intervention =
                $this->interventionService
                    ->commencerTransport(
                        $intervention,
                        $request->user(),
                        $validated['destination'] ?? null
                    );

            return response()->json([
                'success' => true,
                'message' =>
                    'Transport commencé.',
                'data' => $intervention,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Terminer une intervention.
     */
    public function terminer(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        try {
            $intervention =
                $this->interventionService
                    ->terminer(
                        $intervention,
                        $request->user()
                    );

            return response()->json([
                'success' => true,
                'message' =>
                    'Intervention terminée.',
                'data' => $intervention,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Annuler une intervention.
     */
    public function annuler(
        Request $request,
        Intervention $intervention
    ): JsonResponse {
        $validated = $request->validate([
            'motif' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        try {
            $intervention =
                $this->interventionService
                    ->annuler(
                        $intervention,
                        $request->user(),
                        $validated['motif']
                    );

            return response()->json([
                'success' => true,
                'message' =>
                    'Intervention annulée.',
                'data' => $intervention,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}