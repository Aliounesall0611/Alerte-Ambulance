<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ambulance extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'immatriculation',
        'marque',
        'modele',

        /*
         * V1.
         */
        'statut',
        'chauffeur_id',
        'equipements',

        /*
         * V2.
         */
        'statut_technique',
        'statut_disponibilite',

        'annee_fabrication',
        'kilometrage',
        'capacite',

        'derniere_maintenance',
        'prochaine_maintenance',

        'latitude',
        'longitude',
        'position_updated_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | SERIALISATION
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        /*
         * Relation legacy.
         *
         * La source métier V2 est AffectationService.
         */
        'chauffeur_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'equipements' =>
                'array',

            'derniere_maintenance' =>
                'date',

            'prochaine_maintenance' =>
                'date',

            'latitude' =>
                'decimal:8',

            'longitude' =>
                'decimal:8',

            'position_updated_at' =>
                'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | CONSTANTES
    |--------------------------------------------------------------------------
    */

    public const STATUTS_TECHNIQUES = [
        'operationnelle',
        'maintenance',
        'hors_service',
    ];

    public const STATUTS_DISPONIBILITE = [
        'disponible',
        'en_intervention',
        'indisponible',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /*
     * Relation V1.
     */
    public function chauffeur(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'chauffeur_id'
        );
    }

    /*
     * Alertes V1.
     */
    public function alertes(): HasMany
    {
        return $this->hasMany(
            Alerte::class
        );
    }

    public function interventions(): HasMany
    {
        return $this->hasMany(
            Intervention::class
        );
    }

    public function affectationsService(): HasMany
    {
        return $this->hasMany(
            AffectationService::class
        );
    }

    public function positions(): HasMany
    {
        return $this->hasMany(
            PositionAmbulance::class
        );
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(
            Maintenance::class
        );
    }

    public function equipementsV2(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                Equipement::class,
                'ambulance_equipement'
            )
            ->withPivot([
                'quantite',
                'etat',
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeOperationnelles(
        $query
    ) {
        return $query->where(
            'statut_technique',
            'operationnelle'
        );
    }

    public function scopeDisponible(
        $query
    ) {
        return $query
            ->where(
                'statut_technique',
                'operationnelle'
            )
            ->where(
                'statut_disponibilite',
                'disponible'
            );
    }

    public function scopeEnService(
        $query
    ) {
        return $query->where(
            'statut_disponibilite',
            'en_intervention'
        );
    }

    /*
     * Compatibilité V1.
     */
    public function scopeAvecChauffeur(
        $query
    ) {
        return $query->whereNotNull(
            'chauffeur_id'
        );
    }

    public function scopeMaintenanceRequise(
        $query
    ) {
        return $query
            ->whereNotNull(
                'prochaine_maintenance'
            )
            ->where(
                'prochaine_maintenance',
                '<=',
                now()->addDays(7)
            );
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES MÉTIER
    |--------------------------------------------------------------------------
    */

    public function estOperationnelle(): bool
    {
        return $this->statut_technique
            === 'operationnelle';
    }

    public function estDisponible(): bool
    {
        return
            $this->estOperationnelle()
            &&
            $this->statut_disponibilite
            === 'disponible';
    }

    public function aUneInterventionActive(): bool
    {
        return $this
            ->interventions()
            ->actives()
            ->exists();
    }

    public function interventionActive(): ?Intervention
    {
        return $this
            ->interventions()
            ->actives()
            ->latest(
                'affectee_at'
            )
            ->first();
    }

    public function affectationServiceActive(): ?AffectationService
    {
        return $this
            ->affectationsService()
            ->actives()
            ->latest(
                'debut_service'
            )
            ->first();
    }

    public function ambulancierActuel(): ?User
    {
        return $this
            ->affectationServiceActive()
            ?->ambulancier;
    }

    /*
    |--------------------------------------------------------------------------
    | LABELS
    |--------------------------------------------------------------------------
    */

    public function getStatutTechniqueLabelAttribute(): string
    {
        return match (
            $this->statut_technique
        ) {
            'operationnelle' =>
                'Opérationnelle',

            'maintenance' =>
                'En maintenance',

            'hors_service' =>
                'Hors service',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $this->statut_technique
                        ?? ''
                    )
                ),
        };
    }

    public function getStatutDisponibiliteLabelAttribute(): string
    {
        return match (
            $this->statut_disponibilite
        ) {
            'disponible' =>
                'Disponible',

            'en_intervention' =>
                'En intervention',

            'indisponible' =>
                'Indisponible',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $this->statut_disponibilite
                        ?? ''
                    )
                ),
        };
    }
}