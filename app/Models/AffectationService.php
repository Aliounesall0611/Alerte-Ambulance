<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffectationService extends Model
{
    use HasFactory;

    protected $table = 'affectations_service';

    protected $fillable = [
        'ambulance_id',
        'ambulancier_user_id',
        'debut_service',
        'fin_service',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'debut_service' => 'datetime',
            'fin_service' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | STATUTS
    |--------------------------------------------------------------------------
    */

    public const STATUT_PLANIFIE = 'planifie';
    public const STATUT_ACTIF = 'actif';
    public const STATUT_TERMINE = 'termine';
    public const STATUT_ANNULE = 'annule';

    public const STATUTS = [
        self::STATUT_PLANIFIE,
        self::STATUT_ACTIF,
        self::STATUT_TERMINE,
        self::STATUT_ANNULE,
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Affectations actuellement actives.
     *
     * Une affectation est active si :
     *
     * - son statut est "actif"
     * - son service a déjà commencé
     * - son service n'est pas terminé
     */
    public function scopeActives($query)
    {
        $maintenant = now();

        return $query
            ->where(
                'statut',
                self::STATUT_ACTIF
            )
            ->where(
                'debut_service',
                '<=',
                $maintenant
            )
            ->where(function ($query) use ($maintenant) {
                $query
                    ->whereNull('fin_service')
                    ->orWhere(
                        'fin_service',
                        '>=',
                        $maintenant
                    );
            });
    }

    public function scopePlanifiees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_PLANIFIE
        );
    }

    public function scopeTerminees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_TERMINE
        );
    }

    public function scopeAnnulees($query)
    {
        return $query->where(
            'statut',
            self::STATUT_ANNULE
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

    public function scopePourAmbulancier(
        $query,
        int $ambulancierUserId
    ) {
        return $query->where(
            'ambulancier_user_id',
            $ambulancierUserId
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES MÉTIER
    |--------------------------------------------------------------------------
    */

    public function estActive(): bool
    {
        if (
            $this->statut
            !== self::STATUT_ACTIF
        ) {
            return false;
        }

        if (!$this->debut_service) {
            return false;
        }

        if (
            $this->debut_service
                ->isFuture()
        ) {
            return false;
        }

        if (
            $this->fin_service
            &&
            $this->fin_service
                ->isPast()
        ) {
            return false;
        }

        return true;
    }

    public function estPlanifiee(): bool
    {
        return $this->statut
            === self::STATUT_PLANIFIE;
    }

    public function estTerminee(): bool
    {
        return $this->statut
            === self::STATUT_TERMINE;
    }

    public function estAnnulee(): bool
    {
        return $this->statut
            === self::STATUT_ANNULE;
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
    */

    public function getStatutLabelAttribute(): string
    {
        return match ($this->statut) {
            self::STATUT_PLANIFIE =>
                'Planifié',

            self::STATUT_ACTIF =>
                'Actif',

            self::STATUT_TERMINE =>
                'Terminé',

            self::STATUT_ANNULE =>
                'Annulé',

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
}