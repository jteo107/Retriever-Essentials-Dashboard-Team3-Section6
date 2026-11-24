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
    ];

    protected $casts = [
        'name' => 'string',
        'office_id' => 'string',
        'email' => 'string',
        'office_head' => 'string',
    ];
}
