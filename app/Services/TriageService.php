<?php

namespace App\Services;

use App\Models\EvaluationTriage;
use Illuminate\Http\Request;

class TriageService
{
    /*
    |--------------------------------------------------------------------------
    | VERSION DE L'ALGORITHME
    |--------------------------------------------------------------------------
    */

    public const VERSION =
        EvaluationTriage::VERSION_ALGORITHME;

    /*
    |--------------------------------------------------------------------------
    | ÉVALUER UNE REQUÊTE
    |--------------------------------------------------------------------------
    |
    | Utilisé :
    |
    | - à la création d'une alerte ;
    | - lors d'une réévaluation.
    |
    | Le service ne persiste rien en base.
    | Il produit uniquement un résultat déterministe.
    |
    */

    public function evaluer(
        Request $request
    ): array {
        return $this->evaluerObservations(
            [
                'conscience' =>
                    (string)
                    $request->input(
                        'triage_conscience'
                    ),

                'respiration' =>
                    (string)
                    $request->input(
                        'triage_respiration'
                    ),

                'saignement_abondant' =>
                    $request->boolean(
                        'triage_saignement_abondant'
                    ),

                'douleur_intense' =>
                    $request->boolean(
                        'triage_douleur_intense'
                    ),

                'traumatisme_majeur' =>
                    $request->boolean(
                        'triage_traumatisme_majeur'
                    ),
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ÉVALUER DES OBSERVATIONS
    |--------------------------------------------------------------------------
    |
    | Cette méthode rend le moteur réutilisable indépendamment
    | d'une requête HTTP.
    |
    | Elle sera également pratique pour :
    |
    | - des tests unitaires ;
    | - une éventuelle API ;
    | - des traitements futurs.
    |
    */

    public function evaluerObservations(
        array $observations
    ): array {
        $observationsNormalisees = [
            'conscience' =>
                (string)
                (
                    $observations[
                        'conscience'
                    ]
                    ?? ''
                ),

            'respiration' =>
                (string)
                (
                    $observations[
                        'respiration'
                    ]
                    ?? ''
                ),

            'saignement_abondant' =>
                (bool)
                (
                    $observations[
                        'saignement_abondant'
                    ]
                    ?? false
                ),

            'douleur_intense' =>
                (bool)
                (
                    $observations[
                        'douleur_intense'
                    ]
                    ?? false
                ),

            'traumatisme_majeur' =>
                (bool)
                (
                    $observations[
                        'traumatisme_majeur'
                    ]
                    ?? false
                ),
        ];

        $niveau =
            $this->determinerNiveau(
                $observationsNormalisees
            );

        return [
            ...$observationsNormalisees,

            'niveau_calcule' =>
                $niveau,

            'version_algorithme' =>
                self::VERSION,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | DÉTERMINER LE NIVEAU
    |--------------------------------------------------------------------------
    |
    | ATTENTION :
    |
    | Ce moteur constitue un système de pré-triage logiciel.
    | Il ne pose aucun diagnostic médical.
    |
    | Les règles métier doivent être validées par les responsables
    | médicaux avant un usage opérationnel réel.
    |
    */

    private function determinerNiveau(
        array $observations
    ): string {
        /*
        |--------------------------------------------------------------------------
        | CRITIQUE
        |--------------------------------------------------------------------------
        */

        if (
            $observations[
                'conscience'
            ]
            ===
            EvaluationTriage::CONSCIENCE_INCONSCIENTE

            ||

            $observations[
                'respiration'
            ]
            ===
            EvaluationTriage::RESPIRATION_ABSENTE_OU_ANORMALE

            ||

            $observations[
                'saignement_abondant'
            ]
        ) {
            return EvaluationTriage::NIVEAU_CRITIQUE;
        }

        /*
        |--------------------------------------------------------------------------
        | ÉLEVÉE
        |--------------------------------------------------------------------------
        */

        if (
            $observations[
                'conscience'
            ]
            ===
            EvaluationTriage::CONSCIENCE_ALTEREE

            ||

            $observations[
                'respiration'
            ]
            ===
            EvaluationTriage::RESPIRATION_DIFFICILE

            ||

            $observations[
                'douleur_intense'
            ]

            ||

            $observations[
                'traumatisme_majeur'
            ]
        ) {
            return EvaluationTriage::NIVEAU_ELEVE;
        }

        /*
        |--------------------------------------------------------------------------
        | NORMALE
        |--------------------------------------------------------------------------
        */

        return EvaluationTriage::NIVEAU_NORMAL;
    }
}