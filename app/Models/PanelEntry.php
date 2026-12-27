<?php

namespace App\Models;

use App\Services\MatkaResultService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PanelEntry extends Model
{
    protected $fillable = [
        'panel_week_id',
        'market_id',
        'day_index',
        'entry_date',
        'open_patti',
        'jodi',
        'close_patti',
        'is_holiday',
        'color_mode',
        'is_live',
    ];

    protected function casts(): array
    {
        return [
            'day_index' => 'integer',
            'entry_date' => 'date',
            'is_holiday' => 'boolean',
            'is_live' => 'boolean',
        ];
    }

    public function week(): BelongsTo
    {
        return $this->belongsTo(PanelWeek::class, 'panel_week_id');
    }

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function getResolvedColorAttribute(): string
    {
        if ($this->color_mode && $this->color_mode !== 'auto') {
            return $this->color_mode;
        }

        if ($this->is_holiday || $this->jodi === '**') {
            return 'red';
        }

        return MatkaResultService::isRedJodi((string) $this->jodi) ? 'red' : 'black';
    }

    public function getColorReasonAttribute(): string
    {
        if ($this->is_holiday || $this->jodi === '**') {
            return 'Holiday (**)';
        }

        $jodi = (string) $this->jodi;
        if (strlen($jodi) === 2 && ctype_digit($jodi)) {
            if ($jodi[0] === $jodi[1]) {
                return 'Full Red (Double)';
            }
            if (abs((int) $jodi[0] - (int) $jodi[1]) === 5) {
                return 'Half Red (5-Cut)';
            }
        }

        if ($this->color_mode === 'green' || $this->is_live) {
            return 'Live / Active Result';
        }

        return 'Standard Jodi';
    }
}
