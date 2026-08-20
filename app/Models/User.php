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

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | SERIALISATION
    |--------------------------------------------------------------------------
    |
    | Ces champs restent accessibles côté serveur mais ne sont pas inclus
    | automatiquement lorsque le modèle est converti en tableau / JSON.
    |
    */

    protected $hidden = [
        'password',
        'remember_token',
        'email_verified_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'email_verified_at' =>
                'datetime',

            'last_login_at' =>
                'datetime',

            'is_active' =>
                'boolean',

            'password' =>
                'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function etudiant(): HasOne
    {
        return $this->hasOne(
            Etudiant::class
        );
    }

    /*
     * Relation V1.
     */
    public function ambulances(): HasMany
    {
        return $this->hasMany(
            Ambulance::class,
            'chauffeur_id'
        );
    }

    public function alertesDemandees(): HasMany
    {
        return $this->hasMany(
            Alerte::class,
            'demandeur_user_id'
        );
    }

    /*
     * Relation V1.
     */
    public function alertesPriseEnCharge(): HasMany
    {
        return $this->hasMany(
            Alerte::class,
            'prise_en_charge_par'
        );
    }

    public function interventions(): HasMany
    {
        return $this->hasMany(
            Intervention::class,
            'ambulancier_user_id'
        );
    }

    public function interventionsAffectees(): HasMany
    {
        return $this->hasMany(
            Intervention::class,
            'affectee_par_user_id'
        );
    }

    public function affectationsService(): HasMany
    {
        return $this->hasMany(
            AffectationService::class,
            'ambulancier_user_id'
        );
    }

    public function historiqueInterventions(): HasMany
    {
        return $this->hasMany(
            HistoriqueIntervention::class,
            'modifie_par_user_id'
        );
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(
            Notification::class
        );
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(
            AuditLog::class
        );
    }

    public function firstAidSessions(): HasMany
    {
        return $this->hasMany(FirstAidSession::class);
    }

    /*
     * Relation V1.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(
            LogSysteme::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActifs($query)
    {
        return $query->where(
            'is_active',
            true
        );
    }

    public function scopeAmbulanciers($query)
    {
        return $query->where(
            'role',
            'ambulancier'
        );
    }

    public function scopeAdministrateurs($query)
    {
        return $query->where(
            'role',
            'administrateur'
        );
    }

    public function scopeEtudiants($query)
    {
        return $query->where(
            'role',
            'etudiant'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTHODES MÉTIER
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->role
            === 'administrateur';
    }

    public function isAmbulancier(): bool
    {
        return $this->role
            === 'ambulancier';
    }

    public function isEtudiant(): bool
    {
        return $this->role
            === 'etudiant';
    }

    public function estActif(): bool
    {
        return $this->is_active
            === true;
    }

    public function estEnService(): bool
    {
        if (!$this->isAmbulancier()) {
            return false;
        }

        return $this
            ->affectationsService()
            ->where(
                'statut',
                'actif'
            )
            ->where(
                'debut_service',
                '<=',
                now()
            )
            ->where(
                function ($query) {
                    $query
                        ->whereNull(
                            'fin_service'
                        )
                        ->orWhere(
                            'fin_service',
                            '>=',
                            now()
                        );
                }
            )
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

    /*
    |--------------------------------------------------------------------------
    | MUTATEURS / ACCESSEURS
    |--------------------------------------------------------------------------
    */

    public function setEmailAttribute(
        $value
    ): void {
        $this->attributes['email'] =
            mb_strtolower(
                trim(
                    (string) $value
                )
            );
    }

    public function setRoleAttribute(
        $value
    ): void {
        $this->attributes['role'] =
            mb_strtolower(
                trim(
                    (string) $value
                )
            );
    }

    public function getFullNameAttribute(): string
    {
        return (string) $this->name;
    }

    /*
    |--------------------------------------------------------------------------
    | PHOTO
    |--------------------------------------------------------------------------
    |
    | On ne contacte plus ui-avatars.com.
    |
    | Cela évite notamment :
    |
    | - de transmettre le nom de l'utilisateur à un tiers ;
    | - une dépendance réseau supplémentaire ;
    | - une ressource distante difficile à intégrer à une CSP stricte.
    |
    | Les vues peuvent afficher des initiales lorsque cette valeur vaut null.
    |
    */

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo) {
            return null;
        }

        return asset(
            'storage/photos/'
            . $this->photo
        );
    }
}
