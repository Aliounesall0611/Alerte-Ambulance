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
    |
    | Cette table définit le workflow officiel des alertes V2.
    |
    | Exemple :
    |
    | soumise
    |    ↓
    | validee
    |    ↓
    | en_dispatch
    |    ↓
    | affectee
    |    ↓
    | en_intervention
    |    ↓
    | cloturee
    |
    | Si aucune ressource n'est disponible :
    |
    | en_dispatch
    |    ↓
    | en_attente_ressource
    |    ↓
    | en_dispatch
    |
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

        'affectee' => [
            'en_intervention',
            'en_dispatch',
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

    /**
     * Change le statut métier V2 d'une alerte.
     *
     * Cette méthode :
     *
     * 1. vérifie que le nouveau statut existe ;
     * 2. vérifie que la transition est autorisée ;
     * 3. modifie statut_v2 ;
     * 4. renseigne les timestamps métier ;
     * 5. synchronise le statut V1 temporaire ;
     * 6. sauvegarde l'alerte.
     */
    public function transitionner(
        Alerte $alerte,
        string $nouveauStatut,
        ?User $utilisateur = null,
        bool $forcer = false
    ): Alerte {
        /*
        |--------------------------------------------------------------------------
        | Vérifier le nouveau statut
        |--------------------------------------------------------------------------
        */

        if (!in_array(
            $nouveauStatut,
            Alerte::STATUTS_V2,
            true
        )) {
            throw new InvalidArgumentException(
                "Statut V2 invalide : {$nouveauStatut}"
            );
        }

        $ancienStatut = $alerte->statut_v2;

        /*
        |--------------------------------------------------------------------------
        | Aucun changement nécessaire
        |--------------------------------------------------------------------------
        */

        if ($ancienStatut === $nouveauStatut) {
            return $alerte;
        }

        /*
        |--------------------------------------------------------------------------
        | Vérifier la transition
        |--------------------------------------------------------------------------
        */

        if (
            !$forcer
            && !$this->peutTransitionner(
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
        | Appliquer le nouveau statut V2
        |--------------------------------------------------------------------------
        */

        $alerte->statut_v2 = $nouveauStatut;

        /*
        |--------------------------------------------------------------------------
        | Synchroniser les dates V2
        |--------------------------------------------------------------------------
        */

        $this->appliquerDates(
            $alerte,
            $nouveauStatut
        );

        /*
        |--------------------------------------------------------------------------
        | Synchroniser temporairement la V1
        |--------------------------------------------------------------------------
        */

        $this->synchroniserStatutV1(
            $alerte,
            $nouveauStatut
        );

        $alerte->save();

        return $alerte->refresh();
    }

    /**
     * Vérifie si une transition est autorisée.
     */
    public function peutTransitionner(
        Alerte $alerte,
        string $nouveauStatut
    ): bool {
        if (!in_array(
            $nouveauStatut,
            Alerte::STATUTS_V2,
            true
        )) {
            return false;
        }

        $ancienStatut = $alerte->statut_v2;

        /*
         * Une ancienne donnée sans statut V2 peut uniquement être
         * initialisée par une opération forcée.
         */
        if ($ancienStatut === null) {
            return false;
        }

        return in_array(
            $nouveauStatut,
            self::TRANSITIONS[$ancienStatut] ?? [],
            true
        );
    }

    /**
     * Indique si l'alerte est dans un état final.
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

    /**
     * Indique si l'alerte peut encore être annulée.
     */
    public function peutEtreAnnulee(
        Alerte $alerte
    ): bool {
        return !$this->estFinale($alerte);
    }

    /*
    |--------------------------------------------------------------------------
    | DATES MÉTIER
    |--------------------------------------------------------------------------
    */

    /**
     * Positionne automatiquement les dates importantes
     * selon le nouveau statut.
     */
    private function appliquerDates(
        Alerte $alerte,
        string $nouveauStatut
    ): void {
        switch ($nouveauStatut) {
            case 'validee':
                if (!$alerte->validee_at) {
                    $alerte->validee_at = now();
                }

                break;

            case 'affectee':
                if (!$alerte->affectee_at) {
                    $alerte->affectee_at = now();
                }

                break;

            case 'cloturee':
                if (!$alerte->cloturee_at) {
                    $alerte->cloturee_at = now();
                }

                if (!$alerte->terminee_at) {
                    $alerte->terminee_at = now();
                }

                break;

            case 'annulee':
                if (!$alerte->annulee_at) {
                    $alerte->annulee_at = now();
                }

                break;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | COMPATIBILITÉ V1
    |--------------------------------------------------------------------------
    */

    /**
     * Maintient temporairement alertes.statut pour que
     * l'ancienne interface Blade continue de fonctionner.
     */
    private function synchroniserStatutV1(
        Alerte $alerte,
        string $statutV2
    ): void {
        $alerte->statut = match ($statutV2) {
            /*
             * L'ancienne V1 ne connaît pas ces états.
             * On les représente donc par "envoyee".
             */
            'soumise',
            'validee',
            'en_dispatch',
            'en_attente_ressource'
                => 'envoyee',

            /*
             * Une ambulance vient d'être affectée.
             */
            'affectee'
                => 'recue',

            /*
             * Pour une intervention active, on regarde le statut
             * réel de l'intervention afin de conserver un affichage
             * V1 aussi précis que possible.
             */
            'en_intervention'
                => $this->determinerStatutV1Intervention(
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

    /**
     * Convertit le statut de l'intervention active
     * vers le vocabulaire historique V1.
     */
    private function determinerStatutV1Intervention(
        Alerte $alerte
    ): string {
        $intervention = $alerte
            ->interventionActive();

        /*
         * Cas de sécurité.
         */
        if (!$intervention) {
            return 'recue';
        }

        return match ($intervention->statut) {
            'affectee',
            'acceptee'
                => 'recue',

            'en_route'
                => 'en_route',

            'sur_place',
            'prise_en_charge',
            'en_transport'
                => 'arrivee',

            /*
             * Ces états ne devraient normalement pas être
             * accompagnés de statut_v2 = en_intervention.
             */
            'terminee'
                => 'terminee',

            'annulee'
                => 'annulee',

            default
                => 'recue',
        };
    }
}