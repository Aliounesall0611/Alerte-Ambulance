<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogSysteme extends Model
{
    protected $table = 'logs_systeme';

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'details',
        'ip_address',
        'user_agent',
    ];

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

    public function scopeModule(
        $query,
        string $module
    ) {
        return $query->where(
            'module',
            $module
        );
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
}