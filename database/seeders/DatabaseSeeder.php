<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\FreeGuessing;
use App\Models\Market;
use App\Models\Page;
use App\Models\PanelEntry;
use App\Models\PanelWeek;
use App\Models\SiteSetting;
use App\Models\StarlineEntry;
use App\Models\TipTrick;
use App\Models\User;
use App\Models\WeeklyFixRow;
use App\Services\MatkaResultService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@westbengalbazar.local'],
            [
                'name' => 'West Bengal Bazar Admin',
                'username' => 'admin12345',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        $settings = [
            'site_name' => 'West Bengal Bazar',
            'site_tagline' => 'Fastest Live Day & Night Market Results & Panel Charts',
            'logo_path' => '/images/logo-emblem.jpg',
            'banner_path' => '/images/hero-banner.jpg',
            'badge_path' => '/images/live-badge.jpg',
            'hero_title' => 'WEST BENGAL BAZAR',
            'hero_subtitle' => 'Official Live Day & Night Market Results, West Bengal Bazar Panel Chart, Jodi Records, Starline & Numeric Analytics',
            'ticker_notice' => 'LIVE UPDATE: West Bengal Bazar Day & Night Fastest Result Portal — Live Open-Jodi-Close Results, Panel Charts, Jodi Charts, Starline & Daily Super Jodi Tips!',
            'golden_ank' => '6 - 7 - 9 - 0',
            'final_ank_ticker' => 'WEST BENGAL BAZAR - 4  ★  WEST BENGAL DAY - 6  ★  KALYAN - 4  ★  SRIDEVI - 0  ★  MILAN DAY - 0  ★  RAJDHANI NIGHT - 3  ★  KALYAN NIGHT - 8',
            'primary_market_slug' => 'west-bengal-bazar',
            'aaj_kya_pass' => "WEST BENGAL BAZAR (NIGHT) => Close Ank 4 (189-84-130) Pass!\nWEST BENGAL DAY => Close Ank 6 (358-66-240) Pass!\nKALYAN (DAY) => Close Ank 4 (280-04-347) Pass!\nRAJDHANI NIGHT => Close Ank 3 Pass!",
            'weekly_patti_chart' => "1=> 128, 137, 146, 236\n2=> 129, 147, 156, 237\n3=> 120, 139, 148, 247\n4=> 130, 149, 158, 239\n5=> 140, 159, 230, 249\n6=> 150, 169, 240, 259\n7=> 160, 179, 250, 269\n8=> 170, 189, 260, 279\n9=> 180, 199, 270, 289\n0=> 190, 280, 370, 460",
            'weekly_ank_chart' => "Mon: 1 - 6 - 3 - 8\nTue: 2 - 7 - 4 - 9\nWed: 0 - 5 - 3 - 8\nThu: 1 - 6 - 4 - 9\nFri: 2 - 7 - 0 - 5\nSat: 3 - 8 - 4 - 9\nSun: 1 - 5 - 6 - 0",
            'weekly_jodi_chart' => "16 - 61 - 11 - 66\n27 - 72 - 22 - 77\n38 - 83 - 33 - 88\n49 - 94 - 44 - 99\n05 - 50 - 00 - 55\n18 - 81 - 46 - 64",
            'golden_ank_quadrants' => json_encode([
                ['ank' => '6', 'top_l' => '178', 'top_r' => '268', 'bot_l' => '790', 'bot_r' => '330', 'jodi' => '62-26'],
                ['ank' => '7', 'top_l' => '124', 'top_r' => '359', 'bot_l' => '458', 'bot_r' => '665', 'jodi' => '71-17'],
                ['ank' => '9', 'top_l' => '234', 'top_r' => '180', 'bot_l' => '478', 'bot_r' => '568', 'jodi' => '95-59'],
                ['ank' => '0', 'top_l' => '145', 'top_r' => '280', 'bot_l' => '370', 'bot_r' => '460', 'jodi' => '03-30'],
            ]),
            'disclaimer_text' => 'West Bengal Bazar provides market result records, historical panel charts, jodi charts, and statistical tips & tricks strictly for informational, analytical, and entertainment purposes. Visitors are advised to verify applicable local laws.',
            'seo_summary' => 'West Bengal Bazar brings you the fastest live Day & Night market results, West Bengal Bazar Panel Chart, Jodi Record, Starline, Golden Ank, Final Ank, Blog Guides, and 220 Pana reference charts.',
            'copyright_text' => 'Copyright © 2024 - 2027 West Bengal Bazar. All Rights Reserved.',
            'contact_email' => 'support@westbengalbazar.local',
            'contact_phone' => '+91 98300 00000',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        $marketsData = [
            // Night Markets
            [
                'name' => 'WEST BENGAL BAZAR',
                'slug' => 'west-bengal-bazar',
                'session_type' => 'night',
                'days_per_week' => 5,
                'open_time' => '10:00 PM',
                'close_time' => '12:10 AM',
                'open_patti' => '189',
                'jodi' => '84',
                'close_patti' => '130',
                'live_status' => 'declared',
                'final_ank' => '4',
                'is_highlighted' => true,
                'is_featured' => true,
                'sort_order' => 1,
                'weeks' => 64,
            ],
            // Day / Morning Markets
            [
                'name' => 'WEST BENGAL DAY',
                'slug' => 'west-bengal-day',
                'session_type' => 'day',
                'days_per_week' => 6,
                'open_time' => '01:15 PM',
                'close_time' => '03:15 PM',
                'open_patti' => '358',
                'jodi' => '66',
                'close_patti' => '240',
                'live_status' => 'declared',
                'final_ank' => '6',
                'is_highlighted' => true,
                'is_featured' => true,
                'sort_order' => 2,
                'weeks' => 36,
            ],
            [
                'name' => 'WEST BENGAL MORNING',
                'slug' => 'west-bengal-morning',
                'session_type' => 'morning',
                'days_per_week' => 7,
                'open_time' => '10:45 AM',
                'close_time' => '11:45 AM',
                'open_patti' => '234',
                'jodi' => '91',
                'close_patti' => '560',
                'live_status' => 'declared',
                'final_ank' => '1',
                'is_highlighted' => true,
                'is_featured' => false,
                'sort_order' => 3,
                'weeks' => 24,
            ],
            [
                'name' => 'KALYAN',
                'slug' => 'kalyan',
                'session_type' => 'day',
                'days_per_week' => 6,
                'open_time' => '04:20 PM',
                'close_time' => '06:20 PM',
                'open_patti' => '280',
                'jodi' => '04',
                'close_patti' => '347',
                'live_status' => 'declared',
                'final_ank' => '4',
                'is_highlighted' => true,
                'is_featured' => true,
                'sort_order' => 4,
                'weeks' => 32,
            ],
            [
                'name' => 'KALYAN MORNING',
                'slug' => 'kalyan-morning',
                'session_type' => 'morning',
                'days_per_week' => 7,
                'open_time' => '11:00 AM',
                'close_time' => '12:02 PM',
                'open_patti' => '149',
                'jodi' => '49',
                'close_patti' => '360',
                'live_status' => 'declared',
                'final_ank' => '9',
                'is_highlighted' => false,
                'is_featured' => false,
                'sort_order' => 5,
                'weeks' => 20,
            ],
            [
                'name' => 'SRIDEVI',
                'slug' => 'sridevi',
                'session_type' => 'morning',
                'days_per_week' => 7,
                'open_time' => '11:35 AM',
                'close_time' => '12:35 PM',
                'open_patti' => '157',
                'jodi' => '33',
                'close_patti' => '670',
                'live_status' => 'declared',
                'final_ank' => '0',
                'is_highlighted' => false,
                'is_featured' => true,
                'sort_order' => 6,
                'weeks' => 24,
            ],
            [
                'name' => 'TIME BAZAR',
                'slug' => 'time-bazar',
                'session_type' => 'day',
                'days_per_week' => 7,
                'open_time' => '01:00 PM',
                'close_time' => '02:00 PM',
                'open_patti' => '246',
                'jodi' => '27',
                'close_patti' => '179',
                'live_status' => 'declared',
                'final_ank' => '7',
                'is_highlighted' => false,
                'is_featured' => false,
                'sort_order' => 7,
                'weeks' => 24,
            ],
            [
                'name' => 'MADHUR DAY',
                'slug' => 'madhur-day',
                'session_type' => 'day',
                'days_per_week' => 7,
                'open_time' => '01:30 PM',
                'close_time' => '02:30 PM',
                'open_patti' => '389',
                'jodi' => '05',
                'close_patti' => '258',
                'live_status' => 'declared',
                'final_ank' => '5',
                'is_highlighted' => false,
                'is_featured' => false,
                'sort_order' => 8,
                'weeks' => 20,
            ],
            [
                'name' => 'MILAN DAY',
                'slug' => 'milan-day',
                'session_type' => 'day',
                'days_per_week' => 6,
                'open_time' => '03:00 PM',
                'close_time' => '05:00 PM',
                'open_patti' => '239',
                'jodi' => '40',
                'close_patti' => '569',
                'live_status' => 'declared',
                'final_ank' => '0',
                'is_highlighted' => false,
                'is_featured' => true,
                'sort_order' => 9,
                'weeks' => 20,
            ],
            [
                'name' => 'RAJDHANI DAY',
                'slug' => 'rajdhani-day',
                'session_type' => 'day',
                'days_per_week' => 6,
                'open_time' => '03:10 PM',
                'close_time' => '05:10 PM',
                'open_patti' => '458',
                'jodi' => '72',
                'close_patti' => '237',
                'live_status' => 'declared',
                'final_ank' => '2',
                'is_highlighted' => false,
                'is_featured' => false,
                'sort_order' => 10,
                'weeks' => 20,
            ],
            [
                'name' => 'SRIDEVI NIGHT',
                'slug' => 'sridevi-night',
                'session_type' => 'night',
                'days_per_week' => 7,
                'open_time' => '07:00 PM',
                'close_time' => '08:00 PM',
                'open_patti' => '220',
                'jodi' => '43',
                'close_patti' => '599',
                'live_status' => 'declared',
                'final_ank' => '3',
                'is_highlighted' => true,
                'is_featured' => true,
                'sort_order' => 11,
                'weeks' => 24,
            ],
            [
                'name' => 'MADHUR NIGHT',
                'slug' => 'madhur-night',
                'session_type' => 'night',
                'days_per_week' => 7,
                'open_time' => '08:30 PM',
                'close_time' => '10:30 PM',
                'open_patti' => '450',
                'jodi' => '9',
                'close_patti' => null,
                'live_status' => 'open_only',
                'final_ank' => '9',
                'is_highlighted' => false,
                'is_featured' => true,
                'sort_order' => 12,
                'weeks' => 18,
            ],
            [
                'name' => 'MILAN NIGHT',
                'slug' => 'milan-night',
                'session_type' => 'night',
                'days_per_week' => 6,
                'open_time' => '09:00 PM',
                'close_time' => '11:00 PM',
                'open_patti' => '128',
                'jodi' => '11',
                'close_patti' => '380',
                'live_status' => 'declared',
                'final_ank' => '1',
                'is_highlighted' => true,
                'is_featured' => true,
                'sort_order' => 13,
                'weeks' => 20,
            ],
            [
                'name' => 'RAJDHANI NIGHT',
                'slug' => 'rajdhani-night',
                'session_type' => 'night',
                'days_per_week' => 5,
                'open_time' => '09:30 PM',
                'close_time' => '11:45 PM',
                'open_patti' => '369',
                'jodi' => '83',
                'close_patti' => '148',
                'live_status' => 'declared',
                'final_ank' => '3',
                'is_highlighted' => false,
                'is_featured' => true,
                'sort_order' => 14,
                'weeks' => 20,
            ],
            [
                'name' => 'KALYAN NIGHT',
                'slug' => 'kalyan-night',
                'session_type' => 'night',
                'days_per_week' => 5,
                'open_time' => '09:25 PM',
                'close_time' => '11:30 PM',
                'open_patti' => '125',
                'jodi' => '8',
                'close_patti' => null,
                'live_status' => 'open_only',
                'final_ank' => '8',
                'is_highlighted' => true,
                'is_featured' => true,
                'sort_order' => 15,
                'weeks' => 20,
            ],
            [
                'name' => 'BENGAL NIGHT',
                'slug' => 'bengal-night',
                'session_type' => 'night',
                'days_per_week' => 5,
                'open_time' => '10:15 PM',
                'close_time' => '12:15 AM',
                'open_patti' => null,
                'jodi' => null,
                'close_patti' => null,
                'live_status' => 'loading',
                'final_ank' => null,
                'is_highlighted' => false,
                'is_featured' => true,
                'sort_order' => 16,
                'weeks' => 16,
            ],
        ];

        $pattiByAnk = $this->buildPattiLookup();
        $today = Carbon::create(2026, 12, 26);

        Market::query()->where('slug', 'main-bazar')->delete();

        foreach ($marketsData as $index => $mData) {
            $weekCount = $mData['weeks'];
            unset($mData['weeks']);

            $market = Market::query()->updateOrCreate(
                ['slug' => $mData['slug']],
                array_merge($mData, [
                    'is_active' => true,
                    'last_result_at' => now()->subMinutes($index * 5),
                ])
            );

            if ($market->panelWeeks()->count() === 0) {
                $currentMonday = $today->copy()->startOfWeek(Carbon::MONDAY);
                $startMonday = $currentMonday->copy()->subWeeks($weekCount - 1);

                for ($w = 0; $w < $weekCount; $w++) {
                    $weekStart = $startMonday->copy()->addWeeks($w);
                    $weekEnd = $weekStart->copy()->addDays($market->days_per_week - 1);

                    $week = PanelWeek::query()->create([
                        'market_id' => $market->id,
                        'week_start' => $weekStart->toDateString(),
                        'week_end' => $weekEnd->toDateString(),
                        'date_label' => $weekStart->format('d/m/Y').'to'.$weekEnd->format('d/m/Y'),
                    ]);

                    $isCurrentWeek = ($w === $weekCount - 1);
                    $seedBase = ($market->id * 97) + ($w * 13);

                    for ($d = 1; $d <= $market->days_per_week; $d++) {
                        $entryDate = $weekStart->copy()->addDays($d - 1);

                        if ($isCurrentWeek && $entryDate->greaterThan($today)) {
                            continue;
                        }

                        $isLatestCompletedDay = $isCurrentWeek && (
                            ($market->days_per_week === 5 && $d === 5) ||
                            ($market->days_per_week >= 6 && $entryDate->isSameDay($today))
                        );

                        if ($isLatestCompletedDay) {
                            if ($market->live_status !== 'loading') {
                                PanelEntry::query()->create([
                                    'panel_week_id' => $week->id,
                                    'market_id' => $market->id,
                                    'day_index' => $d,
                                    'entry_date' => $entryDate->toDateString(),
                                    'open_patti' => $market->open_patti,
                                    'jodi' => $market->jodi,
                                    'close_patti' => $market->close_patti,
                                    'is_holiday' => $market->live_status === 'holiday',
                                    'color_mode' => 'auto',
                                    'is_live' => true,
                                ]);
                            }

                            continue;
                        }

                        $hash = crc32($market->slug.'-'.$w.'-'.$d);
                        if (($hash % 37) === 0) {
                            PanelEntry::query()->create([
                                'panel_week_id' => $week->id,
                                'market_id' => $market->id,
                                'day_index' => $d,
                                'entry_date' => $entryDate->toDateString(),
                                'open_patti' => '***',
                                'jodi' => '**',
                                'close_patti' => '***',
                                'is_holiday' => true,
                                'color_mode' => 'auto',
                                'is_live' => false,
                            ]);

                            continue;
                        }

                        $openAnk = ($seedBase + ($d * 7) + ($hash % 10)) % 10;
                        $closeAnk = ($seedBase + ($d * 11) + (($hash >> 3) % 10)) % 10;

                        if (($hash % 5) === 0) {
                            $closeAnk = (($hash % 2) === 0) ? $openAnk : (($openAnk + 5) % 10);
                        }

                        $openList = $pattiByAnk[(string) $openAnk];
                        $closeList = $pattiByAnk[(string) $closeAnk];

                        $openPatti = $openList[$hash % count($openList)];
                        $closePatti = $closeList[($hash >> 4) % count($closeList)];

                        PanelEntry::query()->create([
                            'panel_week_id' => $week->id,
                            'market_id' => $market->id,
                            'day_index' => $d,
                            'entry_date' => $entryDate->toDateString(),
                            'open_patti' => $openPatti,
                            'jodi' => $openAnk.$closeAnk,
                            'close_patti' => $closePatti,
                            'is_holiday' => false,
                            'color_mode' => 'auto',
                            'is_live' => false,
                        ]);
                    }
                }
            }

            if ($market->tipsTricks()->count() === 0) {
                $superJodis = [
                    '93-98-43-48-34-39-84-89',
                    '26-21-76-71-12-17-62-67',
                    '66-61-16-11-27-72-38-83',
                    '49-94-44-99-05-50-00-55',
                ];
                $badges = ['SUPER CHANCE', 'FIXX DHAMAKA', "DON'T MISS", 'SUPER CHANCE'];
                for ($t = 0; $t < 4; $t++) {
                    $tipDate = $today->copy()->subDays($t);
                    $base = ($market->id + $t) % 10;

                    $firstMatrix = [
                        [
                            ['val' => '46', 'color' => 'white'],
                            ['val' => (($base + 1) % 10).'3', 'color' => 'yellow'],
                            ['val' => '84', 'color' => 'pink'],
                            ['val' => (($base + 5) % 10).'1', 'color' => 'white'],
                            ['val' => '27', 'color' => 'blue'],
                            ['val' => '18', 'color' => 'white'],
                        ],
                        [
                            ['val' => '38', 'color' => 'white'],
                            ['val' => '61', 'color' => 'white'],
                            ['val' => (($base + 2) % 10).'7', 'color' => 'yellow'],
                            ['val' => '50', 'color' => 'pink'],
                            ['val' => '94', 'color' => 'white'],
                            ['val' => '49', 'color' => 'blue'],
                        ],
                        [
                            ['val' => '72', 'color' => 'blue'],
                            ['val' => '05', 'color' => 'pink'],
                            ['val' => '33', 'color' => 'white'],
                            ['val' => (($base + 4) % 10).'9', 'color' => 'yellow'],
                            ['val' => '16', 'color' => 'white'],
                            ['val' => '88', 'color' => 'white'],
                        ],
                        [
                            ['val' => '12', 'color' => 'white'],
                            ['val' => '67', 'color' => 'white'],
                            ['val' => '93', 'color' => 'blue'],
                            ['val' => '48', 'color' => 'white'],
                            ['val' => '84', 'color' => 'yellow'],
                            ['val' => '**', 'color' => 'white'],
                        ],
                    ];

                    $runningMatrix = [
                        [
                            ['val' => '18', 'color' => 'white'],
                            ['val' => (($base + 3) % 10).'8', 'color' => 'yellow'],
                            ['val' => '50', 'color' => 'pink'],
                            ['val' => '94', 'color' => 'blue'],
                            ['val' => '61', 'color' => 'white'],
                            ['val' => '76', 'color' => 'white'],
                        ],
                        [
                            ['val' => '29', 'color' => 'white'],
                            ['val' => '43', 'color' => 'pink'],
                            ['val' => '89', 'color' => 'white'],
                            ['val' => '17', 'color' => 'yellow'],
                            ['val' => '62', 'color' => 'white'],
                            ['val' => '34', 'color' => 'blue'],
                        ],
                        [
                            ['val' => '54', 'color' => 'blue'],
                            ['val' => '09', 'color' => 'white'],
                            ['val' => '71', 'color' => 'yellow'],
                            ['val' => '26', 'color' => 'white'],
                            ['val' => '98', 'color' => 'pink'],
                            ['val' => '39', 'color' => 'white'],
                        ],
                        [
                            ['val' => '14', 'color' => 'white'],
                            ['val' => '69', 'color' => 'white'],
                            ['val' => '82', 'color' => 'white'],
                            ['val' => '37', 'color' => 'blue'],
                            ['val' => '44', 'color' => 'white'],
                            ['val' => $t === 0 ? '??' : '84', 'color' => 'yellow'],
                        ],
                    ];

                    TipTrick::query()->create([
                        'market_id' => $market->id,
                        'tip_date' => $tipDate->toDateString(),
                        'first_turn' => $firstMatrix,
                        'running_turn' => $runningMatrix,
                        'super_jodi' => $superJodis[$t % count($superJodis)],
                        'note_badge' => $badges[$t % count($badges)],
                        'is_active' => true,
                    ]);
                }
            }
        }

        if (StarlineEntry::query()->count() === 0) {
            $starlineRows = [
                ['WEST BENGAL STARLINE', '09:05 AM', '128-1', 1],
                ['WEST BENGAL STARLINE', '10:05 AM', '349-6', 2],
                ['WEST BENGAL STARLINE', '11:05 AM', '257-4', 3],
                ['WEST BENGAL STARLINE', '12:05 PM', '468-8', 4],
                ['WEST BENGAL STARLINE', '01:05 PM', '139-3', 5],
                ['WEST BENGAL STARLINE', '02:05 PM', '570-2', 6],
                ['WEST BENGAL STARLINE', '03:05 PM', '240-6', 7],
                ['WEST BENGAL STARLINE', '04:05 PM', '189-8', 8],
                ['WEST BENGAL STARLINE', '05:05 PM', '358-6', 9],
                ['WEST BENGAL STARLINE', '06:05 PM', '670-3', 10],
                ['WEST BENGAL STARLINE', '07:05 PM', '239-4', 11],
                ['WEST BENGAL STARLINE', '08:05 PM', 'Loading...', 12],
                ['BENGAL 36 BAZAR', '11:00 AM', '145-0', 1],
                ['BENGAL 36 BAZAR', '12:00 PM', '279-8', 2],
                ['BENGAL 36 BAZAR', '01:00 PM', '380-1', 3],
                ['BENGAL 36 BAZAR', '02:00 PM', '159-5', 4],
                ['BENGAL 36 BAZAR', '03:00 PM', '269-7', 5],
                ['BENGAL 36 BAZAR', '04:00 PM', '480-2', 6],
                ['BENGAL 36 BAZAR', '05:00 PM', '359-7', 7],
                ['BENGAL 36 BAZAR', '06:00 PM', '130-4', 8],
            ];
            foreach ($starlineRows as [$board, $time, $val, $order]) {
                StarlineEntry::query()->create([
                    'board_name' => $board,
                    'slot_time' => $time,
                    'result_value' => $val,
                    'sort_order' => $order,
                ]);
            }
        }

        if (FreeGuessing::query()->count() === 0) {
            $guessings = [
                ['WEST BENGAL BAZAR', '1 - 6 - 4 - 8', '16, 61, 48, 84, 18, 64', '189, 130, 240', 1],
                ['WEST BENGAL DAY', '2 - 7 - 5 - 0', '27, 72, 50, 05, 25, 70', '358, 240, 145', 2],
                ['KALYAN', '0 - 4 - 5 - 9', '04, 40, 59, 95, 09, 45', '280, 347, 130', 3],
                ['SRIDEVI', '3 - 8 - 1 - 6', '33, 88, 16, 61, 38, 83', '157, 670, 238', 4],
                ['MILAN DAY', '4 - 9 - 0 - 5', '40, 04, 49, 94, 59, 95', '239, 569, 149', 5],
                ['RAJDHANI NIGHT', '3 - 8 - 2 - 7', '83, 38, 27, 72, 37, 82', '369, 148, 247', 6],
            ];
            foreach ($guessings as [$mName, $ank, $jodi, $patti, $order]) {
                FreeGuessing::query()->create([
                    'market_name' => $mName,
                    'ank_numbers' => $ank,
                    'jodi_numbers' => $jodi,
                    'patti_numbers' => $patti,
                    'sort_order' => $order,
                ]);
            }
        }

        // Seed 2 Weekly Fix Open-Close Tables (matching bossdp.in .marathi_table 9-col rowspan=2 layout)
        if (WeeklyFixRow::query()->count() === 0) {
            $wbDays = ['Mon / সোম', 'Tue / মঙ্গল', 'Wed / বুধ', 'Thu / বৃহস্পতি', 'Fri / শুক্র'];
            foreach ($wbDays as $idx => $label) {
                $a1 = (1 + $idx) % 10;
                $a2 = ($a1 + 5) % 10;
                $a3 = ($a1 + 2) % 10;
                $a4 = ($a1 + 7) % 10;
                WeeklyFixRow::query()->create([
                    'board_title' => 'WEST BENGAL BAZAR / পশ্চিমবঙ্গ বাজার',
                    'day_label' => $label,
                    'pairs' => [
                        ['ank' => (string) $a1, 'pana' => '137', 'jodi' => $a1.$a2],
                        ['ank' => (string) $a2, 'pana' => '240', 'jodi' => $a2.$a1],
                        ['ank' => (string) $a3, 'pana' => '189', 'jodi' => $a3.$a4],
                        ['ank' => (string) $a4, 'pana' => '359', 'jodi' => $a4.$a3],
                    ],
                    'sort_order' => $idx + 1,
                ]);
            }

            $kalyanDays = ['Mon / সোম', 'Tue / মঙ্গল', 'Wed / বুধ', 'Thu / বৃহস্পতি', 'Fri / শুক্র', 'Sat / শনি'];
            foreach ($kalyanDays as $idx => $label) {
                $a1 = (2 + $idx) % 10;
                $a2 = ($a1 + 5) % 10;
                $a3 = ($a1 + 3) % 10;
                $a4 = ($a1 + 8) % 10;
                WeeklyFixRow::query()->create([
                    'board_title' => 'KALYAN / কল্যাণ',
                    'day_label' => $label,
                    'pairs' => [
                        ['ank' => (string) $a1, 'pana' => '280', 'jodi' => $a1.$a2],
                        ['ank' => (string) $a2, 'pana' => '347', 'jodi' => $a2.$a1],
                        ['ank' => (string) $a3, 'pana' => '157', 'jodi' => $a3.$a4],
                        ['ank' => (string) $a4, 'pana' => '670', 'jodi' => $a4.$a3],
                    ],
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        // Seed Blog Posts (matching bossdp.in /blog with authentic West Bengal Bazar guides)
        if (BlogPost::query()->count() === 0) {
            $posts = [
                [
                    'title' => 'How West Bengal Bazar Open, Jodi & Close Patti Results Are Calculated',
                    'slug' => 'how-west-bengal-bazar-open-jodi-close-calculated',
                    'category' => 'Chart Guide',
                    'image_path' => '/images/hero-banner.jpg',
                    'excerpt' => 'Learn the exact mathematical formula behind 3-digit Open Patti, Close Patti, Single Ank, and 2-digit Jodi formation in West Bengal Bazar.',
                    'content' => "Every result published on West Bengal Bazar follows a transparent three-part numeric structure: Open Patti - Jodi - Close Patti (for example, 189-84-130).\n\n1. Open Ank Calculation: Add the three digits of the Open Patti (1 + 8 + 9 = 18) and take the last unit digit (8).\n2. Close Ank Calculation: Add the three digits of the Close Patti (1 + 3 + 0 = 4) and take the last unit digit (4).\n3. Jodi Formation: Combine Open Ank and Close Ank to get the 2-digit Jodi (84).\n\nOur Admin Console calculates these automatically so every published Day and Night result stays 100% consistent across the Live Card, Panel Chart, and Jodi Chart.",
                ],
                [
                    'title' => 'Understanding Red (Full Red & Half Red) vs Black Cells in Panel Charts',
                    'slug' => 'understanding-red-and-black-cells-in-panel-charts',
                    'category' => 'Panel Analytics',
                    'image_path' => '/images/live-badge.jpg',
                    'excerpt' => 'Why certain weeks show bright Red numbers across Open Patti, Jodi, and Close Patti — complete guide to Doubles, 5-Cut Jodis, and Holidays.',
                    'content' => "When browsing the West Bengal Bazar Panel Chart, you will notice specific days highlighted completely in Red across all three cells (Open Patti, Jodi, Close Patti).\n\n- Full Red (Double Jodi): Any Jodi where both digits match — 00, 11, 22, 33, 44, 55, 66, 77, 88, 99.\n- Half Red (5-Difference Cut Jodi): Any Jodi where the two digits differ by exactly 5 — 05, 50, 16, 61, 27, 72, 38, 83, 49, 94.\n- Holiday Marker: When a market is closed for a scheduled holiday, it is shown as ***-**-*** in Red.\n\nAdditionally, today's latest live result is framed with an emerald Green LIVE badge for instant visibility.",
                ],
                [
                    'title' => 'Day Results vs Night Results: Market Timings & Live Update Schedule',
                    'slug' => 'day-results-vs-night-results-market-timings',
                    'category' => 'Live Schedule',
                    'image_path' => '/images/hero-banner.jpg',
                    'excerpt' => 'Complete daily timetable covering Morning, Day, and Night markets including West Bengal Day, Kalyan, Milan Night, and West Bengal Bazar.',
                    'content' => "Markets run across three active sessions every day:\n\n- Morning Session (10:30 AM – 12:45 PM): West Bengal Morning, Kalyan Morning, Sridevi.\n- Day Session (01:00 PM – 06:30 PM): Time Bazar, West Bengal Day, Madhur Day, Milan Day, Rajdhani Day, Kalyan.\n- Night Session (07:00 PM – 12:15 AM): Sridevi Night, Madhur Night, Milan Night, Kalyan Night, Rajdhani Night, and flagship West Bengal Bazar.\n\nUse the Day / Night filter tabs on Home or the Live Result Center to inspect your session instantly.",
                ],
                [
                    'title' => '220 Pana, SP, DP, TP & Jodi Family Reference Guide',
                    'slug' => '220-pana-sp-dp-tp-jodi-family-guide',
                    'category' => 'Reference Charts',
                    'image_path' => '/images/live-badge.jpg',
                    'excerpt' => 'Explore how 120 Single Panas (SP), 90 Double Panas (DP), and 10 Triple Panas (TP) map to Anks 0 through 9.',
                    'content' => "All 3-digit Patti numbers are divided into three categories:\n\n- Single Pana (SP): 120 combinations where all 3 digits are unique.\n- Double Pana (DP): 90 combinations where exactly 2 digits match.\n- Triple Pana (TP): 10 combinations where all 3 digits are identical (000 to 999).\n\nCombining SP (120) + DP (90) + TP (10) gives all 220+ classic Panas, which you can browse anytime in the Pana Charts section.",
                ],
            ];

            foreach ($posts as $idx => $post) {
                BlogPost::query()->create(array_merge($post, [
                    'is_published' => true,
                    'published_at' => now()->subDays($idx),
                ]));
            }
        }

        $pages = [
            [
                'slug' => 'about-us',
                'title' => 'About West Bengal Bazar',
                'content' => "West Bengal Bazar is a dedicated live Day & Night market results and numeric panel chart archive platform. Designed for clarity, speed, and mobile-first readability, it brings together the West Bengal Bazar Panel Chart, Jodi Charts, Live Result Center, Starline Boards, Super Jodi Tips & Tricks, Golden Ank, Final Ank, Blog Guides, and 220/SP/DP/TP Pana reference tables.\n\nEvery chart entry is automatically verified and color-coded according to classic double (Full Red) and 5-difference cut (Half Red) rules, with instant live synchronization whenever results are published from our management console.",
            ],
            [
                'slug' => 'terms-and-conditions',
                'title' => 'Terms & Conditions',
                'content' => "By accessing West Bengal Bazar, you agree that all numeric charts, panel records, jodi archives, and tips & tricks displayed on this portal are strictly for informational, statistical, and entertainment purposes.\n\nWe do not promote, facilitate, or accept any monetary wagers or betting transactions. Users are solely responsible for complying with the applicable laws in their jurisdiction.",
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'content' => "West Bengal Bazar respects your privacy. We do not collect sensitive personal financial data from visitors browsing public market results or panel charts.\n\nMessages submitted via the Contact Us page are stored securely solely for responding to user inquiries and administrative support.",
            ],
            [
                'slug' => 'cookie-policy',
                'title' => 'Cookie Policy',
                'content' => 'West Bengal Bazar uses essential session cookies only to maintain secure administrative authentication and protect forms against cross-site request forgery (CSRF). No third-party intrusive ad-tracking pop-unders are used on this portal.',
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(['slug' => $page['slug']], $page);
        }
    }

    private function buildPattiLookup(): array
    {
        $sp = MatkaResultService::generatePanaGroups('sp');
        $dp = MatkaResultService::generatePanaGroups('dp');
        $merged = [];

        foreach ($sp as $ank => $list) {
            $merged[$ank] = array_values(array_merge($list, array_slice($dp[$ank] ?? [], 0, 4)));
        }

        return $merged;
    }
}
