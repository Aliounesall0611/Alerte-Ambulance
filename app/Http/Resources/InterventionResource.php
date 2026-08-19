<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InterventionResource extends JsonResource
{
    public function toArray(
        Request $request
    ): array {
        $viewer =
            $request->user();

        $isAdmin =
            $viewer?->isAdmin()
            ?? false;

        $isAssignedAmbulancier =
            $viewer?->isAmbulancier()
            &&
            (int) $viewer->id
            ===
            (int) $this
                ->ambulancier_user_id;

        $canSeeOperationalDetails =
            $isAdmin
            ||
            $isAssignedAmbulancier;

        return [
            /*
            |--------------------------------------------------------------------------
            | IDENTIFICATION
            |--------------------------------------------------------------------------
            */

            'id' =>
                $this->id,

            'reference' =>
                $this->reference,

            'statut' =>
                $this->statut,

            'statut_label' =>
                $this->statut_label,

            'mode_affectation' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this->mode_affectation
                ),

            /*
            |--------------------------------------------------------------------------
            | RELATIONS PRINCIPALES
            |--------------------------------------------------------------------------
            */

            'alerte_id' =>
                $this->alerte_id,

            'ambulance_id' =>
                $this->ambulance_id,

            'ambulancier_user_id' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this
                        ->ambulancier_user_id
                ),

            /*
            |--------------------------------------------------------------------------
            | DISPATCH
            |--------------------------------------------------------------------------
            */

            'distance_estimee_km' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this
                        ->distance_estimee_km !== null
                        ? (float)
                            $this
                                ->distance_estimee_km
                        : null
                ),

            'duree_estimee_min' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this
                        ->duree_estimee_min !== null
                        ? (float)
                            $this
                                ->duree_estimee_min
                        : null
                ),

            'eta_at' =>
                $this->eta_at
                    ?->toIso8601String(),

            /*
            |--------------------------------------------------------------------------
            | DONNÉES MÉTIER
            |--------------------------------------------------------------------------
            */

            'destination' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this->destination
                ),

            'motif_refus' =>
                $this->when(
                    $isAdmin,
                    $this->motif_refus
                ),

            'motif_annulation' =>
                $this->when(
                    $isAdmin
                    ||
                    $isAssignedAmbulancier,
                    $this->motif_annulation
                ),

            'notes_intervention' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this
                        ->notes_intervention
                ),

            /*
            |--------------------------------------------------------------------------
            | DATES DU WORKFLOW
            |--------------------------------------------------------------------------
            */

            'affectee_at' =>
                $this->affectee_at
                    ?->toIso8601String(),

            'acceptee_at' =>
                $this->acceptee_at
                    ?->toIso8601String(),

            'depart_at' =>
                $this->depart_at
                    ?->toIso8601String(),

            'arrivee_at' =>
                $this->arrivee_at
                    ?->toIso8601String(),

            'prise_en_charge_at' =>
                $this->prise_en_charge_at
                    ?->toIso8601String(),

            'transport_at' =>
                $this->transport_at
                    ?->toIso8601String(),

            'terminee_at' =>
                $this->terminee_at
                    ?->toIso8601String(),

            'annulee_at' =>
                $this->annulee_at
                    ?->toIso8601String(),

            /*
            |--------------------------------------------------------------------------
            | AMBULANCE
            |--------------------------------------------------------------------------
            */

            'ambulance' =>
                AmbulanceResource::make(
                    $this->whenLoaded(
                        'ambulance'
                    )
                ),

            /*
            |--------------------------------------------------------------------------
            | AMBULANCIER
            |--------------------------------------------------------------------------
            */

            'ambulancier' =>
                $this->when(
                    $canSeeOperationalDetails
                    &&
                    $this
                        ->relationLoaded(
                            'ambulancier'
                        ),

                    fn () =>
                        $this->ambulancier
                            ? [
                                'id' =>
                                    $this
                                        ->ambulancier
                                        ->id,

                                'name' =>
                                    $this
                                        ->ambulancier
                                        ->name,
                            ]
                            : null
                ),

            /*
            |--------------------------------------------------------------------------
            | DATES TECHNIQUES
            |--------------------------------------------------------------------------
            */

            'created_at' =>
                $this->when(
                    $isAdmin,
                    $this->created_at
                        ?->toIso8601String()
                ),

            'updated_at' =>
                $this->when(
                    $isAdmin,
                    $this->updated_at
                        ?->toIso8601String()
                ),
        ];
    }
}