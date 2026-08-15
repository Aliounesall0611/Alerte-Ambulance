<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telephone',
        'photo',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Profil étudiant lié à l'utilisateur.
     */
    public function etudiant(): HasOne
    {
        return $this->hasOne(Etudiant::class);
    }

    /**
     * Ancienne relation V1.
     *
     * À conserver temporairement car ton application actuelle
     * utilise encore ambulances.chauffeur_id.
     */
    public function ambulances(): HasMany
    {
        return $this->hasMany(
            Ambulance::class,
            'chauffeur_id'
        );
    }

    /**
     * Alertes créées par cet utilisateur V2.
     */
    public function alertesDemandees(): HasMany
    {
        return $this->hasMany(
            Alerte::class,
            'demandeur_user_id'
        );
    }

    /**
     * Ancienne relation V1 des alertes prises en charge.
     */
    public function alertesPriseEnCharge(): HasMany
    {
        return $this->hasMany(
            Alerte::class,
            'prise_en_charge_par'
        );
    }

    /**
     * Interventions réalisées par cet ambulancier.
     */
    public function interventions(): HasMany
    {
        return $this->hasMany(
            Intervention::class,
            'ambulancier_user_id'
        );
    }

    /**
     * Interventions affectées manuellement/par l'utilisateur.
     */
    public function interventionsAffectees(): HasMany
    {
        return $this->hasMany(
            Intervention::class,
            'affectee_par_user_id'
        );
    }

    /**
     * Services / gardes de l'ambulancier.
     */
    public function affectationsService(): HasMany
    {
        return $this->hasMany(
            AffectationService::class,
            'ambulancier_user_id'
        );
    }

    /**
     * Historique d'interventions modifié par l'utilisateur.
     */
    public function historiqueInterventions(): HasMany
    {
        return $this->hasMany(
            HistoriqueIntervention::class,
            'modifie_par_user_id'
        );
    }

    /**
     * Notifications de l'utilisateur.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Journaux d'audit V2.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * Journaux V1 conservés temporairement.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(LogSysteme::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActifs($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAmbulanciers($query)
    {
        return $query->where('role', 'ambulancier');
    }

    public function scopeAdministrateurs($query)
    {
        return $query->where('role', 'administrateur');
    }

    public function scopeEtudiants($query)
    {
        return $query->where('role', 'etudiant');
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES MÉTIER
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->role === 'administrateur';
    }

    public function isAmbulancier(): bool
    {
        return $this->role === 'ambulancier';
    }

    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    public function estActif(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Vérifie si l'ambulancier possède une affectation de service active.
     */
    public function estEnService(): bool
    {
        if (!$this->isAmbulancier()) {
            return false;
        }

        return $this->affectationsService()
            ->where('statut', 'actif')
            ->where('debut_service', '<=', now())
            ->where(function ($query) {
                $query->whereNull('fin_service')
                    ->orWhere('fin_service', '>=', now());
            })
            ->exists();
    }

    /**
     * Intervention active de cet ambulancier.
     */
    public function interventionActive(): ?Intervention
    {
        return $this->interventions()
            ->actives()
            ->latest('affectee_at')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | MUTATEURS / ACCESSEURS
    |--------------------------------------------------------------------------
    */

    public function setEmailAttribute($value): void
    {
        $this->attributes['email'] =
            strtolower(trim($value));
    }

    public function setRoleAttribute($value): void
    {
        $this->attributes['role'] =
            strtolower(trim($value));
    }

    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset(
                'storage/photos/' . $this->photo
            );
        }

        return 'https://ui-avatars.com/api/?name='
            . urlencode($this->name)
            . '&size=100&background=0D6EFD&color=fff';
    }
}
