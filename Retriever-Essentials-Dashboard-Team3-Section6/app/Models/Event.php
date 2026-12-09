<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'name', 'event_id', 'description', 'event_date',
        'location', 'attendance', 'student_org_id', 'cost',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'attendance' => 'integer',
        'cost' => 'decimal:2',
    ];

    public function studentOrg(): BelongsTo
    {
        return $this->belongsTo(StudentOrg::class);
    }

    protected static function booted(): void
    {
        static::created(fn (Event $e) => self::adjustOrg($e->student_org_id, (float) $e->cost));

        static::updated(function (Event $e) {
            if ($e->wasChanged(['cost', 'student_org_id'])) {
                self::adjustOrg($e->getOriginal('student_org_id'), -(float) $e->getOriginal('cost'));
                self::adjustOrg($e->student_org_id, (float) $e->cost);
            }
        });

        static::deleted(fn (Event $e) => self::adjustOrg($e->student_org_id, -(float) $e->cost));
    }

    private static function adjustOrg(?int $orgId, float $amount): void
    {
        if (! $orgId || $amount == 0.0) {
            return;
        }

        $org = StudentOrg::find($orgId);

        if (! $org) {
            return;
        }

        $org->spent = max(0, (float) $org->spent + $amount);
        $org->remaining_budget = (float) $org->budget - (float) $org->spent;
        $org->save();
    }
}