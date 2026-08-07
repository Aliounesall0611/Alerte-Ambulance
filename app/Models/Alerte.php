<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alerte extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'ambulance_id',
        'prise_en_charge_par',
        'localisation',
        'latitude',
        'longitude',
        'description_etat',
        'premiers_soins',
        'niveau_urgence',
        'statut',
        'date_heure',
        'prise_en_charge_at',
        'depart_ambulance_at',
        'arrivee_sur_place_at',
        'terminee_at',
        'telephone_contact',
        'point_rdv',
        'notes',
        'duree_trajet'
    ];

    protected $casts = [
        'date_heure' => 'datetime',
        'prise_en_charge_at' => 'datetime',
        'depart_ambulance_at' => 'datetime',
        'arrivee_sur_place_at' => 'datetime',
        'terminee_at' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'duree_trajet' => 'float',
    ];

    const STATUTS = [
        'envoyee',
        'recue',
        'en_route',
        'arrivee',
        'terminee',
        'annulee'
    ];

    const NIVEAUX_URGENCE = [
        'normale',
        'elevee',
        'critique'  // ← Supprimer le 'A' en trop
    ];

    // Relations
    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function ambulance(): BelongsTo
    {
        return $this->belongsTo(Ambulance::class);
    }

    public function priseEnChargePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prise_en_charge_par');
    }

    public function historique(): HasMany
    {
        return $this->hasMany(HistoriqueAlerte::class);  // ← Utiliser HistoriqueAlerte (sans underscore)
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // Scopes
    public function scopeEnCours($query)
    {
        return $query->whereIn('statut', ['envoyee', 'recue', 'en_route', 'arrivee']);
    }

    public function scopeTerminees($query)
    {
        return $query->where('statut', 'terminee');
    }

    public function scopeAnnulees($query)
    {
        return $query->where('statut', 'annulee');
    }

    public function scopeUrgentes($query)
    {
        return $query->whereIn('niveau_urgence', ['elevee', 'critique']);
    }

    public function scopePeriode($query, $debut, $fin)
    {
        return $query->whereBetween('date_heure', [$debut, $fin]);
    }

    public function accepterAlerte(Ambulance $ambulance, User $ambulancier): bool
    {
        if ($this->statut !== 'envoyee' || !$ambulance->estDisponible()) {
            return false;
        }

        $this->ambulance_id = $ambulance->id;
        $this->prise_en_charge_par = $ambulancier->id;
        $this->statut = 'recue';
        $this->prise_en_charge_at = now();

        $ambulance->statut = 'en_service';
        $ambulance->save();

        $saved = $this->save();

        // Créer une notification pour l'ambulancier affecté
        try {
            if ($saved) {
                Notification::create([
                    'user_id' => $ambulancier->id,
                    'alerte_id' => $this->id,
                    'titre' => 'Nouvelle intervention',
                    'message' => "Vous avez été affecté(e) à l'alerte #{$this->id}",
                    'type' => 'info',
                    'lien' => '/alertes/' . $this->id,
                    'is_read' => false
                ]);
            }
        } catch (\Throwable $e) {
            // Ne pas casser le flux en cas d'erreur de notification
        }

        return $saved;
    }

    public function departAmbulance(): bool
    {
        if (!in_array($this->statut, ['recue', 'en_route'])) {
            return false;
        }

        $this->statut = 'en_route';
        $this->depart_ambulance_at = now();
        return $this->save();
    }

    public function arriverSurPlace(): bool
    {
        if (!in_array($this->statut, ['en_route', 'arrivee'])) {
            return false;
        }

        $this->statut = 'arrivee';
        $this->arrivee_sur_place_at = now();
        return $this->save();
    }

    public function terminerAlerte(): bool
    {
        if (in_array($this->statut, ['terminee', 'annulee'])) {
            return false;
        }

        $this->statut = 'terminee';
        $this->terminee_at = now();

        if ($this->ambulance) {
            $this->ambulance->statut = 'disponible';
            $this->ambulance->save();
        }

        return $this->save();
    }

    public function annulerAlerte(string $motif): bool
    {
        if (in_array($this->statut, ['terminee', 'annulee'])) {
            return false;
        }

        $this->statut = 'annulee';
        $this->notes = $motif;

        if ($this->ambulance && $this->ambulance->statut === 'en_service') {
            $this->ambulance->statut = 'disponible';
            $this->ambulance->save();
        }

        return $this->save();
    }

    public function logChangementStatut(string $ancienStatut, User $utilisateur, ?string $commentaire = null): bool
    {
        return HistoriqueAlerte::create([
            'alerte_id' => $this->id,
            'ancien_statut' => $ancienStatut,
            'nouveau_statut' => $this->statut,
            'modifie_par' => $utilisateur->id,
            'commentaire' => $commentaire
        ]) !== null;
    }

    public function getStatutLabelAttribute(): string
    {
        $labels = [
            'envoyee' => 'Envoyée',
            'recue' => 'Reçue',
            'en_route' => 'En route',
            'arrivee' => 'Arrivée',
            'terminee' => 'Terminée',
            'annulee' => 'Annulée'
        ];
        return $labels[$this->statut] ?? $this->statut;
    }

    public function getStatutColorAttribute(): string
    {
        $colors = [
            'envoyee' => 'warning',
            'recue' => 'info',
            'en_route' => 'primary',
            'arrivee' => 'success',
            'terminee' => 'secondary',
            'annulee' => 'danger'
        ];
        return $colors[$this->statut] ?? 'secondary';
    }

    public function getNiveauUrgenceLabelAttribute(): string
    {
        $labels = [
            'normale' => 'Normale',
            'elevee' => 'Élevée',
            'critique' => 'Critique'
        ];
        return $labels[$this->niveau_urgence] ?? $this->niveau_urgence;
    }

    public function getTempsReponseAttribute(): ?float
    {
        if ($this->prise_en_charge_at && $this->date_heure) {
            return $this->date_heure->diffInMinutes($this->prise_en_charge_at);
        }
        return null;
    }

    public function getDureeTotaleAttribute(): ?float
    {
        if ($this->date_heure && $this->terminee_at) {
            return $this->date_heure->diffInMinutes($this->terminee_at);
        }
        return null;
    }
}
