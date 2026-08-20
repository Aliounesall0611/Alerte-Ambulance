<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FirstAidSession extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id', 'alerte_id', 'protocol_key', 'current_node',
        'is_critical', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['is_critical' => 'boolean', 'completed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alerte(): BelongsTo
    {
        return $this->belongsTo(Alerte::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(FirstAidSessionEvent::class)->oldest('id');
    }
}
