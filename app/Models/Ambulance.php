<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ambulance extends Model
{
    use HasFactory;

    protected $fillable = [
        'immatriculation',
        'marque',
        'modele',
        'statut',
        'chauffeur_id',
        'annee_fabrication',
        'kilometrage',
        'capacite',
        'equipements',
        'derniere_maintenance',
        'prochaine_maintenance',
        'latitude',
        'longitude'
    ];

    protected $casts = [
        'equipements' => 'array',
        'derniere_maintenance' => 'date',
        'prochaine_maintenance' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Constantes
    const STATUTS = [
        'disponible',
        'en_service',
        'hors_service',
        'en_maintenance'
    ];

    // Relations
    public function chauffeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'chauffeur_id');
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    // Scopes
    public function scopeDisponible($query)
    {
        return $query->where('statut', 'disponible');
    }

    public function scopeEnService($query)
    {
        return $query->where('statut', 'en_service');
    }

    public function scopeAvecChauffeur($query)
    {
        return $query->whereNotNull('chauffeur_id');
    }

    public function scopeMaintenanceRequise($query)
    {
        return $query->where('prochaine_maintenance', '<=', now()->addDays(7));
    }

    // Méthodes
    public function estDisponible(): bool
    {
        return $this->statut === 'disponible' && $this->chauffeur_id !== null;
    }

    public function changerStatut(string $nouveauStatut): bool
    {
        if (!in_array($nouveauStatut, self::STATUTS)) {
            return false;
        }

        $this->statut = $nouveauStatut;
        return $this->save();
    }

    public function assignerChauffeur(User $chauffeur): bool
    {
        if (!$chauffeur->isAmbulancier()) {
            return false;
        }

        $this->chauffeur_id = $chauffeur->id;
        return $this->save();
    }

    public function libererChauffeur(): bool
    {
        $this->chauffeur_id = null;
        return $this->save();
    }

    public function getStatutLabelAttribute(): string
    {
        $labels = [
            'disponible' => 'Disponible',
            'en_service' => 'En service',
            'hors_service' => 'Hors service',
            'en_maintenance' => 'En maintenance'
        ];
        return $labels[$this->statut] ?? $this->statut;
    }

    public function getStatutColorAttribute(): string
    {
        $colors = [
            'disponible' => 'success',
            'en_service' => 'warning',
            'hors_service' => 'danger',
            'en_maintenance' => 'secondary'
        ];
        return $colors[$this->statut] ?? 'secondary';
    }
}