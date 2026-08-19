<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;

class AuditService
{
    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER
    |--------------------------------------------------------------------------
    |
    | Toute création d'un journal d'audit passe par AuditLog::enregistrer().
    |
    | Cela centralise :
    |
    | - le nettoyage des secrets ;
    | - l'utilisateur courant ;
    | - l'adresse IP ;
    | - le User-Agent ;
    | - le contexte console / HTTP ;
    | - l'horodatage.
    |
    */

    public function enregistrer(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $user = null
    ): AuditLog {
        return AuditLog::enregistrer(
            action:
                $action,

            entityType:
                $entityType,

            entityId:
                $entityId,

            oldValues:
                $oldValues,

            newValues:
                $newValues,

            user:
                $user
        );
    }
}