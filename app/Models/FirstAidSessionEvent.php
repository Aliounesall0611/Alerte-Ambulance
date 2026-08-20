<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FirstAidSessionEvent extends Model
{
    public $timestamps = false;

    protected $fillable = ['actor', 'event_type', 'payload'];

    protected function casts(): array
    {
        return ['payload' => 'array', 'created_at' => 'datetime'];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(FirstAidSession::class, 'first_aid_session_id');
    }
}
