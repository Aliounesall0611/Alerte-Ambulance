<?php

namespace App\Services;

use App\Models\Alerte;
use App\Models\Intervention;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class DispatchQueueService
{
    public function __construct(
        protected DispatchService $dispatchService,
        protected AlerteWorkflowService $alerteWorkflowService
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | TRAITER LA FILE D'ATTENTE
    |--------------------------------------------------------------------------
    |
    | Cette méthode est appelée lorsqu'une ressource vient
    | potentiellement de se libérer :
    |
    | - refus d'une intervention ;
    | - fin d'une intervention ;
    | - annulation d'une intervention.
    |
    | Responsabilité :
    |
    | 1. choisir UNE alerte en attente ;
    | 2. respecter sa priorité effective ;
    | 3. éviter qu'un autre processus choisisse la même ;
    | 4. réserver l'alerte en la passant à "en_dispatch" ;
    | 5. laisser DispatchService choisir la meilleure ambulance.
    |
    */

    public function traiter(
        ?int $alerteAvecAmbulanceExclueId = null,
        array $ambulancesExclues = []
    ): ?Intervention {
        /*
        |--------------------------------------------------------------------------
        | 1. NETTOYER LES EXCLUSIONS
        |--------------------------------------------------------------------------
        */

        $ambulancesExclues =
            collect($ambulancesExclues)
                ->filter(
                    fn ($id) =>
                        is_numeric($id)
                )
                ->map(
                    fn ($id) =>
                        (int) $id
                )
                ->filter(
                    fn ($id) =>
                        $id > 0
                )
                ->unique()
                ->values()
                ->all();

        /*
        |--------------------------------------------------------------------------
        | 2. RÉSERVER ATOMIQUEMENT UNE ALERTE
        |--------------------------------------------------------------------------
        |
        | PostgreSQL :
        |
        | FOR UPDATE SKIP LOCKED
        |
        | permet à deux processus concurrents de ne pas
        | sélectionner la même alerte.
        |
        | Exemple :
        |
        | Processus A verrouille #20
        | Processus B ignore #20 et peut prendre #21.
        |
        */

        try {
            $alerte =
                DB::transaction(
                    function () {
                        /*
                        |--------------------------------------------------------------------------
                        | SÉLECTION DE L'ALERTE
                        |--------------------------------------------------------------------------
                        |
                        | Nous sélectionnons volontairement uniquement :
                        |
                        |     en_attente_ressource
                        |
                        | Une alerte "en_dispatch" peut déjà être
                        | actuellement traitée par un autre processus.
                        |
                        */

                        $alerte =
                            Alerte::query()
                                ->where(
                                    'statut_v2',
                                    'en_attente_ressource'
                                )

                                /*
                                 * Une alerte possédant déjà une
                                 * intervention active ne doit jamais
                                 * retourner dans le moteur.
                                 */
                                ->whereDoesntHave(
                                    'interventions',
                                    function ($query) {
                                        $query->actives();
                                    }
                                )

                                /*
                                |--------------------------------------------------------------------------
                                | PRIORITÉ EFFECTIVE
                                |--------------------------------------------------------------------------
                                |
                                | Ordre de résolution :
                                |
                                | niveau_evalue
                                |      ↓
                                | niveau_signale
                                |      ↓
                                | niveau_urgence
                                |      ↓
                                | normale
                                |
                                | critique = 1
                                | elevee   = 2
                                | normale  = 3
                                |
                                */

                                ->orderByRaw(
                                    "
                                    CASE
                                        WHEN COALESCE(
                                            niveau_evalue,
                                            niveau_signale,
                                            niveau_urgence,
                                            'normale'
                                        ) = 'critique'
                                            THEN 1

                                        WHEN COALESCE(
                                            niveau_evalue,
                                            niveau_signale,
                                            niveau_urgence,
                                            'normale'
                                        ) = 'elevee'
                                            THEN 2

                                        ELSE 3
                                    END ASC
                                    "
                                )

                                /*
                                 * À priorité identique :
                                 * la plus ancienne alerte gagne.
                                 */
                                ->orderBy(
                                    'created_at',
                                    'asc'
                                )

                                /*
                                 * Départage final déterministe.
                                 */
                                ->orderBy(
                                    'id',
                                    'asc'
                                )

                                /*
                                |--------------------------------------------------------------------------
                                | VERROU CONCURRENT POSTGRESQL
                                |--------------------------------------------------------------------------
                                |
                                | Ne pas attendre une ligne déjà
                                | verrouillée par un autre processus.
                                |
                                */
                                ->lock(
                                    'FOR UPDATE SKIP LOCKED'
                                )

                                ->first();

                        /*
                         * Aucune alerte en attente.
                         */
                        if (!$alerte) {
                            return null;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | DOUBLE VÉRIFICATION SOUS VERROU
                        |--------------------------------------------------------------------------
                        |
                        | Le WHERE précédent protège déjà la requête.
                        | Cette vérification rend néanmoins la règle
                        | explicite avant le changement d'état.
                        |
                        */

                        if (
                            $alerte
                                ->interventions()
                                ->actives()
                                ->exists()
                        ) {
                            return null;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | RÉSERVER L'ALERTE
                        |--------------------------------------------------------------------------
                        |
                        | en_attente_ressource
                        |          ↓
                        |      en_dispatch
                        |
                        | Nous utilisons le workflow officiel plutôt
                        | qu'un update direct.
                        |
                        */

                        $alerte =
                            $this
                                ->alerteWorkflowService
                                ->transitionner(
                                    $alerte,
                                    'en_dispatch'
                                );

                        /*
                         * Retourner une instance fraîche.
                         */
                        return $alerte->refresh();
                    },

                    attempts: 3
                );

        } catch (Throwable $e) {
            Log::error(
                'Réservation d’une alerte dans la file de dispatch impossible',
                [
                    'alerte_exclusion_id' =>
                        $alerteAvecAmbulanceExclueId,

                    'ambulances_exclues' =>
                        $ambulancesExclues,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | 3. AUCUNE ALERTE À TRAITER
        |--------------------------------------------------------------------------
        */

        if (!$alerte) {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | 4. EXCLUSION APRÈS REFUS
        |--------------------------------------------------------------------------
        |
        | Exemple :
        |
        | - ambulance #3 refuse alerte #15 ;
        | - alerte #15 retourne dans la file ;
        | - si #15 reste l'alerte la plus prioritaire,
        |   ambulance #3 ne doit pas lui être réaffectée ;
        | - si #18 passe devant #15, ambulance #3 peut être
        |   parfaitement utilisée pour #18.
        |
        */

        $exclusionsPourCetteAlerte =
            (
                $alerteAvecAmbulanceExclueId !== null
                &&
                (int) $alerte->id
                ===
                (int) $alerteAvecAmbulanceExclueId
            )
                ? $ambulancesExclues
                : [];

        /*
        |--------------------------------------------------------------------------
        | 5. DISPATCHER L'ALERTE RÉSERVÉE
        |--------------------------------------------------------------------------
        |
        | À ce stade :
        |
        | - la sélection de l'alerte est terminée ;
        | - la transaction de réservation est commitée ;
        | - l'alerte est "en_dispatch" ;
        | - les autres processus ne la considèrent plus
        |   comme une alerte en attente.
        |
        | DispatchService peut maintenant sélectionner
        | la meilleure ambulance.
        |
        */

        try {
            return $this
                ->dispatchService
                ->dispatcher(
                    $alerte,
                    $exclusionsPourCetteAlerte
                );

        } catch (Throwable $e) {
            /*
            |--------------------------------------------------------------------------
            | 6. ÉCHEC TECHNIQUE DU DISPATCH
            |--------------------------------------------------------------------------
            |
            | Le DispatchService remet normalement lui-même
            | l'alerte en "en_attente_ressource" lorsqu'il ne
            | trouve aucune ressource.
            |
            | Mais une exception technique peut se produire
            | avant cette étape.
            |
            | Nous faisons donc une récupération de sécurité :
            |
            | - seulement si l'alerte est encore en_dispatch ;
            | - seulement si aucune intervention active n'existe.
            |
            */

            $this->restaurerEnAttenteSiNecessaire(
                $alerte
            );

            Log::error(
                'Traitement de la file de dispatch impossible',
                [
                    'alerte_id' =>
                        $alerte->id,

                    'alerte_exclusion_id' =>
                        $alerteAvecAmbulanceExclueId,

                    'ambulances_exclues' =>
                        $ambulancesExclues,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RESTAURATION APRÈS ERREUR
    |--------------------------------------------------------------------------
    |
    | Une erreur technique peut survenir après que l'alerte
    | a été réservée en "en_dispatch", mais avant que
    | DispatchService termine correctement.
    |
    | Sans récupération, l'alerte pourrait rester bloquée
    | indéfiniment dans "en_dispatch".
    |
    */

    protected function restaurerEnAttenteSiNecessaire(
        Alerte $alerte
    ): void {
        try {
            DB::transaction(
                function () use (
                    $alerte
                ) {
                    /*
                     * Recharger et verrouiller l'alerte.
                     */
                    $alerteVerrouillee =
                        Alerte::query()
                            ->lockForUpdate()
                            ->find(
                                $alerte->id
                            );

                    /*
                     * L'alerte peut avoir été supprimée.
                     */
                    if (!$alerteVerrouillee) {
                        return;
                    }

                    /*
                     * Un autre processus a peut-être déjà
                     * terminé le dispatch.
                     */
                    if (
                        $alerteVerrouillee->statut_v2
                        !== 'en_dispatch'
                    ) {
                        return;
                    }

                    /*
                     * Une intervention peut avoir été créée
                     * malgré l'exception remontée.
                     *
                     * Dans ce cas, ne surtout pas remettre
                     * l'alerte en attente.
                     */
                    if (
                        $alerteVerrouillee
                            ->interventions()
                            ->actives()
                            ->exists()
                    ) {
                        return;
                    }

                    /*
                     * Retour propre dans la file.
                     */
                    $this
                        ->alerteWorkflowService
                        ->transitionner(
                            $alerteVerrouillee,
                            'en_attente_ressource'
                        );
                },

                attempts: 3
            );

        } catch (Throwable $e) {
            /*
             * Ne jamais masquer l'erreur initiale
             * du dispatch à cause d'une erreur secondaire
             * de récupération.
             */
            Log::critical(
                'Impossible de restaurer une alerte bloquée en dispatch',
                [
                    'alerte_id' =>
                        $alerte->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }
    }
}