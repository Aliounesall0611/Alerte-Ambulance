<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'ambulance_id',
        'type_maintenance',
        'description',
        'kilometrage',
        'date_debut',
        'date_fin',
        'prochaine_echeance',
        'cout',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'kilometrage' => 'integer',
            'date_debut' => 'datetime',
            'date_fin' => 'datetime',
            'prochaine_echeance' => 'date',
            'cout' => 'decimal:2',
        ];
    }

    public const STATUTS = [
        'planifiee',
        'en_cours',
        'terminee',
        'annulee',
    ];

    public function ambulance(): BelongsTo
    {
        return $this->belongsTo(Ambulance::class);
    }

    public function scopeEnCours($query)
    {
        return $query->where(
            'statut',
            'en_cours'
        );
    }

    public function scopePlanifiees($query)
    {
        return $query->where(
            'statut',
            'planifiee'
        );
    }

    public function estEnCours(): bool
    {
        return $this->statut === 'en_cours';
    }
}