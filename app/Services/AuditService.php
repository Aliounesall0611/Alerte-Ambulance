<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;

class AuditService
{
    public function enregistrer(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $user = null
    ): AuditLog {
        return AuditLog::create([
            'user_id' => $user?->id ?? auth()->id(),

            'action' => $action,

            'entity_type' => $entityType,

            'entity_id' => $entityId,

            'old_values' => $oldValues,

            'new_values' => $newValues,

            'ip_address' => request()?->ip(),

            'user_agent' => request()?->userAgent(),

            'created_at' => now(),
        ]);
    }
}