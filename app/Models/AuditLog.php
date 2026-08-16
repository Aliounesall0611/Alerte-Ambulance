<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION
    |--------------------------------------------------------------------------
    */

    protected $table = 'audit_logs';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'entity_type',
        'entity_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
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
            User::class,
            'user_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeAction(
        $query,
        string $action
    ) {
        return $query->where(
            'action',
            $action
        );
    }


    public function scopeEntity(
        $query,
        string $type,
        ?int $id = null
    ) {
        $query->where(
            'entity_type',
            $type
        );

        if ($id !== null) {
            $query->where(
                'entity_id',
                $id
            );
        }

        return $query;
    }


    public function scopePeriode(
        $query,
        $debut,
        $fin
    ) {
        return $query->whereBetween(
            'created_at',
            [
                $debut,
                $fin,
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ENREGISTREMENT D'UNE ACTION
    |--------------------------------------------------------------------------
    |
    | Cette méthode constitue le point d'entrée commun du journal métier.
    |
    | - une action HTTP conserve l'IP et le User-Agent ;
    | - une commande Artisan / tâche automatique ne possède pas forcément
    |   de requête HTTP et peut donc produire IP/User-Agent NULL ;
    | - user_id peut également être NULL pour une action système.
    |--------------------------------------------------------------------------
    */

    public static function enregistrer(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $user = null
    ): self {
        $request = app()->runningInConsole()
            ? null
            : request();

        return self::create([
            'user_id' =>
                $user?->id
                ?? auth()->id(),

            'action' =>
                trim($action),

            'entity_type' =>
                trim($entityType),

            'entity_id' =>
                $entityId,

            'old_values' =>
                $oldValues,

            'new_values' =>
                $newValues,

            'ip_address' =>
                $request?->ip(),

            'user_agent' =>
                $request?->userAgent(),

            'created_at' =>
                now(),
        ]);
    }
}