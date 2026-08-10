<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'last_login_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relations
    public function etudiant(): HasOne
    {
        return $this->hasOne(Etudiant::class);
    }

    public function ambulances(): HasMany
    {
        return $this->hasMany(Ambulance::class, 'chauffeur_id');
    }

    public function alertesPriseEnCharge(): HasMany
    {
        return $this->hasMany(Alerte::class, 'prise_en_charge_par');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(LogSysteme::class);
    }

    // Scopes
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

    // Méthodes
    public function setRoleAttribute($value)
    {
        $this->attributes['role'] = strtolower(trim($value));
    }

    public function isAdmin(): bool
    {
        return strtolower(trim($this->role ?? '')) === 'administrateur';
    }

    public function isAmbulancier(): bool
    {
        return strtolower(trim($this->role ?? '')) === 'ambulancier';
    }

    public function isEtudiant(): bool
    {
        return strtolower(trim($this->role ?? '')) === 'etudiant';
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/photos/' . $this->photo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&size=100&background=0D6EFD&color=fff';
    }

    /**
     * Hash le mot de passe une seule fois (évite le double-hash si déjà bcrypt).
     */
    public function setPasswordAttribute($value)
    {
        if ($value === null || $value === '') {
            return;
        }

        // Ne pas re-hasher un hash bcrypt déjà stocké
        if (preg_match('/^\$2[ayb]\$/', $value)) {
            $this->attributes['password'] = $value;

            return;
        }

        $this->attributes['password'] = password_hash($value, PASSWORD_BCRYPT);
    }

    // ✅ MUTATEUR POUR L'EMAIL
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower(trim($value));
    }

    public function getFullNameAttribute(): string
    {
        return $this->name;
    }
}
