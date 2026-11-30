<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    protected $table = 'office';

    protected $fillable = [
        'name',
        'office_id',
        'email',
        'office_head',
        'budget',
        'remaining_budget',
        'spent',
    ];

    protected $casts = [
        'name' => 'string',
        'office_id' => 'string',
        'email' => 'string',
        'office_head' => 'string',
        'budget' => 'decimal:2',
        'remaining_budget' => 'decimal:2',
        'spent' => 'decimal:2',
    ];
}
