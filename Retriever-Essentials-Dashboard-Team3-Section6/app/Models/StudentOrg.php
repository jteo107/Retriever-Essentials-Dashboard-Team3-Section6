<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Event;

class StudentOrg extends Model
{
    protected $fillable = [
        'name',
        'email',
        'OrgID',
        'attendance',
        'department',
        'budget',
        'remaining_budget',
        'spent',
    ];

    protected $casts = [
        'name' => 'string',
        'email' => 'string',
        'OrgID' => 'string',
        'attendance' => 'integer',
        'department' => 'string',
        'budget' => 'decimal:2',
        'remaining_budget' => 'decimal:2',
        'spent' => 'decimal:2',
    ];

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

}
