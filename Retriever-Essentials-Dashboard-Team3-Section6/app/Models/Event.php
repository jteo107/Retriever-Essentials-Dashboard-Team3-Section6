<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'name',
        'event_id',
        'description',
        'event_date',
        'location',
        'attendance',
        'student_org_id',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'attendance' => 'integer',
    ];

    public function studentOrg(): BelongsTo
    {
        return $this->belongsTo(StudentOrg::class);
    }
}