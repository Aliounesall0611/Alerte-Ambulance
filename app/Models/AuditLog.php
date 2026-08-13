<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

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
            [$debut, $fin]
        );
    }

    /**
     * Helper pour enregistrer facilement une action.
     */
    public static function enregistrer(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $user = null
    ): self {
        return self::create([
            'user_id' =>
                $user?->id ?? auth()->id(),

            'action' =>
                $action,

            'entity_type' =>
                $entityType,

            'entity_id' =>
                $entityId,

            'old_values' =>
                $oldValues,

            'new_values' =>
                $newValues,

            'ip_address' =>
                request()?->ip(),

            'user_agent' =>
                request()?->userAgent(),

            'created_at' =>
                now(),
        ]);
    }
}