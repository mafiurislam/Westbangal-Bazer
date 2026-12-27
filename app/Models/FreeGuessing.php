<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreeGuessing extends Model
{
    protected $fillable = [
        'market_name',
        'ank_numbers',
        'jodi_numbers',
        'patti_numbers',
        'sort_order',
    ];
}
