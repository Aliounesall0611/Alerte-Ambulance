<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlerteResource extends JsonResource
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

        $isEtudiant =
            $viewer?->isEtudiant()
            ?? false;

        $isDemandeur =
            $viewer
            &&
            (int) $viewer->id
            ===
            (int) $this
                ->demandeur_user_id;

        $isVictime =
    $isEtudiant
    &&
    $viewer?->etudiant
    &&
    (int) $viewer
        ->etudiant
        ->id
    ===
    (int) $this
        ->victime_etudiant_id;

        /*
         * La visibilité de l'alerte elle-même doit déjà
         * avoir été contrôlée par le contrôleur.
         *
         * Ici nous décidons uniquement quelles données
         * de l'alerte visible sont sérialisées.
         */
        $canSeeMedicalDetails =
            $isAdmin
            ||
            $isAmbulancier
            ||
            $isDemandeur
            ||
            $isVictime;

        $canSeeInternalTriage =
            $isAdmin;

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

            /*
            |--------------------------------------------------------------------------
            | STATUT ET PRIORITÉ
            |--------------------------------------------------------------------------
            */

            'statut_v2' =>
                $this->statut_v2,

            'statut_label' =>
                $this->statut_v2_label,

            'niveau' =>
                $this->niveau_effectif,

            'niveau_label' =>
                $this->niveau_urgence_label,

            /*
             * Les différentes sources de priorité
             * sont réservées à l'administration.
             */
            'niveau_signale' =>
                $this->when(
                    $canSeeInternalTriage,
                    $this->niveau_signale
                ),

            'niveau_evalue' =>
                $this->when(
                    $canSeeInternalTriage,
                    $this->niveau_evalue
                ),

            /*
            |--------------------------------------------------------------------------
            | VICTIME
            |--------------------------------------------------------------------------
            */

            'victime' => [
                'type' =>
                    $this->victime_type,

                'nom' =>
                    $this->victime_nom,

                'prenom' =>
                    $this->victime_prenom,
            ],

            /*
            |--------------------------------------------------------------------------
            | URGENCE DÉCLARÉE
            |--------------------------------------------------------------------------
            */

            'type_urgence' =>
                $this->type_urgence,

            'description_etat' =>
                $this->when(
                    $canSeeMedicalDetails,
                    $this->description_etat
                ),

            'premiers_soins' =>
                $this->when(
                    $canSeeMedicalDetails,
                    $this->premiers_soins
                ),

            /*
            |--------------------------------------------------------------------------
            | LOCALISATION
            |--------------------------------------------------------------------------
            */

            'localisation' =>
                $this->localisation,

            'latitude' =>
                $this->latitude !== null
                    ? (float) $this->latitude
                    : null,

            'longitude' =>
                $this->longitude !== null
                    ? (float) $this->longitude
                    : null,

            'precision_gps' =>
                $this->when(
                    $isAdmin
                    ||
                    $isAmbulancier,
                    $this->precision_gps !== null
                        ? (float)
                            $this
                                ->precision_gps
                        : null
                ),

            'point_rdv' =>
                $this->point_rdv,

            /*
            |--------------------------------------------------------------------------
            | CONTACT
            |--------------------------------------------------------------------------
            */

            'telephone_contact' =>
                $this->when(
                    $isAdmin
                    ||
                    $isAmbulancier
                    ||
                    $isDemandeur,
                    $this->telephone_contact
                ),

            /*
            |--------------------------------------------------------------------------
            | DEMANDEUR
            |--------------------------------------------------------------------------
            */

            'demandeur' =>
                $this->when(
                    $this
                        ->relationLoaded(
                            'demandeur'
                        ),

                    function () use (
                        $isAdmin,
                        $isAmbulancier,
                        $isDemandeur
                    ) {
                        if (!$this->demandeur) {
                            return null;
                        }

                        return [
                            'id' =>
                                $this
                                    ->demandeur
                                    ->id,

                            'name' =>
                                $this
                                    ->demandeur
                                    ->name,

                            'telephone' =>
                                (
                                    $isAdmin
                                    ||
                                    $isAmbulancier
                                    ||
                                    $isDemandeur
                                )
                                    ? $this
                                        ->demandeur
                                        ->telephone
                                    : null,
                        ];
                    }
                ),

            /*
            |--------------------------------------------------------------------------
            | INTERVENTIONS
            |--------------------------------------------------------------------------
            */

            'interventions' =>
                InterventionResource::collection(
                    $this->whenLoaded(
                        'interventions'
                    )
                ),

            /*
            |--------------------------------------------------------------------------
            | TRIAGE COMPLET
            |--------------------------------------------------------------------------
            |
            | Réservé à l'administrateur.
            |
            */

            'evaluations_triage' =>
                $this->when(
                    $canSeeInternalTriage
                    &&
                    $this
                        ->relationLoaded(
                            'evaluationsTriage'
                        ),

                    function () {
                        return $this
                            ->evaluationsTriage
                            ->map(
                                function (
                                    $evaluation
                                ) {
                                    return [
                                        'id' =>
                                            $evaluation
                                                ->id,

                                        'type_evaluation' =>
                                            $evaluation
                                                ->type_evaluation,

                                        'conscience' =>
                                            $evaluation
                                                ->conscience,

                                        'respiration' =>
                                            $evaluation
                                                ->respiration,

                                        'saignement_abondant' =>
                                            (bool)
                                                $evaluation
                                                    ->saignement_abondant,

                                        'douleur_intense' =>
                                            (bool)
                                                $evaluation
                                                    ->douleur_intense,

                                        'traumatisme_majeur' =>
                                            (bool)
                                                $evaluation
                                                    ->traumatisme_majeur,

                                        'niveau_calcule' =>
                                            $evaluation
                                                ->niveau_calcule,

                                        'version_algorithme' =>
                                            $evaluation
                                                ->version_algorithme,

                                        'commentaire' =>
                                            $evaluation
                                                ->commentaire,

                                        'evalue_par_user_id' =>
                                            $evaluation
                                                ->evalue_par_user_id,

                                        'created_at' =>
                                            $evaluation
                                                ->created_at
                                                ?->toIso8601String(),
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

            'date_heure' =>
                $this->date_heure
                    ?->toIso8601String(),

            'validee_at' =>
                $this->when(
                    $isAdmin,
                    $this->validee_at
                        ?->toIso8601String()
                ),

            'affectee_at' =>
                $this->affectee_at
                    ?->toIso8601String(),

            'annulee_at' =>
                $this->annulee_at
                    ?->toIso8601String(),

            'cloturee_at' =>
                $this->cloturee_at
                    ?->toIso8601String(),

            'created_at' =>
                $this->created_at
                    ?->toIso8601String(),
        ];
    }
}