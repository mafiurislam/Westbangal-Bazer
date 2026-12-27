<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyFixRow extends Model
{
    protected $fillable = [
        'board_title',
        'day_label',
        'pairs',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'pairs' => 'array',
            'sort_order' => 'integer',
        ];
    }
}
