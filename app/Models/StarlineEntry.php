<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StarlineEntry extends Model
{
    protected $fillable = [
        'board_name',
        'slot_time',
        'result_value',
        'sort_order',
    ];
}
