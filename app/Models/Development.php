<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Development extends Model
{
    protected $fillable = [
        'school_route_id',
        'reported_by',
        'message',
    ];

    public function schoolRoute(): BelongsTo
    {
        return $this->belongsTo(SchoolRoute::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}