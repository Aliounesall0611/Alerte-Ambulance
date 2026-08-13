<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueAlerte extends Model
{
    use HasFactory;

    protected $table = 'historique_alertes';

    protected $fillable = [
        'alerte_id',
        'ancien_statut',
        'nouveau_statut',
        'modifie_par',
        'commentaire',
    ];

    public function alerte(): BelongsTo
    {
        return $this->belongsTo(Alerte::class);
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'modifie_par'
        );
    }

    public function getAncienStatutLabelAttribute(): string
    {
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
            'envoyee' => 'Envoyée',
            'recue' => 'Reçue',
            'en_route' => 'En route',
            'arrivee' => 'Arrivée',
            'terminee' => 'Terminée',
            'annulee' => 'Annulée',

            default => ucfirst(
                str_replace('_', ' ', $statut)
            ),
        };
    }
}