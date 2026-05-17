<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = [
        'name',
        'type',   // percent | fixed
        'value',
        'active',
        'start_date',
        'end_date'
    ];
}

