<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Etudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'code_permanent',
        'telephone',
        'email',
        'classe',
        'filiere',
        'date_naissance',
        'lieu_naissance',
        'adresse',
        'contact_urgence',
        'groupe_sanguin',
        'antecedents_medicaux',
        'allergies',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'antecedents_medicaux' => 'array',
            'allergies' => 'array',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ancienne relation V1.
     */
    public function alertes(): HasMany
    {
        return $this->hasMany(
            Alerte::class,
            'etudiant_id'
        );
    }

    /**
     * Alertes V2 dans lesquelles cet étudiant est la victime.
     */
    public function alertesCommeVictime(): HasMany
    {
        return $this->hasMany(
            Alerte::class,
            'victime_etudiant_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($query) use ($search) {
            $query
                ->where('nom', 'ILIKE', "%{$search}%")
                ->orWhere('prenom', 'ILIKE', "%{$search}%")
                ->orWhere(
                    'code_permanent',
                    'ILIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'email',
                    'ILIKE',
                    "%{$search}%"
                );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
    */

    public function getFullNameAttribute(): string
    {
        return trim(
            $this->prenom . ' ' . $this->nom
        );
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_naissance?->age;
    }

    /*
    |--------------------------------------------------------------------------
    | MUTATEURS
    |--------------------------------------------------------------------------
    */

    public function setCodePermanentAttribute($value): void
    {
        $this->attributes['code_permanent'] =
            strtoupper(trim($value));
    }

    public function setNomAttribute($value): void
    {
        $this->attributes['nom'] =
            strtoupper(trim($value));
    }

    public function setPrenomAttribute($value): void
    {
        $this->attributes['prenom'] =
            ucfirst(strtolower(trim($value)));
    }

    public function setEmailAttribute($value): void
    {
        $this->attributes['email'] =
            $value
                ? strtolower(trim($value))
                : null;
    }
}
