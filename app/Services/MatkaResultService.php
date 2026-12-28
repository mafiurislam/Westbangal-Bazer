<?php

namespace App\Services;

use App\Models\Market;
use App\Models\PanelEntry;
use App\Models\PanelWeek;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MatkaResultService
{
    /**
     * Calculate single Ank (0-9) from a 3-digit Patti by summing digits modulo 10.
     */
    public static function calculateAnk(?string $patti): ?string
    {
        if (! $patti || ! preg_match('/^\d{3}$/', $patti)) {
            return null;
        }

        $sum = (int) $patti[0] + (int) $patti[1] + (int) $patti[2];

        return (string) ($sum % 10);
    }

    /**
     * Compute Jodi from Open Patti and Close Patti (or Open Ank only if close is pending).
     */
    public static function calculateJodi(?string $openPatti, ?string $closePatti): ?string
    {
        $openAnk = self::calculateAnk($openPatti);
        if ($openAnk === null) {
            return null;
        }

        $closeAnk = self::calculateAnk($closePatti);
        if ($closeAnk === null) {
            return $openAnk;
        }

        return $openAnk.$closeAnk;
    }

    /**
     * Authentic Satta Matka Red Jodi rule:
     * - Doubles ("Full Red"): 00, 11, 22, 33, 44, 55, 66, 77, 88, 99 (|d1 - d2| === 0)
     * - 5-Difference Cut Jodis ("Half Red"): 05, 50, 16, 61, 27, 72, 38, 83, 49, 94 (|d1 - d2| === 5)
     * - Holidays: **
     */
    public static function isRedJodi(string $jodi): bool
    {
        if ($jodi === '**') {
            return true;
        }

        if (strlen($jodi) !== 2 || ! ctype_digit($jodi)) {
            return false;
        }

        $diff = abs((int) $jodi[0] - (int) $jodi[1]);

        return $diff === 0 || $diff === 5;
    }

    /**
     * Publish or update a market result for a specific calendar date, syncing both the
     * Market's live card and its corresponding weekly Panel Chart / Jodi Chart cell.
     */
    public function publishResult(
        Market $market,
        string $dateString,
        ?string $openPatti,
        ?string $closePatti,
        bool $isHoliday = false,
        string $colorMode = 'auto',
        bool $markLive = true,
        ?string $overrideJodi = null,
    ): PanelEntry {
        return DB::transaction(function () use (
            $market,
            $dateString,
            $openPatti,
            $closePatti,
            $isHoliday,
            $colorMode,
            $markLive,
            $overrideJodi,
        ) {
            $date = Carbon::parse($dateString)->startOfDay();
            $dayOfWeek = (int) $date->dayOfWeekIso; // 1 = Mon .. 7 = Sun

            // Snap to market's week range (Monday -> Friday/Saturday/Sunday)
            $weekStart = $date->copy()->startOfWeek(Carbon::MONDAY);
            $weekEnd = $weekStart->copy()->addDays(max(4, (int) $market->days_per_week - 1));
            $dateLabel = $weekStart->format('d/m/Y').'to'.$weekEnd->format('d/m/Y');

            $week = PanelWeek::query()
                ->where('market_id', $market->id)
                ->whereDate('week_start', $weekStart->toDateString())
                ->first();

            if (! $week) {
                $week = PanelWeek::query()->create([
                    'market_id' => $market->id,
                    'week_start' => $weekStart->toDateString(),
                    'week_end' => $weekEnd->toDateString(),
                    'date_label' => $dateLabel,
                ]);
            }

            $dayIndex = min($dayOfWeek, (int) $market->days_per_week);

            if ($isHoliday) {
                $finalOpen = '***';
                $finalJodi = '**';
                $finalClose = '***';
                $liveStatus = 'holiday';
            } else {
                $finalOpen = $openPatti ? str_pad($openPatti, 3, '0', STR_PAD_LEFT) : null;
                $finalClose = $closePatti ? str_pad($closePatti, 3, '0', STR_PAD_LEFT) : null;

                if ($overrideJodi !== null && $overrideJodi !== '') {
                    $finalJodi = $overrideJodi;
                } else {
                    $finalJodi = self::calculateJodi($finalOpen, $finalClose);
                }

                if ($finalOpen && $finalClose) {
                    $liveStatus = 'declared';
                } elseif ($finalOpen) {
                    $liveStatus = 'open_only';
                } else {
                    $liveStatus = 'loading';
                }
            }

            if ($markLive) {
                PanelEntry::query()
                    ->where('market_id', $market->id)
                    ->where('is_live', true)
                    ->update(['is_live' => false]);
            }

            $entry = PanelEntry::query()->updateOrCreate(
                [
                    'panel_week_id' => $week->id,
                    'day_index' => $dayIndex,
                ],
                [
                    'market_id' => $market->id,
                    'entry_date' => $date->toDateString(),
                    'open_patti' => $finalOpen,
                    'jodi' => $finalJodi,
                    'close_patti' => $finalClose,
                    'is_holiday' => $isHoliday,
                    'color_mode' => $colorMode,
                    'is_live' => $markLive,
                ]
            );

            $market->update([
                'open_patti' => $finalOpen,
                'jodi' => $finalJodi,
                'close_patti' => $finalClose,
                'live_status' => $liveStatus,
                'final_ank' => $finalClose ? self::calculateAnk($finalClose) : ($finalOpen ? self::calculateAnk($finalOpen) : $market->final_ank),
                'last_result_at' => now(),
            ]);

            return $entry;
        });
    }

    /**
     * Generate reference Pana numbers grouped by Ank (0-9) for SP, DP, TP, and 220 Pana charts.
     */
    public static function generatePanaGroups(string $type = 'sp'): array
    {
        $groups = [];
        for ($ank = 1; $ank <= 10; $ank++) {
            $digit = $ank % 10;
            $groups[(string) $digit] = [];
        }

        if ($type === 'tp') {
            $tps = ['000', '111', '222', '333', '444', '555', '666', '777', '888', '999'];
            foreach ($tps as $pana) {
                $ank = self::calculateAnk($pana);
                $groups[$ank][] = $pana;
            }

            return $groups;
        }

        // Standard Matka digit order: 1, 2, 3, 4, 5, 6, 7, 8, 9, 0
        $order = [1, 2, 3, 4, 5, 6, 7, 8, 9, 0];
        $pos = array_flip($order);

        for ($i = 0; $i < 10; $i++) {
            for ($j = $i; $j < 10; $j++) {
                for ($k = $j; $k < 10; $k++) {
                    $digits = [$order[$i], $order[$j], $order[$k]];
                    $unique = count(array_unique($digits));

                    if ($type === 'sp' && $unique !== 3) {
                        continue;
                    }
                    if ($type === 'dp' && $unique !== 2) {
                        continue;
                    }
                    if ($type === '220' && ! in_array($unique, [1, 2, 3], true)) {
                        continue;
                    }

                    $pana = implode('', $digits);
                    $ank = (string) ((array_sum($digits)) % 10);
                    $groups[$ank][] = $pana;
                }
            }
        }

        return $groups;
    }

    /**
     * Standard Matka Jodi Family Chart (10 families + Full Red + Half Red).
     */
    public static function jodiFamilies(): array
    {
        return [
            ['title' => '12 Family', 'jodis' => ['12', '17', '21', '26', '62', '67', '71', '76']],
            ['title' => '13 Family', 'jodis' => ['13', '18', '31', '36', '63', '68', '81', '86']],
            ['title' => '14 Family', 'jodis' => ['14', '19', '41', '46', '64', '69', '91', '96']],
            ['title' => '15 / 01 Family', 'jodis' => ['01', '06', '10', '15', '51', '56', '60', '65']],
            ['title' => '23 Family', 'jodis' => ['23', '28', '32', '37', '73', '78', '82', '87']],
            ['title' => '24 Family', 'jodis' => ['24', '29', '42', '47', '74', '79', '92', '97']],
            ['title' => '25 / 02 Family', 'jodis' => ['02', '07', '20', '25', '52', '57', '70', '75']],
            ['title' => '34 Family', 'jodis' => ['34', '39', '43', '48', '84', '89', '93', '98']],
            ['title' => '35 / 03 Family', 'jodis' => ['03', '08', '30', '35', '53', '58', '80', '85']],
            ['title' => '45 / 04 Family', 'jodis' => ['04', '09', '40', '45', '54', '59', '90', '95']],
            ['title' => 'Half Red (5-Cut Jodi)', 'jodis' => ['05', '16', '27', '38', '49', '50', '61', '72', '83', '94'], 'is_red' => true],
            ['title' => 'Full Red (Double Jodi)', 'jodis' => ['00', '11', '22', '33', '44', '55', '66', '77', '88', '99'], 'is_red' => true],
        ];
    }
}
