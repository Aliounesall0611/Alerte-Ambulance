<?php

namespace App\Services;

use App\Models\Alerte;
use App\Models\User;
use InvalidArgumentException;
use RuntimeException;

class AlerteWorkflowService
{
    /*
    |--------------------------------------------------------------------------
    | TRANSITIONS AUTORISÉES
    |--------------------------------------------------------------------------
    */

    private const TRANSITIONS = [
        'soumise' => [
            'validee',
            'annulee',
        ],

        'validee' => [
            'en_dispatch',
            'annulee',
        ],

        'en_dispatch' => [
            'affectee',
            'en_attente_ressource',
            'annulee',
        ],

        'en_attente_ressource' => [
            'en_dispatch',
            'annulee',
        ],

        /*
         * Une alerte affectée peut :
         *
         * - entrer réellement en intervention ;
         * - être redispatchée ;
         * - revenir dans la file après refus ;
         * - être annulée.
         */
        'affectee' => [
            'en_intervention',
            'en_dispatch',
            'en_attente_ressource',
            'annulee',
        ],

        'en_intervention' => [
            'cloturee',
            'annulee',
        ],

        /*
         * États finaux.
         */
        'cloturee' => [],

        'annulee' => [],
    ];

    /*
    |--------------------------------------------------------------------------
    | TRANSITION
    |--------------------------------------------------------------------------
    */

    public function transitionner(
        Alerte $alerte,
        string $nouveauStatut,
        ?User $utilisateur = null,
        bool $forcer = false
    ): Alerte {
        if (
            !in_array(
                $nouveauStatut,
                Alerte::STATUTS_V2,
                true
            )
        ) {
            throw new InvalidArgumentException(
                "Statut V2 invalide : {$nouveauStatut}"
            );
        }

        $ancienStatut =
            $alerte->statut_v2;

        /*
         * Idempotence.
         */
        if (
            $ancienStatut ===
            $nouveauStatut
        ) {
            return $alerte;
        }

        if (
            !$forcer
            &&
            !$this->peutTransitionner(
                $alerte,
                $nouveauStatut
            )
        ) {
            throw new RuntimeException(
                "Transition d'alerte interdite : "
                . ($ancienStatut ?? 'NULL')
                . " -> {$nouveauStatut}"
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STATUT V2
        |--------------------------------------------------------------------------
        */

        $alerte->statut_v2 =
            $nouveauStatut;

        /*
        |--------------------------------------------------------------------------
        | DATES MÉTIER
        |--------------------------------------------------------------------------
        */

        $this->appliquerDates(
            $alerte,
            $nouveauStatut
        );

        /*
        |--------------------------------------------------------------------------
        | COMPATIBILITÉ V1
        |--------------------------------------------------------------------------
        */

        $this->synchroniserStatutV1(
            $alerte,
            $nouveauStatut
        );

        $alerte->save();

        return $alerte->refresh();
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSITION POSSIBLE
    |--------------------------------------------------------------------------
    */

    public function peutTransitionner(
        Alerte $alerte,
        string $nouveauStatut
    ): bool {
        if (
            !in_array(
                $nouveauStatut,
                Alerte::STATUTS_V2,
                true
            )
        ) {
            return false;
        }

        $ancienStatut =
            $alerte->statut_v2;

        if ($ancienStatut === null) {
            return false;
        }

        return in_array(
            $nouveauStatut,
            self::TRANSITIONS[
                $ancienStatut
            ] ?? [],
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ÉTAT FINAL
    |--------------------------------------------------------------------------
    */

    public function estFinale(
        Alerte $alerte
    ): bool {
        return in_array(
            $alerte->statut_v2,
            [
                'cloturee',
                'annulee',
            ],
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ANNULATION POSSIBLE
    |--------------------------------------------------------------------------
    */

    public function peutEtreAnnulee(
        Alerte $alerte
    ): bool {
        return !$this->estFinale(
            $alerte
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DATES MÉTIER
    |--------------------------------------------------------------------------
    */

    private function appliquerDates(
        Alerte $alerte,
        string $nouveauStatut
    ): void {
        switch ($nouveauStatut) {
            case 'validee':

                if (!$alerte->validee_at) {
                    $alerte->validee_at =
                        now();
                }

                break;

            case 'affectee':

                if (!$alerte->affectee_at) {
                    $alerte->affectee_at =
                        now();
                }

                break;

            case 'cloturee':

                if (!$alerte->cloturee_at) {
                    $alerte->cloturee_at =
                        now();
                }

                if (!$alerte->terminee_at) {
                    $alerte->terminee_at =
                        now();
                }

                break;

            case 'annulee':

                if (!$alerte->annulee_at) {
                    $alerte->annulee_at =
                        now();
                }

                break;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SYNCHRONISATION V1
    |--------------------------------------------------------------------------
    */

    private function synchroniserStatutV1(
        Alerte $alerte,
        string $statutV2
    ): void {
        $alerte->statut =
            match ($statutV2) {
                /*
                 * États pré-affectation.
                 */
                'soumise',
                'validee',
                'en_dispatch',
                'en_attente_ressource'
                    => 'envoyee',

                /*
                 * Ambulance affectée.
                 */
                'affectee'
                    => 'recue',

                /*
                 * Intervention opérationnelle.
                 */
                'en_intervention'
                    => $this
                        ->determinerStatutV1Intervention(
                            $alerte
                        ),

                /*
                 * États finaux.
                 */
                'cloturee'
                    => 'terminee',

                'annulee'
                    => 'annulee',

                default
                    => $alerte->statut,
            };
    }

    /*
    |--------------------------------------------------------------------------
    | STATUT V1 DE L'INTERVENTION
    |--------------------------------------------------------------------------
    */

    private function determinerStatutV1Intervention(
        Alerte $alerte
    ): string {
        $intervention =
            $alerte
                ->interventionActive();

        if (!$intervention) {
            return 'recue';
        }

        return match (
            $intervention->statut
        ) {
            'affectee',
            'acceptee'
                => 'recue',

            'en_route'
                => 'en_route',

            'sur_place',
            'prise_en_charge',
            'en_transport'
                => 'arrivee',

            'terminee'
                => 'terminee',

            'annulee'
                => 'annulee',

            default
                => 'recue',
        };
    }
}