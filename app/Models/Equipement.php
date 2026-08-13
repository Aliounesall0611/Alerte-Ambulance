<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Equipement extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'nom',
        'categorie',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function ambulances(): BelongsToMany
    {
        return $this->belongsToMany(
            Ambulance::class,
            'ambulance_equipement'
        )
            ->withPivot([
                'quantite',
                'etat',
            ]);
    }

    public function scopeActifs($query)
    {
        return $query->where(
            'is_active',
            true
        );
    }

    public function setCodeAttribute($value): void
    {
        $this->attributes['code'] =
            strtoupper(trim($value));
    }
}