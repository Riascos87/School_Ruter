<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteAssignment extends Model
{
    protected $fillable = [
        'school_route_id',
        'student_id',
    ];

    public function schoolRoute(): BelongsTo
    {
        return $this->belongsTo(SchoolRoute::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}