<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TipTrick extends Model
{
    protected $table = 'tips_tricks';

    protected $fillable = [
        'market_id',
        'tip_date',
        'first_turn',
        'running_turn',
        'super_jodi',
        'note_badge',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tip_date' => 'date',
            'first_turn' => 'array',
            'running_turn' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }
}
