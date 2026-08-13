<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Intervention extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        /*
        |--------------------------------------------------------------------------
        | Identification
        |--------------------------------------------------------------------------
        */

        'reference',

        /*
        |--------------------------------------------------------------------------
        | Relations
        |--------------------------------------------------------------------------
        */

        'alerte_id',
        'ambulance_id',
        'ambulancier_user_id',
        'affectee_par_user_id',

        /*
        |--------------------------------------------------------------------------
        | Affectation / Workflow
        |--------------------------------------------------------------------------
        */

        'mode_affectation',
        'statut',

        /*
        |--------------------------------------------------------------------------
        | Informations de dispatch
        |--------------------------------------------------------------------------
        */

        'score_dispatch',
        'distance_estimee_km',
        'duree_estimee_min',
        'eta_at',

        /*
        |--------------------------------------------------------------------------
        | Motifs / Notes
        |--------------------------------------------------------------------------
        */

        'motif_refus',
        'motif_annulation',
        'notes_intervention',
        'destination',

        /*
        |--------------------------------------------------------------------------
        | Dates métier
        |--------------------------------------------------------------------------
        */

        'affectee_at',
        'acceptee_at',
        'refusee_at',
        'depart_at',
        'arrivee_at',
        'prise_en_charge_at',
        'transport_at',
        'terminee_at',
        'annulee_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            /*
             * Données numériques
             */
            'score_dispatch' => 'decimal:3',
            'distance_estimee_km' => 'decimal:2',
            'duree_estimee_min' => 'decimal:2',

            /*
             * ETA
             */
            'eta_at' => 'datetime',

            /*
             * Dates du workflow
             */
            'affectee_at' => 'datetime',
            'acceptee_at' => 'datetime',
            'refusee_at' => 'datetime',
            'depart_at' => 'datetime',
            'arrivee_at' => 'datetime',
            'prise_en_charge_at' => 'datetime',
            'transport_at' => 'datetime',
            'terminee_at' => 'datetime',
            'annulee_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | STATUTS
    |--------------------------------------------------------------------------
    |
    | Workflow métier :
    |
    | affectee
    |    │
    |    ├─────► refusee
    |    │
    |    ▼
    | acceptee
    |    │
    |    ▼
    | en_route
    |    │
    |    ▼
    | sur_place
    |    │
    |    ▼
    | prise_en_charge
    |    │
    |    ├─────► terminee
    |    │
    |    ▼
    | en_transport
    |    │
    |    ▼
    | terminee
    |
    | Une intervention active peut également être annulée.
    |
    */

    public const STATUT_AFFECTEE = 'affectee';
    public const STATUT_ACCEPTEE = 'acceptee';
    public const STATUT_REFUSEE = 'refusee';
    public const STATUT_EN_ROUTE = 'en_route';
    public const STATUT_SUR_PLACE = 'sur_place';
    public const STATUT_PRISE_EN_CHARGE = 'prise_en_charge';
    public const STATUT_EN_TRANSPORT = 'en_transport';
    public const STATUT_TERMINEE = 'terminee';
    public const STATUT_ANNULEE = 'annulee';

    /**
     * Tous les statuts possibles d'une intervention.
     */
    public const STATUTS = [
        self::STATUT_AFFECTEE,
        self::STATUT_ACCEPTEE,
        self::STATUT_REFUSEE,
        self::STATUT_EN_ROUTE,
        self::STATUT_SUR_PLACE,
        self::STATUT_PRISE_EN_CHARGE,
        self::STATUT_EN_TRANSPORT,
        self::STATUT_TERMINEE,
        self::STATUT_ANNULEE,
    ];

    /**
     * Statuts considérés comme actifs.
     *
     * Ces valeurs doivent correspondre exactement aux statuts
     * utilisés dans les index PostgreSQL partiels :
     *
     * uq_alerte_intervention_active
     * uq_ambulance_intervention_active
     * uq_ambulancier_intervention_active
     */
    public const STATUTS_ACTIFS = [
        self::STATUT_AFFECTEE,
        self::STATUT_ACCEPTEE,
        self::STATUT_EN_ROUTE,
        self::STATUT_SUR_PLACE,
        self::STATUT_PRISE_EN_CHARGE,
        self::STATUT_EN_TRANSPORT,
    ];

    /**
     * Statuts finaux.
     *
     * Une intervention ayant atteint l'un de ces statuts
     * n'est plus considérée comme active.
     */
    public const STATUTS_FINAUX = [
        self::STATUT_REFUSEE,
        self::STATUT_TERMINEE,
        self::STATUT_ANNULEE,
    ];

    /*
    |--------------------------------------------------------------------------
    | MODES D'AFFECTATION
    |--------------------------------------------------------------------------
    */

    public const MODE_AUTOMATIQUE = 'automatique';
    public const MODE_MANUELLE = 'manuelle';

    public const MODES_AFFECTATION = [
        self::MODE_AUTOMATIQUE,
        self::MODE_MANUELLE,
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Alerte à l'origine de cette intervention.
     *
     * Une alerte peut posséder plusieurs interventions successives.
     */
    public function alerte(): BelongsTo
    {
        return $this->belongsTo(
            Alerte::class,
            'alerte_id'
        );
    }

    /**
     * Ambulance affectée à l'intervention.
     */
    public function ambulance(): BelongsTo
    {
        return $this->belongsTo(
            Ambulance::class,
            'ambulance_id'
        );
    }

    /**
     * Ambulancier affecté à l'intervention.
     */
    public function ambulancier(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'ambulancier_user_id'
        );
    }

    /**
     * Utilisateur ayant réalisé l'affectation.
     *
     * Pour une affectation automatique, cette valeur peut être NULL.
     */
    public function affecteePar(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'affectee_par_user_id'
        );
    }

    /**
     * Historique complet des changements de statut.
     */
    public function historique(): HasMany
    {
        return $this->hasMany(
            HistoriqueIntervention::class,
            'intervention_id'
        );
    }

    /**
     * Positions GPS enregistrées pendant l'intervention.
     */
    public function positions(): HasMany
    {
        return $this->hasMany(
            PositionAmbulance::class,
            'intervention_id'
        );
    }

    /**
     * Notifications associées à cette intervention.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(
            Notification::class,
            'intervention_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Interventions actuellement actives.
     */
    public function scopeActives($query)
    {
        return $query->whereIn(
            'statut',
            self::STATUTS_ACTIFS
        );
    }

    /**
     * Interventions ayant été affectées mais pas encore acceptées.
     */
    public function scopeAffectees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_AFFECTEE
        );
    }

    /**
     * Interventions acceptées.
     */
    public function scopeAcceptees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_ACCEPTEE
        );
    }

    /**
     * Interventions refusées.
     */
    public function scopeRefusees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_REFUSEE
        );
    }

    /**
     * Interventions où l'ambulance est en déplacement.
     */
    public function scopeEnRoute($query)
    {
        return $query->where(
            'statut',
            self::STATUT_EN_ROUTE
        );
    }

    /**
     * Interventions dont l'ambulance est arrivée.
     */
    public function scopeSurPlace($query)
    {
        return $query->where(
            'statut',
            self::STATUT_SUR_PLACE
        );
    }

    /**
     * Victimes actuellement prises en charge.
     */
    public function scopePriseEnCharge($query)
    {
        return $query->where(
            'statut',
            self::STATUT_PRISE_EN_CHARGE
        );
    }

    /**
     * Victimes actuellement transportées.
     */
    public function scopeEnTransport($query)
    {
        return $query->where(
            'statut',
            self::STATUT_EN_TRANSPORT
        );
    }

    /**
     * Interventions terminées.
     */
    public function scopeTerminees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_TERMINEE
        );
    }

    /**
     * Interventions annulées.
     */
    public function scopeAnnulees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_ANNULEE
        );
    }

    /**
     * Toutes les interventions d'un ambulancier.
     */
    public function scopePourAmbulancier(
        $query,
        int $userId
    ) {
        return $query->where(
            'ambulancier_user_id',
            $userId
        );
    }

    /**
     * Toutes les interventions d'une ambulance.
     */
    public function scopePourAmbulance(
        $query,
        int $ambulanceId
    ) {
        return $query->where(
            'ambulance_id',
            $ambulanceId
        );
    }

    /**
     * Toutes les interventions liées à une alerte.
     */
    public function scopePourAlerte(
        $query,
        int $alerteId
    ) {
        return $query->where(
            'alerte_id',
            $alerteId
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES MÉTIER
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si l'intervention est toujours active.
     */
    public function estActive(): bool
    {
        return in_array(
            $this->statut,
            self::STATUTS_ACTIFS,
            true
        );
    }

    /**
     * Vérifie si l'intervention est dans un état final.
     */
    public function estFinale(): bool
    {
        return in_array(
            $this->statut,
            self::STATUTS_FINAUX,
            true
        );
    }

    /**
     * Vérifie si elle attend encore une réponse de l'ambulancier.
     */
    public function estEnAttenteAcceptation(): bool
    {
        return $this->statut === self::STATUT_AFFECTEE;
    }

    /**
     * Vérifie si elle a été acceptée.
     */
    public function estAcceptee(): bool
    {
        return $this->statut === self::STATUT_ACCEPTEE;
    }

    /**
     * Vérifie si elle a été refusée.
     */
    public function estRefusee(): bool
    {
        return $this->statut === self::STATUT_REFUSEE;
    }

    /**
     * Vérifie si l'ambulance est en route.
     */
    public function estEnRoute(): bool
    {
        return $this->statut === self::STATUT_EN_ROUTE;
    }

    /**
     * Vérifie si l'ambulance est arrivée sur place.
     */
    public function estSurPlace(): bool
    {
        return $this->statut === self::STATUT_SUR_PLACE;
    }

    /**
     * Vérifie si la victime est prise en charge.
     */
    public function estPriseEnCharge(): bool
    {
        return $this->statut === self::STATUT_PRISE_EN_CHARGE;
    }

    /**
     * Vérifie si la victime est en transport.
     */
    public function estEnTransport(): bool
    {
        return $this->statut === self::STATUT_EN_TRANSPORT;
    }

    /**
     * Vérifie si l'intervention est terminée.
     */
    public function estTerminee(): bool
    {
        return $this->statut === self::STATUT_TERMINEE;
    }

    /**
     * Vérifie si l'intervention est annulée.
     */
    public function estAnnulee(): bool
    {
        return $this->statut === self::STATUT_ANNULEE;
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSITIONS AUTORISÉES
    |--------------------------------------------------------------------------
    |
    | Le modèle ne réalise pas lui-même les transitions.
    |
    | Elles seront effectuées par InterventionService.
    |
    | Ici, on indique simplement si une transition est cohérente.
    |
    */

    public function peutPasserA(
        string $nouveauStatut
    ): bool {
        if (!in_array(
            $nouveauStatut,
            self::STATUTS,
            true
        )) {
            return false;
        }

        $transitions = [
            self::STATUT_AFFECTEE => [
                self::STATUT_ACCEPTEE,
                self::STATUT_REFUSEE,
                self::STATUT_ANNULEE,
            ],

            self::STATUT_ACCEPTEE => [
                self::STATUT_EN_ROUTE,
                self::STATUT_ANNULEE,
            ],

            self::STATUT_EN_ROUTE => [
                self::STATUT_SUR_PLACE,
                self::STATUT_ANNULEE,
            ],

            self::STATUT_SUR_PLACE => [
                self::STATUT_PRISE_EN_CHARGE,
                self::STATUT_TERMINEE,
                self::STATUT_ANNULEE,
            ],

            self::STATUT_PRISE_EN_CHARGE => [
                self::STATUT_EN_TRANSPORT,
                self::STATUT_TERMINEE,
                self::STATUT_ANNULEE,
            ],

            self::STATUT_EN_TRANSPORT => [
                self::STATUT_TERMINEE,
                self::STATUT_ANNULEE,
            ],

            /*
             * États finaux :
             * aucune nouvelle transition autorisée.
             */
            self::STATUT_REFUSEE => [],
            self::STATUT_TERMINEE => [],
            self::STATUT_ANNULEE => [],
        ];

        return in_array(
            $nouveauStatut,
            $transitions[$this->statut] ?? [],
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
    */

    /**
     * Retourne un label lisible du statut.
     */
    public function getStatutLabelAttribute(): string
    {
        return match ($this->statut) {
            self::STATUT_AFFECTEE =>
                'Affectée',

            self::STATUT_ACCEPTEE =>
                'Acceptée',

            self::STATUT_REFUSEE =>
                'Refusée',

            self::STATUT_EN_ROUTE =>
                'En route',

            self::STATUT_SUR_PLACE =>
                'Sur place',

            self::STATUT_PRISE_EN_CHARGE =>
                'Victime prise en charge',

            self::STATUT_EN_TRANSPORT =>
                'En transport',

            self::STATUT_TERMINEE =>
                'Terminée',

            self::STATUT_ANNULEE =>
                'Annulée',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $this->statut ?? ''
                    )
                ),
        };
    }

    /**
     * Label du mode d'affectation.
     */
    public function getModeAffectationLabelAttribute(): string
    {
        return match ($this->mode_affectation) {
            self::MODE_AUTOMATIQUE =>
                'Automatique',

            self::MODE_MANUELLE =>
                'Manuelle',

            default =>
                ucfirst(
                    $this->mode_affectation ?? ''
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS / INDICATEURS
    |--------------------------------------------------------------------------
    */

    /**
     * Temps entre l'affectation et l'acceptation.
     */
    public function getTempsAcceptationAttribute(): ?float
    {
        if (
            !$this->affectee_at
            || !$this->acceptee_at
        ) {
            return null;
        }

        return $this->affectee_at
            ->diffInMinutes(
                $this->acceptee_at
            );
    }

    /**
     * Temps entre le départ et l'arrivée sur place.
     */
    public function getTempsArriveeAttribute(): ?float
    {
        if (
            !$this->depart_at
            || !$this->arrivee_at
        ) {
            return null;
        }

        return $this->depart_at
            ->diffInMinutes(
                $this->arrivee_at
            );
    }

    /**
     * Temps entre l'affectation et la prise en charge effective.
     */
    public function getTempsPriseEnChargeAttribute(): ?float
    {
        if (
            !$this->affectee_at
            || !$this->prise_en_charge_at
        ) {
            return null;
        }

        return $this->affectee_at
            ->diffInMinutes(
                $this->prise_en_charge_at
            );
    }

    /**
     * Durée du transport.
     */
    public function getDureeTransportAttribute(): ?float
    {
        if (
            !$this->transport_at
            || !$this->terminee_at
        ) {
            return null;
        }

        return $this->transport_at
            ->diffInMinutes(
                $this->terminee_at
            );
    }

    /**
     * Durée totale de l'intervention.
     */
    public function getDureeTotaleAttribute(): ?float
    {
        if (
            !$this->affectee_at
            || !$this->terminee_at
        ) {
            return null;
        }

        return $this->affectee_at
            ->diffInMinutes(
                $this->terminee_at
            );
    }
}