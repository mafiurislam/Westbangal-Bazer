<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Market extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'session_type',
        'days_per_week',
        'open_time',
        'close_time',
        'open_patti',
        'jodi',
        'close_patti',
        'live_status',
        'final_ank',
        'is_highlighted',
        'is_featured',
        'is_active',
        'sort_order',
        'last_result_at',
    ];

    protected function casts(): array
    {
        return [
            'days_per_week' => 'integer',
            'is_highlighted' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'last_result_at' => 'datetime',
        ];
    }

    public function panelWeeks(): HasMany
    {
        return $this->hasMany(PanelWeek::class)->orderBy('week_start');
    }

    public function panelEntries(): HasMany
    {
        return $this->hasMany(PanelEntry::class);
    }

    public function tipsTricks(): HasMany
    {
        return $this->hasMany(TipTrick::class)->orderByDesc('tip_date');
    }

    public function getFormattedResultAttribute(): string
    {
        if ($this->live_status === 'loading') {
            return 'Loading...';
        }

        if ($this->live_status === 'holiday') {
            return '***-**-***';
        }

        $open = $this->open_patti ?: '***';
        $jodi = $this->jodi;
        $close = $this->close_patti;

        if ($this->open_patti && $this->jodi && $this->close_patti) {
            return "{$open}-{$jodi}-{$close}";
        }

        if ($this->open_patti && $this->jodi) {
            return "{$open}-{$jodi}-";
        }

        return $open;
    }

    public function getDayHeadersAttribute(): array
    {
        $days = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];

        return array_slice($days, 0, max(5, min(7, (int) $this->days_per_week)));
    }
}
