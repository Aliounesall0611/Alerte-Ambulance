<?php

use App\Models\Alerte;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| CANAL PERSONNEL UTILISATEUR
|--------------------------------------------------------------------------
*/

Broadcast::channel(
    'users.{id}',
    function (
        User $user,
        int $id
    ) {
        /*
         * Un compte désactivé ne doit jamais
         * pouvoir rejoindre un canal privé.
         */
        if (!$user->is_active) {
            return false;
        }

        return
            (int) $user->id
            ===
            (int) $id;
    }
);


/*
|--------------------------------------------------------------------------
| ADMINISTRATEURS
|--------------------------------------------------------------------------
*/

Broadcast::channel(
    'administrateurs',
    function (User $user) {
        if (!$user->is_active) {
            return false;
        }

        return $user->isAdmin();
    }
);


/*
|--------------------------------------------------------------------------
| AMBULANCIERS
|--------------------------------------------------------------------------
*/

Broadcast::channel(
    'ambulanciers',
    function (User $user) {
        if (!$user->is_active) {
            return false;
        }

        return $user->isAmbulancier();
    }
);


/*
|--------------------------------------------------------------------------
| CANAL PRIVÉ D'UNE ALERTE
|--------------------------------------------------------------------------
|
| Autorisés :
|
| - administrateur actif ;
| - demandeur actif ;
| - étudiant victime actif ;
| - ambulancier actif actuellement affecté à une intervention active.
|
*/

Broadcast::channel(
    'alerte.{alerteId}',
    function (
        User $user,
        int $alerteId
    ) {
        /*
        |--------------------------------------------------------------------------
        | COMPTE ACTIF
        |--------------------------------------------------------------------------
        */

        if (!$user->is_active) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | ALERTE
        |--------------------------------------------------------------------------
        */

        $alerte =
            Alerte::query()
                ->select([
                    'id',
                    'demandeur_user_id',
                    'victime_etudiant_id',

                    /*
                     * Compatibilité V1.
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

            if (
                $alerte->victime_etudiant_id
                &&
                (int) $alerte->victime_etudiant_id
                    === (int) $etudiant->id
            ) {
                return true;
            }

            /*
             * Compatibilité V1.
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
        | Un ancien ambulancier ayant refusé ou terminé
        | une intervention ne reste pas connecté au canal
        | opérationnel d'une alerte redispatchée.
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