<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PositionAmbulance extends Model
{
    use HasFactory;

    protected $table = 'positions_ambulances';

    /*
    |--------------------------------------------------------------------------
    | TIMESTAMPS
    |--------------------------------------------------------------------------
    |
    | La table n'a pas created_at / updated_at.
    | Elle possède uniquement recorded_at.
    |
    */

    public $timestamps = false;

    protected $fillable = [
        'ambulance_id',
        'intervention_id',
        'latitude',
        'longitude',
        'precision_gps',
        'vitesse',
        'direction',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'precision_gps' => 'decimal:2',
            'vitesse' => 'decimal:2',
            'direction' => 'decimal:2',
            'recorded_at' => 'datetime',
        ];
    }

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

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(
            Intervention::class,
            'intervention_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Trie les positions de la plus récente à la plus ancienne.
     */
    public function scopeRecentes($query)
    {
        return $query->orderByDesc(
            'recorded_at'
        );
    }

    /**
     * Positions d'une ambulance donnée.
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
     * Positions associées à une intervention donnée.
     */
    public function scopePourIntervention(
        $query,
        int $interventionId
    ) {
        return $query->where(
            'intervention_id',
            $interventionId
        );
    }

    /**
     * Positions enregistrées depuis X minutes.
     */
    public function scopeDepuisMinutes(
        $query,
        int $minutes = 5
    ) {
        return $query->where(
            'recorded_at',
            '>=',
            now()->subMinutes($minutes)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si la position est encore considérée comme récente.
     */
    public function estRecente(
        int $minutes = 5
    ): bool {
        if (!$this->recorded_at) {
            return false;
        }

        return $this->recorded_at
            ->gte(
                now()->subMinutes($minutes)
            );
    }

    /**
     * Retourne les coordonnées sous forme de tableau.
     */
    public function getCoordonneesAttribute(): array
    {
        return [
            'latitude' =>
                (float) $this->latitude,

            'longitude' =>
                (float) $this->longitude,
        ];
    }
}
