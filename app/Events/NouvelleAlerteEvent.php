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

    protected Alerte $alerte;

    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTEUR
    |--------------------------------------------------------------------------
    */

    public function __construct(
        Alerte $alerte
    ) {
        $this->alerte =
    Alerte::query()
        ->with([
            /*
             * Compatibilité V1.
             */
            'etudiant',

            /*
             * V2 :
             * nécessaire notamment pour obtenir
             * victimeEtudiant->user_id.
             */
            'victimeEtudiant',
        ])
        ->findOrFail(
            $alerte->id
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CANAUX
    |--------------------------------------------------------------------------
    |
    | IMPORTANT :
    |
    | On n'utilise plus alerte.{id} comme canal de diffusion sensible.
    |
    | Une autorisation de canal privé protège la souscription,
    | mais un ancien participant peut rester abonné côté client après
    | un changement métier.
    |
    | Les canaux utilisateurs constituent ici la frontière stable :
    |
    | - administrateurs ;
    | - demandeur ;
    | - victime.
    |
    */

    public function broadcastOn(): array
    {
        $channels = [];

        /*
         * Administrateurs.
         */
        $channels['administrateurs'] =
            new PrivateChannel(
                'administrateurs'
            );

        /*
         * Demandeur.
         */
        if (
            $this->alerte
                ->demandeur_user_id
        ) {
            $channelName =
                'users.'
                . $this->alerte
                    ->demandeur_user_id;

            $channels[$channelName] =
                new PrivateChannel(
                    $channelName
                );
        }

        /*
         * Étudiant victime.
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

        return array_values(
            $channels
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NOM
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
        $victimeNom =
            trim(
                ($this->alerte
                    ->victime_prenom ?? '')
                . ' '
                . ($this->alerte
                    ->victime_nom ?? '')
            );

        if ($victimeNom === '') {
            $victimeNom =
                trim(
                    ($this->alerte
                        ->victimeEtudiant
                        ?->prenom ?? '')
                    . ' '
                    . ($this->alerte
                        ->victimeEtudiant
                        ?->nom ?? '')
                );
        }

        if ($victimeNom === '') {
            $victimeNom =
                trim(
                    ($this->alerte
                        ->etudiant
                        ?->prenom ?? '')
                    . ' '
                    . ($this->alerte
                        ->etudiant
                        ?->nom ?? '')
                );
        }

        /*
         * On expose uniquement le niveau EFFECTIF.
         *
         * On ne diffuse pas :
         *
         * - niveau_signale ;
         * - niveau_evalue ;
         *
         * qui représentent des détails internes du mécanisme de triage.
         */
        $niveauEffectif =
            $this->alerte
                ->niveau_evalue
            ??
            $this->alerte
                ->niveau_signale
            ??
            $this->alerte
                ->niveau_urgence
            ??
            'normale';

        return [
            /*
            |--------------------------------------------------------------------------
            | IDENTIFICATION
            |--------------------------------------------------------------------------
            */

            'id' =>
                $this->alerte->id,

            'reference' =>
                $this->alerte
                    ->reference,

            /*
            |--------------------------------------------------------------------------
            | VICTIME
            |--------------------------------------------------------------------------
            */

            /*
             * On conserve une string pour compatibilité
             * avec le frontend existant.
             */
            'victime' =>
                $victimeNom !== ''
                    ? $victimeNom
                    : 'Victime',

            'victime_type' =>
                $this->alerte
                    ->victime_type,

            /*
            |--------------------------------------------------------------------------
            | URGENCE
            |--------------------------------------------------------------------------
            */

            'description' =>
                $this->alerte
                    ->description_etat,

            'type_urgence' =>
                $this->alerte
                    ->type_urgence,

            /*
             * Nom historique conservé pour le frontend,
             * mais cette valeur représente désormais
             * uniquement le niveau effectif.
             */
            'niveau_urgence' =>
                $niveauEffectif,

            /*
            |--------------------------------------------------------------------------
            | LOCALISATION
            |--------------------------------------------------------------------------
            |
            | Ces données sont nécessaires aux utilisateurs directement
            | concernés par l'alerte et à l'administration.
            |
            */

            'localisation' =>
                $this->alerte
                    ->localisation,

            'latitude' =>
                $this->alerte
                    ->latitude !== null
                    ? (float)
                        $this->alerte
                            ->latitude
                    : null,

            'longitude' =>
                $this->alerte
                    ->longitude !== null
                    ? (float)
                        $this->alerte
                            ->longitude
                    : null,

            /*
            |--------------------------------------------------------------------------
            | WORKFLOW
            |--------------------------------------------------------------------------
            */

            'statut' =>
                $this->alerte
                    ->statut,

            'statut_v2' =>
                $this->alerte
                    ->statut_v2,

            /*
            |--------------------------------------------------------------------------
            | DATES
            |--------------------------------------------------------------------------
            */

            'date_heure' =>
                $this->alerte
                    ->date_heure
                    ?->toISOString(),

            'updated_at' =>
                $this->alerte
                    ->updated_at
                    ?->toISOString(),

            'broadcasted_at' =>
                now()
                    ->toISOString(),
        ];
    }
}