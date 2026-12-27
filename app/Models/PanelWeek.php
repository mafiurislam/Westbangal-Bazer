<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PanelWeek extends Model
{
    protected $fillable = [
        'market_id',
        'week_start',
        'week_end',
        'date_label',
    ];

    protected function casts(): array
    {
        return [
            'week_start' => 'date',
            'week_end' => 'date',
        ];
    }

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(PanelEntry::class)->orderBy('day_index');
    }
}
