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

    public Alerte $alerte;

    public ?Intervention $intervention;

    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTEUR
    |--------------------------------------------------------------------------
    */

    public function __construct(
        Alerte $alerte,
        ?Intervention $intervention = null
    ) {
        /*
         * Toujours repartir de l'état réellement enregistré
         * en base au moment du broadcast.
         */
        $this->alerte = Alerte::query()
            ->with([
                'demandeur',
                'victimeEtudiant.user',

                'interventions' => function ($query) {
                    $query
                        ->with([
                            'ambulance',
                            'ambulancier',
                        ])
                        ->latest('affectee_at')
                        ->latest('id');
                },
            ])
            ->findOrFail(
                $alerte->id
            );

        /*
        |--------------------------------------------------------------------------
        | INTERVENTION EXPLICITE
        |--------------------------------------------------------------------------
        |
        | Lorsque InterventionService ou DispatchService nous transmet
        | précisément l'intervention ayant changé, il faut impérativement
        | utiliser celle-ci.
        |
        | Exemple :
        |
        | - intervention A refusée
        | - intervention B créée lors du redispatch
        |
        | Un événement concernant A ne doit pas accidentellement afficher B.
        |
        */

        if ($intervention) {
            /*
             * Vérifier que l'intervention appartient bien
             * à l'alerte concernée.
             */
            if (
                (int) $intervention->alerte_id
                ===
                (int) $this->alerte->id
            ) {
                $this->intervention = Intervention::query()
                    ->with([
                        'ambulance',
                        'ambulancier',
                    ])
                    ->find(
                        $intervention->id
                    );

                return;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | AUCUNE INTERVENTION EXPLICITE
        |--------------------------------------------------------------------------
        |
        | On recherche uniquement une intervention actuellement active.
        |
        | C'est important pour :
        |
        | statut_v2 = en_attente_ressource
        |
        | Dans ce cas, une ancienne intervention refusée ou annulée
        | ne doit surtout pas être présentée comme l'intervention actuelle.
        |
        */

        $this->intervention = $this->alerte
            ->interventions
            ->first(
                function (Intervention $item) {
                    return $item->estActive();
                }
            );
    }

    /*
    |--------------------------------------------------------------------------
    | CANAUX
    |--------------------------------------------------------------------------
    */

    public function broadcastOn(): array
    {
        /*
         * Tableau associatif :
         *
         * users.2 => PrivateChannel(...)
         *
         * Cela évite automatiquement les doublons.
         */
        $channels = [];

        /*
        |--------------------------------------------------------------------------
        | ADMINISTRATEURS
        |--------------------------------------------------------------------------
        */

        $channels['administrateurs'] =
            new PrivateChannel(
                'administrateurs'
            );

        /*
        |--------------------------------------------------------------------------
        | CANAL DE L'ALERTE
        |--------------------------------------------------------------------------
        */

        $alerteChannelName =
            'alerte.'
            . $this->alerte->id;

        $channels[$alerteChannelName] =
            new PrivateChannel(
                $alerteChannelName
            );

        /*
        |--------------------------------------------------------------------------
        | DEMANDEUR
        |--------------------------------------------------------------------------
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
        |--------------------------------------------------------------------------
        | VICTIME ÉTUDIANTE
        |--------------------------------------------------------------------------
        |
        | Exemple :
        |
        | un administrateur crée une alerte pour un étudiant.
        |
        | Le demandeur est l'administrateur, mais l'étudiant victime
        | doit lui aussi recevoir les changements relatifs à son urgence.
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
        |--------------------------------------------------------------------------
        | AMBULANCIER DE L'INTERVENTION COURANTE
        |--------------------------------------------------------------------------
        |
        | On ne diffuse pas aux anciens ambulanciers historiques.
        |
        | Exemple :
        |
        | Ambulancier A refuse.
        | Ambulancier B reçoit le redispatch.
        |
        | Une fois B affecté, A ne doit plus recevoir les changements
        | opérationnels concernant B.
        |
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
    | NOM DE L'ÉVÉNEMENT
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

        $ambulancier =
            $intervention
                ?->ambulancier;

        /*
         * Nom de la victime.
         */
        $victimeNom = trim(
            ($this->alerte->victime_prenom ?? '')
            . ' '
            . ($this->alerte->victime_nom ?? '')
        );

        if ($victimeNom === '') {
            $victimeNom = trim(
                ($this->alerte->victimeEtudiant?->prenom ?? '')
                . ' '
                . ($this->alerte->victimeEtudiant?->nom ?? '')
            );
        }

        return [
            /*
            |--------------------------------------------------------------------------
            | ALERTE
            |--------------------------------------------------------------------------
            */

            'id' =>
                $this->alerte->id,

            'reference' =>
                $this->alerte->reference,

            'demandeur_user_id' =>
                $this->alerte->demandeur_user_id,

            'victime_etudiant_id' =>
                $this->alerte->victime_etudiant_id,

            'victime' => [
                'nom_complet' =>
                    $victimeNom !== ''
                        ? $victimeNom
                        : 'Victime',

                'nom' =>
                    $this->alerte->victime_nom,

                'prenom' =>
                    $this->alerte->victime_prenom,

                'type' =>
                    $this->alerte->victime_type,
            ],

            /*
             * Compatibilité V1.
             */
            'statut' =>
                $this->alerte->statut,

            'statut_label' =>
                $this->alerte->statut_label
                ?? $this->alerte->statut,

            /*
             * Workflow V2.
             */
            'statut_v2' =>
                $this->alerte->statut_v2,

            'statut_v2_label' =>
                $this->getStatutV2Label(
                    $this->alerte->statut_v2
                ),

            /*
             * Urgence.
             */
            'niveau_urgence' =>
                $this->alerte->niveau_urgence,

            'niveau_signale' =>
                $this->alerte->niveau_signale,

            'niveau_evalue' =>
                $this->alerte->niveau_evalue,

            'type_urgence' =>
                $this->alerte->type_urgence,

            /*
             * Localisation.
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
            |--------------------------------------------------------------------------
            | INTERVENTION CONTEXTUELLE
            |--------------------------------------------------------------------------
            */

            'intervention' =>
                $intervention
                    ? [
                        'id' =>
                            $intervention->id,

                        'reference' =>
                            $intervention->reference,

                        'statut' =>
                            $intervention->statut,

                        'statut_label' =>
                            $intervention->statut_label,

                        'mode_affectation' =>
                            $intervention->mode_affectation,

                        'score_dispatch' =>
                            $intervention->score_dispatch !== null
                                ? (float) $intervention->score_dispatch
                                : null,

                        'distance_estimee_km' =>
                            $intervention->distance_estimee_km !== null
                                ? (float) $intervention->distance_estimee_km
                                : null,

                        'duree_estimee_min' =>
                            $intervention->duree_estimee_min !== null
                                ? (float) $intervention->duree_estimee_min
                                : null,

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

                        'refusee_at' =>
                            $intervention
                                ->refusee_at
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

                        'motif_refus' =>
                            $intervention->motif_refus,

                        'motif_annulation' =>
                            $intervention->motif_annulation,

                        'destination' =>
                            $intervention->destination,
                    ]
                    : null,

            /*
            |--------------------------------------------------------------------------
            | AMBULANCE
            |--------------------------------------------------------------------------
            */

            'ambulance' =>
                $ambulance
                    ? [
                        'id' =>
                            $ambulance->id,

                        'immatriculation' =>
                            $ambulance->immatriculation,

                        'marque' =>
                            $ambulance->marque,

                        'modele' =>
                            $ambulance->modele,

                        'statut' =>
                            $ambulance->statut,

                        'statut_disponibilite' =>
                            $ambulance->statut_disponibilite,

                        'latitude' =>
                            $ambulance->latitude !== null
                                ? (float) $ambulance->latitude
                                : null,

                        'longitude' =>
                            $ambulance->longitude !== null
                                ? (float) $ambulance->longitude
                                : null,

                        'position_updated_at' =>
                            $ambulance
                                ->position_updated_at
                                ?->toISOString(),
                    ]
                    : null,

            /*
            |--------------------------------------------------------------------------
            | AMBULANCIER
            |--------------------------------------------------------------------------
            */

            'ambulancier' =>
                $ambulancier
                    ? [
                        'id' =>
                            $ambulancier->id,

                        'name' =>
                            $ambulancier->name,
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
    | LABEL DU STATUT V2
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