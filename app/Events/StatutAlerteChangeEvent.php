<?php

namespace App\Events;

use App\Models\Alerte;
use App\Models\Intervention;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StatutAlerteChangeEvent implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    protected Alerte $alerte;

    protected ?Intervention $intervention;

    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTEUR
    |--------------------------------------------------------------------------
    */

    public function __construct(
        Alerte $alerte,
        ?Intervention $intervention = null
    ) {
        $this->alerte =
            Alerte::query()
                ->with([
                    'demandeur',
                    'victimeEtudiant',

                    'interventions' =>
                        function ($query) {
                            $query
                                ->with([
                                    'ambulance',
                                ])
                                ->latest(
                                    'affectee_at'
                                )
                                ->latest(
                                    'id'
                                );
                        },
                ])
                ->findOrFail(
                    $alerte->id
                );

        /*
        |--------------------------------------------------------------------------
        | INTERVENTION EXPLICITE
        |--------------------------------------------------------------------------
        */

        if (
            $intervention
            &&
            (int) $intervention
                ->alerte_id
            ===
            (int) $this
                ->alerte
                ->id
        ) {
            $this->intervention =
                Intervention::query()
                    ->with(
                        'ambulance'
                    )
                    ->find(
                        $intervention->id
                    );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | INTERVENTION ACTIVE
        |--------------------------------------------------------------------------
        */

        $this->intervention =
            $this->alerte
                ->interventions
                ->first(
                    fn (
                        Intervention $item
                    ) =>
                        $item->estActive()
                );
    }

    /*
    |--------------------------------------------------------------------------
    | CANAUX
    |--------------------------------------------------------------------------
    |
    | On ne diffuse plus sur alerte.{id}.
    |
    | Cela empêche notamment qu'un ancien ambulancier ayant conservé
    | une souscription ouverte continue à recevoir les événements après
    | un refus puis un redispatch.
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
         * Victime.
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
         * Ambulancier de l'intervention CONTEXTUELLE.
         *
         * Lors d'un refus :
         * l'ancien ambulancier reçoit son propre événement de refus.
         *
         * Lors du redispatch suivant :
         * seule la nouvelle intervention détermine le destinataire.
         */
        $ambulancierUserId =
            $this->intervention
                ?->ambulancier_user_id;

        if ($ambulancierUserId) {
            $channelName =
                'users.'
                . $ambulancierUserId;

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
        return 'statut.change';
    }

    /*
    |--------------------------------------------------------------------------
    | PAYLOAD
    |--------------------------------------------------------------------------
    */

    public function broadcastWith(): array
    {
        $intervention =
            $this->intervention;

        $ambulance =
            $intervention
                ?->ambulance;

        /*
        |--------------------------------------------------------------------------
        | VICTIME
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | NIVEAU EFFECTIF
        |--------------------------------------------------------------------------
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
            | ALERTE
            |--------------------------------------------------------------------------
            */

            'id' =>
                $this->alerte->id,

            'reference' =>
                $this->alerte
                    ->reference,

            'victime' => [
                'nom_complet' =>
                    $victimeNom !== ''
                        ? $victimeNom
                        : 'Victime',

                'type' =>
                    $this->alerte
                        ->victime_type,
            ],

            /*
            |--------------------------------------------------------------------------
            | STATUT
            |--------------------------------------------------------------------------
            */

            'statut' =>
                $this->alerte
                    ->statut,

            'statut_label' =>
                $this->alerte
                    ->statut_label
                ??
                $this->alerte
                    ->statut,

            'statut_v2' =>
                $this->alerte
                    ->statut_v2,

            'statut_v2_label' =>
                $this
                    ->getStatutV2Label(
                        $this->alerte
                            ->statut_v2
                    ),

            /*
            |--------------------------------------------------------------------------
            | URGENCE
            |--------------------------------------------------------------------------
            |
            | Une seule valeur dérivée.
            |
            | Les sources internes du triage ne sont pas diffusées.
            |
            */

            'niveau_urgence' =>
                $niveauEffectif,

            'type_urgence' =>
                $this->alerte
                    ->type_urgence,

            /*
            |--------------------------------------------------------------------------
            | LOCALISATION DE L'URGENCE
            |--------------------------------------------------------------------------
            |
            | Le demandeur / victime connaît sa propre alerte et
            | l'ambulancier courant en a besoin opérationnellement.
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
            | INTERVENTION
            |--------------------------------------------------------------------------
            |
            | Payload volontairement minimal.
            |
            */

            'intervention' =>
                $intervention
                    ? [
                        'id' =>
                            $intervention->id,

                        'reference' =>
                            $intervention
                                ->reference,

                        'statut' =>
                            $intervention
                                ->statut,

                        'statut_label' =>
                            $intervention
                                ->statut_label,

                        /*
                         * ETA peut être utile à toutes
                         * les parties concernées.
                         */
                        'eta_at' =>
                            $intervention
                                ->eta_at
                                ?->toISOString(),

                        'affectee_at' =>
                            $intervention
                                ->affectee_at
                                ?->toISOString(),

                        'acceptee_at' =>
                            $intervention
                                ->acceptee_at
                                ?->toISOString(),

                        'depart_at' =>
                            $intervention
                                ->depart_at
                                ?->toISOString(),

                        'arrivee_at' =>
                            $intervention
                                ->arrivee_at
                                ?->toISOString(),

                        'prise_en_charge_at' =>
                            $intervention
                                ->prise_en_charge_at
                                ?->toISOString(),

                        'transport_at' =>
                            $intervention
                                ->transport_at
                                ?->toISOString(),

                        'terminee_at' =>
                            $intervention
                                ->terminee_at
                                ?->toISOString(),

                        'annulee_at' =>
                            $intervention
                                ->annulee_at
                                ?->toISOString(),
                    ]
                    : null,

            /*
            |--------------------------------------------------------------------------
            | AMBULANCE
            |--------------------------------------------------------------------------
            |
            | Identification seulement.
            |
            | PAS de GPS de flotte dans le broadcast partagé.
            |
            */

            'ambulance' =>
                $ambulance
                    ? [
                        'id' =>
                            $ambulance->id,

                        'immatriculation' =>
                            $ambulance
                                ->immatriculation,

                        'marque' =>
                            $ambulance
                                ->marque,

                        'modele' =>
                            $ambulance
                                ->modele,

                        'statut_disponibilite' =>
                            $ambulance
                                ->statut_disponibilite,
                    ]
                    : null,

            /*
            |--------------------------------------------------------------------------
            | HORODATAGE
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

    /*
    |--------------------------------------------------------------------------
    | LABEL V2
    |--------------------------------------------------------------------------
    */

    protected function getStatutV2Label(
        ?string $statut
    ): string {
        return match ($statut) {
            'soumise' =>
                'Soumise',

            'validee' =>
                'Validée',

            'en_dispatch' =>
                'Recherche d’une ambulance',

            'en_attente_ressource' =>
                'En attente d’une ambulance',

            'affectee' =>
                'Ambulance affectée',

            'en_intervention' =>
                'Intervention en cours',

            'cloturee' =>
                'Clôturée',

            'annulee' =>
                'Annulée',

            null =>
                'État inconnu',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $statut
                    )
                ),
        };
    }
}