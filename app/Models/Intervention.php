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
        'reference',

        'alerte_id',
        'ambulance_id',
        'ambulancier_user_id',
        'affectee_par_user_id',

        'mode_affectation',
        'statut',

        'score_dispatch',
        'distance_estimee_km',
        'duree_estimee_min',
        'eta_at',

        'motif_refus',
        'motif_annulation',
        'notes_intervention',
        'destination',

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
    | SERIALISATION
    |--------------------------------------------------------------------------
    |
    | Ces données internes restent disponibles côté serveur.
    |
    | Elles ne sont simplement plus exposées automatiquement lorsqu'une
    | Intervention est renvoyée directement en JSON.
    |
    */

    protected $hidden = [
        'score_dispatch',
        'affectee_par_user_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'score_dispatch' =>
                'decimal:3',

            'distance_estimee_km' =>
                'decimal:2',

            'duree_estimee_min' =>
                'decimal:2',

            'eta_at' =>
                'datetime',

            'affectee_at' =>
                'datetime',

            'acceptee_at' =>
                'datetime',

            'refusee_at' =>
                'datetime',

            'depart_at' =>
                'datetime',

            'arrivee_at' =>
                'datetime',

            'prise_en_charge_at' =>
                'datetime',

            'transport_at' =>
                'datetime',

            'terminee_at' =>
                'datetime',

            'annulee_at' =>
                'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | STATUTS
    |--------------------------------------------------------------------------
    */

    public const STATUT_AFFECTEE =
        'affectee';

    public const STATUT_ACCEPTEE =
        'acceptee';

    public const STATUT_REFUSEE =
        'refusee';

    public const STATUT_EN_ROUTE =
        'en_route';

    public const STATUT_SUR_PLACE =
        'sur_place';

    public const STATUT_PRISE_EN_CHARGE =
        'prise_en_charge';

    public const STATUT_EN_TRANSPORT =
        'en_transport';

    public const STATUT_TERMINEE =
        'terminee';

    public const STATUT_ANNULEE =
        'annulee';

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

    public const STATUTS_ACTIFS = [
        self::STATUT_AFFECTEE,
        self::STATUT_ACCEPTEE,
        self::STATUT_EN_ROUTE,
        self::STATUT_SUR_PLACE,
        self::STATUT_PRISE_EN_CHARGE,
        self::STATUT_EN_TRANSPORT,
    ];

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

    public const MODE_AUTOMATIQUE =
        'automatique';

    public const MODE_MANUELLE =
        'manuelle';

    public const MODES_AFFECTATION = [
        self::MODE_AUTOMATIQUE,
        self::MODE_MANUELLE,
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function alerte(): BelongsTo
    {
        return $this->belongsTo(
            Alerte::class,
            'alerte_id'
        );
    }

    public function ambulance(): BelongsTo
    {
        return $this->belongsTo(
            Ambulance::class,
            'ambulance_id'
        );
    }

    public function ambulancier(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'ambulancier_user_id'
        );
    }

    public function affecteePar(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'affectee_par_user_id'
        );
    }

    public function historique(): HasMany
    {
        return $this->hasMany(
            HistoriqueIntervention::class,
            'intervention_id'
        );
    }

    public function positions(): HasMany
    {
        return $this->hasMany(
            PositionAmbulance::class,
            'intervention_id'
        );
    }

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

    public function scopeActives($query)
    {
        return $query->whereIn(
            'statut',
            self::STATUTS_ACTIFS
        );
    }

    public function scopeAffectees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_AFFECTEE
        );
    }

    public function scopeAcceptees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_ACCEPTEE
        );
    }

    public function scopeRefusees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_REFUSEE
        );
    }

    public function scopeEnRoute($query)
    {
        return $query->where(
            'statut',
            self::STATUT_EN_ROUTE
        );
    }

    public function scopeSurPlace($query)
    {
        return $query->where(
            'statut',
            self::STATUT_SUR_PLACE
        );
    }

    public function scopePriseEnCharge($query)
    {
        return $query->where(
            'statut',
            self::STATUT_PRISE_EN_CHARGE
        );
    }

    public function scopeEnTransport($query)
    {
        return $query->where(
            'statut',
            self::STATUT_EN_TRANSPORT
        );
    }

    public function scopeTerminees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_TERMINEE
        );
    }

    public function scopeAnnulees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_ANNULEE
        );
    }

    public function scopePourAmbulancier(
        $query,
        int $userId
    ) {
        return $query->where(
            'ambulancier_user_id',
            $userId
        );
    }

    public function scopePourAmbulance(
        $query,
        int $ambulanceId
    ) {
        return $query->where(
            'ambulance_id',
            $ambulanceId
        );
    }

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

    public function estActive(): bool
    {
        return in_array(
            $this->statut,
            self::STATUTS_ACTIFS,
            true
        );
    }

    public function estFinale(): bool
    {
        return in_array(
            $this->statut,
            self::STATUTS_FINAUX,
            true
        );
    }

    public function estEnAttenteAcceptation(): bool
    {
        return $this->statut
            === self::STATUT_AFFECTEE;
    }

    public function estAcceptee(): bool
    {
        return $this->statut
            === self::STATUT_ACCEPTEE;
    }

    public function estRefusee(): bool
    {
        return $this->statut
            === self::STATUT_REFUSEE;
    }

    public function estEnRoute(): bool
    {
        return $this->statut
            === self::STATUT_EN_ROUTE;
    }

    public function estSurPlace(): bool
    {
        return $this->statut
            === self::STATUT_SUR_PLACE;
    }

    public function estPriseEnCharge(): bool
    {
        return $this->statut
            === self::STATUT_PRISE_EN_CHARGE;
    }

    public function estEnTransport(): bool
    {
        return $this->statut
            === self::STATUT_EN_TRANSPORT;
    }

    public function estTerminee(): bool
    {
        return $this->statut
            === self::STATUT_TERMINEE;
    }

    public function estAnnulee(): bool
    {
        return $this->statut
            === self::STATUT_ANNULEE;
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSITIONS
    |--------------------------------------------------------------------------
    */

    public function peutPasserA(
        string $nouveauStatut
    ): bool {
        if (
            !in_array(
                $nouveauStatut,
                self::STATUTS,
                true
            )
        ) {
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

            self::STATUT_REFUSEE => [],

            self::STATUT_TERMINEE => [],

            self::STATUT_ANNULEE => [],
        ];

        return in_array(
            $nouveauStatut,
            $transitions[
                $this->statut
            ] ?? [],
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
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

    public function getModeAffectationLabelAttribute(): string
    {
        return match (
            $this->mode_affectation
        ) {
            self::MODE_AUTOMATIQUE =>
                'Automatique',

            self::MODE_MANUELLE =>
                'Manuelle',

            default =>
                ucfirst(
                    $this->mode_affectation
                    ?? ''
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS
    |--------------------------------------------------------------------------
    */

    public function getTempsAcceptationAttribute(): ?float
    {
        if (
            !$this->affectee_at
            ||
            !$this->acceptee_at
        ) {
            return null;
        }

        return $this
            ->affectee_at
            ->diffInMinutes(
                $this->acceptee_at
            );
    }

    public function getTempsArriveeAttribute(): ?float
    {
        if (
            !$this->depart_at
            ||
            !$this->arrivee_at
        ) {
            return null;
        }

        return $this
            ->depart_at
            ->diffInMinutes(
                $this->arrivee_at
            );
    }

    public function getTempsPriseEnChargeAttribute(): ?float
    {
        if (
            !$this->affectee_at
            ||
            !$this->prise_en_charge_at
        ) {
            return null;
        }

        return $this
            ->affectee_at
            ->diffInMinutes(
                $this->prise_en_charge_at
            );
    }

    public function getDureeTransportAttribute(): ?float
    {
        if (
            !$this->transport_at
            ||
            !$this->terminee_at
        ) {
            return null;
        }

        return $this
            ->transport_at
            ->diffInMinutes(
                $this->terminee_at
            );
    }

    public function getDureeTotaleAttribute(): ?float
    {
        if (
            !$this->affectee_at
            ||
            !$this->terminee_at
        ) {
            return null;
        }

        return $this
            ->affectee_at
            ->diffInMinutes(
                $this->terminee_at
            );
    }
}