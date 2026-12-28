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

    /**
     * Normalize 1-row or multi-row (4x6) turn matrix into an array of 6-column rows.
     *
     * @return array<int, array<int, array{val: string, color: string}>>
     */
    public function getFirstTurnRowsAttribute(): array
    {
        return $this->normalizeTurnMatrix($this->first_turn ?? []);
    }

    /**
     * @return array<int, array<int, array{val: string, color: string}>>
     */
    public function getRunningTurnRowsAttribute(): array
    {
        return $this->normalizeTurnMatrix($this->running_turn ?? []);
    }

    /**
     * @param  array<int, mixed>  $data
     * @return array<int, array<int, array{val: string, color: string}>>
     */
    private function normalizeTurnMatrix(array $data): array
    {
        if (empty($data)) {
            return [];
        }

        if (isset($data[0]) && is_array($data[0]) && array_key_exists('val', $data[0])) {
            return [$data];
        }

        return array_values(array_filter($data, fn ($row) => is_array($row)));
    }
}
