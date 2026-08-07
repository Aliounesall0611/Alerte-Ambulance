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
        'commentaire'
    ];

    // Relations
    public function alerte(): BelongsTo
    {
        return $this->belongsTo(Alerte::class);
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'modifie_par');
    }

    // Accesseurs
    public function getAncienStatutLabelAttribute(): string
    {
        $labels = [
            'envoyee' => 'Envoyée',
            'recue' => 'Reçue',
            'en_route' => 'En route',
            'arrivee' => 'Arrivée',
            'terminee' => 'Terminée',
            'annulee' => 'Annulée'
        ];
        return $labels[$this->ancien_statut] ?? $this->ancien_statut;
    }

    public function getNouveauStatutLabelAttribute(): string
    {
        $labels = [
            'envoyee' => 'Envoyée',
            'recue' => 'Reçue',
            'en_route' => 'En route',
            'arrivee' => 'Arrivée',
            'terminee' => 'Terminée',
            'annulee' => 'Annulée'
        ];
        return $labels[$this->nouveau_statut] ?? $this->nouveau_statut;
    }
}
