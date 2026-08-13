<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueIntervention extends Model
{
    use HasFactory;

    protected $table = 'historique_interventions';

    public $timestamps = false;

    protected $fillable = [
        'intervention_id',
        'modifie_par_user_id',
        'ancien_statut',
        'nouveau_statut',
        'commentaire',
        'latitude',
        'longitude',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'created_at' => 'datetime',
        ];
    }

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(
            Intervention::class
        );
    }

    public function modifiePar(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'modifie_par_user_id'
        );
    }

    public function getAncienStatutLabelAttribute(): ?string
    {
        if (!$this->ancien_statut) {
            return null;
        }

        return $this->labelStatut(
            $this->ancien_statut
        );
    }

    public function getNouveauStatutLabelAttribute(): string
    {
        return $this->labelStatut(
            $this->nouveau_statut
        );
    }

    private function labelStatut(string $statut): string
    {
        return match ($statut) {
            'affectee' => 'Affectée',
            'acceptee' => 'Acceptée',
            'refusee' => 'Refusée',
            'en_route' => 'En route',
            'sur_place' => 'Sur place',
            'prise_en_charge' => 'Prise en charge',
            'en_transport' => 'En transport',
            'terminee' => 'Terminée',
            'annulee' => 'Annulée',

            default => ucfirst(
                str_replace('_', ' ', $statut)
            ),
        };
    }
}