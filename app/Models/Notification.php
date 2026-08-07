<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'alerte_id',
        'titre',
        'message',
        'type',
        'lien',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime'
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alerte(): BelongsTo
    {
        return $this->belongsTo(Alerte::class);
    }

    // Scopes
    public function scopeNonLues($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Méthodes
    public function marquerCommeLue(): bool
    {
        $this->is_read = true;
        $this->read_at = now();
        return $this->save();
    }

    public function getTypeColorAttribute(): string
    {
        $colors = [
            'info' => 'primary',
            'warning' => 'warning',
            'danger' => 'danger',
            'success' => 'success'
        ];
        return $colors[$this->type] ?? 'secondary';
    }
}
