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
        'intervention_id',

        'titre',
        'message',
        'data',

        'type',
        'canal',
        'statut_envoi',

        'lien',

        'is_read',
        'read_at',

        'sent_at',
        'failed_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',

            'is_read' => 'boolean',

            'read_at' => 'datetime',
            'sent_at' => 'datetime',
            'failed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alerte(): BelongsTo
    {
        return $this->belongsTo(Alerte::class);
    }

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(
            Intervention::class
        );
    }

    public function scopeNonLues($query)
    {
        return $query->where(
            'is_read',
            false
        );
    }

    public function scopeLues($query)
    {
        return $query->where(
            'is_read',
            true
        );
    }

    public function scopeCanal(
        $query,
        string $canal
    ) {
        return $query->where(
            'canal',
            $canal
        );
    }

    public function scopeType(
        $query,
        string $type
    ) {
        return $query->where(
            'type',
            $type
        );
    }

    public function marquerCommeLue(): bool
    {
        if ($this->is_read) {
            return true;
        }

        $this->is_read = true;
        $this->read_at = now();

        return $this->save();
    }

    public function marquerEnvoyee(): bool
    {
        $this->statut_envoi = 'envoye';
        $this->sent_at = now();
        $this->failed_at = null;

        return $this->save();
    }

    public function marquerEchec(): bool
    {
        $this->statut_envoi = 'echec';
        $this->failed_at = now();

        return $this->save();
    }

    public function getTypeColorAttribute(): string
    {
        return match ($this->type) {
            'info' => 'primary',
            'warning' => 'warning',
            'danger' => 'danger',
            'success' => 'success',
            default => 'secondary',
        };
    }
}