<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A service: how many students it served and what it cost to run.
 */
class Service extends Model
{
    public const CATEGORIES = [
        'food' => 'Food',
        'hygiene' => 'Hygiene',
        'clothing' => 'Clothing',
        'school_supplies' => 'School Supplies',
        'financial' => 'Financial Assistance',
        'other' => 'Other',
    ];

    protected $fillable = [
        'name',
        'category',
        'students_served',
        'operating_cost',
        'notes',
    ];

    protected $casts = [
        'students_served' => 'integer',
        'operating_cost' => 'decimal:2',
    ];

    /**
     * Operating cost divided by students served, or null when no students were served.
     */
    public function getCostPerStudentAttribute(): ?float
    {
        return $this->students_served > 0
            ? round((float) $this->operating_cost / $this->students_served, 2)
            : null;
    }
}
