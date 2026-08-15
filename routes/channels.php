<?php

use App\Models\Alerte;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| CANAL PERSONNEL UTILISATEUR
|--------------------------------------------------------------------------
|
| Laravel :
|
| users.7
|
| Pusher JS :
|
| private-users.7
|
| Chaque utilisateur ne peut écouter que son propre canal.
|
*/

Broadcast::channel(
    'users.{id}',
    function (User $user, int $id) {
        return (int) $user->id
            === (int) $id;
    }
);


/*
|--------------------------------------------------------------------------
| ADMINISTRATEURS
|--------------------------------------------------------------------------
|
| Canal de supervision globale.
|
*/

Broadcast::channel(
    'administrateurs',
    function (User $user) {
        return $user->isAdmin();
    }
);


/*
|--------------------------------------------------------------------------
| AMBULANCIERS
|--------------------------------------------------------------------------
|
| Canal de groupe conservé pour une éventuelle utilisation ultérieure.
|
| Les événements V2 actuels utilisent principalement les canaux personnels
| users.{id}.
|
*/

Broadcast::channel(
    'ambulanciers',
    function (User $user) {
        return $user->isAmbulancier();
    }
);


/*
|--------------------------------------------------------------------------
| CANAL PRIVÉ D'UNE ALERTE
|--------------------------------------------------------------------------
|
| alerte.{alerteId}
|
| Autorisés :
|
| - administrateur ;
| - demandeur ;
| - étudiant victime ;
| - ambulancier actuellement impliqué dans une intervention active.
|
*/

Broadcast::channel(
    'alerte.{alerteId}',
    function (
        User $user,
        int $alerteId
    ) {
        /*
         * Ne charger que les informations nécessaires.
         */
        $alerte =
            Alerte::query()
                ->select([
                    'id',
                    'demandeur_user_id',
                    'victime_etudiant_id',

                    /*
                     * Compatibilité V1 temporaire.
                     */
                    'etudiant_id',
                ])
                ->find(
                    $alerteId
                );

        if (!$alerte) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | ADMINISTRATEUR
        |--------------------------------------------------------------------------
        */

        if ($user->isAdmin()) {
            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | DEMANDEUR
        |--------------------------------------------------------------------------
        */

        if (
            $alerte->demandeur_user_id
            &&
            (int) $alerte->demandeur_user_id
                === (int) $user->id
        ) {
            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | ÉTUDIANT VICTIME
        |--------------------------------------------------------------------------
        */

        if ($user->isEtudiant()) {
            $etudiant =
                $user->etudiant;

            if (!$etudiant) {
                return false;
            }

            /*
             * Source V2.
             */
            if (
                $alerte->victime_etudiant_id
                &&
                (int) $alerte->victime_etudiant_id
                    === (int) $etudiant->id
            ) {
                return true;
            }

            /*
             * Compatibilité anciennes alertes V1.
             *
             * À supprimer une fois la migration V2
             * complètement terminée.
             */
            if (
                !$alerte->victime_etudiant_id
                &&
                $alerte->etudiant_id
                &&
                (int) $alerte->etudiant_id
                    === (int) $etudiant->id
            ) {
                return true;
            }

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | AMBULANCIER
        |--------------------------------------------------------------------------
        |
        | Très important :
        |
        | On n'autorise pas tous les anciens participants.
        |
        | Exemple :
        |
        | Ambulancier A refuse.
        | L'alerte est redispatchée vers Ambulancier B.
        |
        | A ne doit pas continuer à écouter les changements
        | de l'intervention de B.
        |
        */

        if ($user->isAmbulancier()) {
            return $alerte
                ->interventions()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->exists();
        }

        return false;
    }
);
