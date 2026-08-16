<?php

namespace App\Events;

use App\Models\Alerte;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NouvelleAlerteEvent implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public Alerte $alerte;

    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTEUR
    |--------------------------------------------------------------------------
    */

    public function __construct(
        Alerte $alerte
    ) {
        /*
         * Toujours repartir de l'état réellement enregistré
         * en base au moment du broadcast.
         */
        $this->alerte = $alerte
            ->refresh()
            ->load([
                /*
                 * Compatibilité V1.
                 */
                'etudiant.user',

                /*
                 * V2.
                 */
                'demandeur',
                'victimeEtudiant.user',
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CANAUX
    |--------------------------------------------------------------------------
    |
    | Une nouvelle alerte est diffusée :
    |
    | - aux administrateurs ;
    | - au demandeur ;
    | - à l'étudiant victime ;
    | - sur le canal privé spécifique de l'alerte.
    |
    | À ce stade, aucun ambulancier n'est nécessairement affecté.
    |
    | L'affectation sera ensuite diffusée par :
    |
    | StatutAlerteChangeEvent
    |
    */

    public function broadcastOn(): array
    {
        /*
         * Tableau associatif :
         *
         * le nom du channel devient la clé.
         *
         * Cela évite naturellement les doublons.
         *
         * Exemple :
         *
         * demandeur = étudiant victime
         *
         * users.7 ne sera ajouté qu'une seule fois.
         */
        $channels = [];

        /*
        |----------------------------------------------------------------------
        | ADMINISTRATEURS
        |----------------------------------------------------------------------
        */

        $channels['administrateurs'] =
            new PrivateChannel(
                'administrateurs'
            );

        /*
        |----------------------------------------------------------------------
        | CANAL PRIVÉ DE L'ALERTE
        |----------------------------------------------------------------------
        */

        $alerteChannelName =
            'alerte.'
            . $this->alerte->id;

        $channels[$alerteChannelName] =
            new PrivateChannel(
                $alerteChannelName
            );

        /*
        |----------------------------------------------------------------------
        | DEMANDEUR
        |----------------------------------------------------------------------
        */

        if (
            $this->alerte->demandeur_user_id
        ) {
            $channelName =
                'users.'
                . $this->alerte->demandeur_user_id;

            $channels[$channelName] =
                new PrivateChannel(
                    $channelName
                );
        }

        /*
        |----------------------------------------------------------------------
        | ÉTUDIANT VICTIME
        |----------------------------------------------------------------------
        |
        | Cas important :
        |
        | un administrateur peut créer une alerte pour un étudiant.
        |
        | Dans ce cas :
        |
        | demandeur = administrateur
        | victime    = étudiant
        |
        | L'étudiant victime doit donc recevoir lui aussi
        | l'événement "nouvelle.alerte".
        |
        */

        $victimeUserId =
            $this->alerte
                ->victimeEtudiant
                ?->user_id;

        if ($victimeUserId) {
            $channelName =
                'users.'
                . $victimeUserId;

            $channels[$channelName] =
                new PrivateChannel(
                    $channelName
                );
        }

        /*
         * array_values() retire simplement
         * les clés associatives utilisées
         * pour éviter les doublons.
         */
        return array_values(
            $channels
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NOM DE L'ÉVÉNEMENT
    |--------------------------------------------------------------------------
    */

    public function broadcastAs(): string
    {
        return 'nouvelle.alerte';
    }

    /*
    |--------------------------------------------------------------------------
    | PAYLOAD
    |--------------------------------------------------------------------------
    */

    public function broadcastWith(): array
    {
        /*
        |----------------------------------------------------------------------
        | NOM DE LA VICTIME
        |----------------------------------------------------------------------
        */

        /*
         * Source principale V2 :
         *
         * les informations figées dans l'alerte.
         */
        $victimeNom = trim(
            ($this->alerte->victime_prenom ?? '')
            . ' '
            . ($this->alerte->victime_nom ?? '')
        );

        /*
         * Fallback relation V2.
         */
        if ($victimeNom === '') {
            $victimeNom = trim(
                ($this->alerte->victimeEtudiant?->prenom ?? '')
                . ' '
                . ($this->alerte->victimeEtudiant?->nom ?? '')
            );
        }

        /*
         * Fallback compatibilité V1.
         */
        if ($victimeNom === '') {
            $victimeNom = trim(
                ($this->alerte->etudiant?->prenom ?? '')
                . ' '
                . ($this->alerte->etudiant?->nom ?? '')
            );
        }

        /*
        |----------------------------------------------------------------------
        | NIVEAU D'URGENCE EFFECTIF
        |----------------------------------------------------------------------
        |
        | Ordre de priorité :
        |
        | 1. niveau_evalue
        | 2. niveau_signale
        | 3. niveau_urgence V1
        |
        */

        $niveauEffectif =
            $this->alerte->niveau_evalue
            ?? $this->alerte->niveau_signale
            ?? $this->alerte->niveau_urgence;

        return [
            /*
            |------------------------------------------------------------------
            | ALERTE
            |------------------------------------------------------------------
            */

            'id' =>
                $this->alerte->id,

            'reference' =>
                $this->alerte->reference,

            /*
            |------------------------------------------------------------------
            | VICTIME
            |------------------------------------------------------------------
            |
            | IMPORTANT :
            |
            | "victime" reste volontairement une STRING
            | afin de rester compatible avec ton frontend actuel :
            |
            | data.victime
            |
            */

            'victime' =>
                $victimeNom !== ''
                    ? $victimeNom
                    : 'Victime',

            'victime_etudiant_id' =>
                $this->alerte->victime_etudiant_id,

            'victime_type' =>
                $this->alerte->victime_type,

            /*
            |------------------------------------------------------------------
            | DEMANDEUR
            |------------------------------------------------------------------
            */

            'demandeur_user_id' =>
                $this->alerte->demandeur_user_id,

            /*
            |------------------------------------------------------------------
            | URGENCE
            |------------------------------------------------------------------
            */

            'description' =>
                $this->alerte->description_etat,

            'type_urgence' =>
                $this->alerte->type_urgence,

            'niveau_urgence' =>
                $niveauEffectif,

            'niveau_signale' =>
                $this->alerte->niveau_signale,

            'niveau_evalue' =>
                $this->alerte->niveau_evalue,

            /*
            |------------------------------------------------------------------
            | LOCALISATION
            |------------------------------------------------------------------
            */

            'localisation' =>
                $this->alerte->localisation,

            'latitude' =>
                $this->alerte->latitude !== null
                    ? (float) $this->alerte->latitude
                    : null,

            'longitude' =>
                $this->alerte->longitude !== null
                    ? (float) $this->alerte->longitude
                    : null,

            /*
            |------------------------------------------------------------------
            | WORKFLOW
            |------------------------------------------------------------------
            */

            /*
             * Compatibilité V1.
             */
            'statut' =>
                $this->alerte->statut,

            /*
             * Workflow V2.
             */
            'statut_v2' =>
                $this->alerte->statut_v2,

            /*
            |------------------------------------------------------------------
            | DATE
            |------------------------------------------------------------------
            */

            'date_heure' =>
                $this->alerte
                    ->date_heure
                    ?->toISOString(),

            'updated_at' =>
                $this->alerte
                    ->updated_at
                    ?->toISOString(),

            /*
             * Utile notamment pour le debug
             * et le traitement anti-doublon frontend.
             */
            'broadcasted_at' =>
                now()
                    ->toISOString(),
        ];
    }
}