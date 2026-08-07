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
        'antecedents_medicaux'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'antecedents_medicaux' => 'array'
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    // Scopes
    public function scopeSearch($query, $search)
    {
        return $query->where('nom', 'LIKE', "%{$search}%")
                     ->orWhere('prenom', 'LIKE', "%{$search}%")
                     ->orWhere('code_permanent', 'LIKE', "%{$search}%")
                     ->orWhere('email', 'LIKE', "%{$search}%");
    }

    // Accesseurs
    public function getFullNameAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getAgeAttribute(): ?int
    {
        if ($this->date_naissance) {
            return $this->date_naissance->age;
        }
        return null;
    }

    // Mutateurs
    public function setCodePermanentAttribute($value)
    {
        $this->attributes['code_permanent'] = strtoupper(trim($value));
    }

    public function setNomAttribute($value)
    {
        $this->attributes['nom'] = strtoupper(trim($value));
    }

    public function setPrenomAttribute($value)
    {
        $this->attributes['prenom'] = ucfirst(strtolower(trim($value)));
    }
}
