<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AmbulanceResource extends JsonResource
{
    public function toArray(
        Request $request
    ): array {
        $viewer =
            $request->user();

        $isAdmin =
            $viewer?->isAdmin()
            ?? false;

        $isAmbulancier =
            $viewer?->isAmbulancier()
            ?? false;

        $canSeeOperationalDetails =
            $isAdmin
            ||
            $isAmbulancier;

        return [
            /*
            |--------------------------------------------------------------------------
            | IDENTIFICATION
            |--------------------------------------------------------------------------
            */

            'id' =>
                $this->id,

            'immatriculation' =>
                $this->immatriculation,

            'marque' =>
                $this->marque,

            'modele' =>
                $this->modele,

            /*
            |--------------------------------------------------------------------------
            | ÉTAT
            |--------------------------------------------------------------------------
            */

            'statut_technique' =>
                $this->statut_technique,

            'statut_technique_label' =>
                $this->statut_technique_label,

            'statut_disponibilite' =>
                $this->statut_disponibilite,

            'statut_disponibilite_label' =>
                $this->statut_disponibilite_label,

            /*
            |--------------------------------------------------------------------------
            | DONNÉES TECHNIQUES
            |--------------------------------------------------------------------------
            */

            'annee_fabrication' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this->annee_fabrication
                ),

            'kilometrage' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this->kilometrage
                ),

            'capacite' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this->capacite
                ),

            'derniere_maintenance' =>
                $this->when(
                    $isAdmin,
                    $this->derniere_maintenance
                        ?->toDateString()
                ),

            'prochaine_maintenance' =>
                $this->when(
                    $isAdmin,
                    $this->prochaine_maintenance
                        ?->toDateString()
                ),

            /*
            |--------------------------------------------------------------------------
            | POSITION GPS
            |--------------------------------------------------------------------------
            |
            | Jamais exposée à un étudiant par cette Resource.
            |
            */

            'latitude' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this->latitude !== null
                        ? (float) $this->latitude
                        : null
                ),

            'longitude' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this->longitude !== null
                        ? (float) $this->longitude
                        : null
                ),

            'position_updated_at' =>
                $this->when(
                    $canSeeOperationalDetails,
                    $this->position_updated_at
                        ?->toIso8601String()
                ),

            /*
            |--------------------------------------------------------------------------
            | AFFECTATIONS DE SERVICE
            |--------------------------------------------------------------------------
            */

            'affectations_service' =>
                $this->when(
                    $canSeeOperationalDetails
                    &&
                    $this
                        ->relationLoaded(
                            'affectationsService'
                        ),

                    function () {
                        return $this
                            ->affectationsService
                            ->map(
                                function (
                                    $affectation
                                ) {
                                    return [
                                        'id' =>
                                            $affectation
                                                ->id,

                                        'statut' =>
                                            $affectation
                                                ->statut,

                                        'debut_service' =>
                                            $affectation
                                                ->debut_service
                                                ?->toIso8601String(),

                                        'fin_service' =>
                                            $affectation
                                                ->fin_service
                                                ?->toIso8601String(),

                                        'ambulancier' =>
                                            $affectation
                                                ->relationLoaded(
                                                    'ambulancier'
                                                )
                                            &&
                                            $affectation
                                                ->ambulancier
                                                ? [
                                                    'id' =>
                                                        $affectation
                                                            ->ambulancier
                                                            ->id,

                                                    'name' =>
                                                        $affectation
                                                            ->ambulancier
                                                            ->name,
                                                ]
                                                : null,
                                    ];
                                }
                            );
                    }
                ),

            /*
            |--------------------------------------------------------------------------
            | DATES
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