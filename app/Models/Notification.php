<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TYPES
    |--------------------------------------------------------------------------
    */

    public const TYPE_INFO = 'info';
    public const TYPE_WARNING = 'warning';
    public const TYPE_DANGER = 'danger';
    public const TYPE_SUCCESS = 'success';


    /*
    |--------------------------------------------------------------------------
    | CANAUX
    |--------------------------------------------------------------------------
    */

    public const CANAL_IN_APP = 'in_app';
    public const CANAL_EMAIL = 'email';
    public const CANAL_SMS = 'sms';
    public const CANAL_PUSH = 'push';


    /*
    |--------------------------------------------------------------------------
    | STATUTS D'ENVOI
    |--------------------------------------------------------------------------
    */

    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_ENVOYE = 'envoye';
    public const STATUT_ECHEC = 'echec';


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


    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }


    public function alerte(): BelongsTo
    {
        return $this->belongsTo(
            Alerte::class
        );
    }


    public function intervention(): BelongsTo
    {
        return $this->belongsTo(
            Intervention::class
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | ACTIONS MÉTIER
    |--------------------------------------------------------------------------
    */

    public function marquerCommeLue(): bool
    {
        if ($this->is_read) {
            return true;
        }

        $this->forceFill([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return $this->save();
    }


    public function marquerEnvoyee(): bool
    {
        $this->forceFill([
            'statut_envoi' => self::STATUT_ENVOYE,
            'sent_at' => now(),
            'failed_at' => null,
        ]);

        return $this->save();
    }


    public function marquerEchec(): bool
    {
        $this->forceFill([
            'statut_envoi' => self::STATUT_ECHEC,
            'failed_at' => now(),
        ]);

        return $this->save();
    }


    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getTypeColorAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_INFO => 'primary',
            self::TYPE_WARNING => 'warning',
            self::TYPE_DANGER => 'danger',
            self::TYPE_SUCCESS => 'success',

            default => 'secondary',
        };
    }
}
