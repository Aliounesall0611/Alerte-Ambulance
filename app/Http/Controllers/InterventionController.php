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

    public function index(Request $request): JsonResponse
{
    $user = $request->user();

    $query = Intervention::query()
        ->with([
            'alerte.victimeEtudiant',
            'alerte.demandeur',
            'ambulance',
            'ambulancier',
        ])
        ->latest('affectee_at');

    /*
     * Un ambulancier ne voit que ses propres interventions.
     */
    if ($user->isAmbulancier()) {
        $query->where(
            'ambulancier_user_id',
            $user->id
        );
    }

    /*
     * Pour le dashboard opérationnel,
     * on ne retourne que les interventions actives.
     */
    $interventions = $query
        ->actives()
        ->get();

    return response()->json([
        'success' => true,
        'data' => $interventions,
    ]);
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
