<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('markets')) {
            $nonNightIds = DB::table('markets')
                ->where('session_type', '!=', 'night')
                ->pluck('id')
                ->all();

            if (! empty($nonNightIds)) {
                if (Schema::hasTable('panel_entries')) {
                    DB::table('panel_entries')->whereIn('market_id', $nonNightIds)->delete();
                }
                if (Schema::hasTable('panel_weeks')) {
                    DB::table('panel_weeks')->whereIn('market_id', $nonNightIds)->delete();
                }
                if (Schema::hasTable('tips_tricks')) {
                    DB::table('tips_tricks')->whereIn('market_id', $nonNightIds)->delete();
                }
                DB::table('markets')->whereIn('id', $nonNightIds)->delete();
            }
        }

        if (Schema::hasTable('starline_entries')) {
            DB::table('starline_entries')->delete();
        }

        if (Schema::hasTable('weekly_fix_rows')) {
            DB::table('weekly_fix_rows')->delete();
        }

        if (Schema::hasTable('free_guessings')) {
            DB::table('free_guessings')
                ->whereIn('market_name', ['WEST BENGAL DAY', 'KALYAN', 'SRIDEVI', 'MILAN DAY'])
                ->delete();

            if (DB::table('free_guessings')->count() > 0) {
                $now = now();
                $nightGuessings = [
                    ['WEST BENGAL BAZAR', '1 - 6 - 4 - 8', '16, 61, 48, 84, 18, 64', '189, 130, 240', 1],
                    ['SRIDEVI NIGHT', '2 - 7 - 5 - 0', '27, 72, 50, 05, 25, 70', '220, 599, 145', 2],
                    ['MADHUR NIGHT', '0 - 4 - 5 - 9', '04, 40, 59, 95, 09, 45', '450, 347, 130', 3],
                    ['MILAN NIGHT', '3 - 8 - 1 - 6', '33, 88, 16, 61, 38, 83', '128, 380, 238', 4],
                    ['RAJDHANI NIGHT', '3 - 8 - 2 - 7', '83, 38, 27, 72, 37, 82', '369, 148, 247', 5],
                    ['KALYAN NIGHT', '4 - 9 - 0 - 5', '40, 04, 49, 94, 59, 95', '125, 569, 149', 6],
                ];

                foreach ($nightGuessings as [$name, $ank, $jodi, $patti, $order]) {
                    $exists = DB::table('free_guessings')->where('market_name', $name)->exists();
                    if (! $exists) {
                        DB::table('free_guessings')->insert([
                            'market_name' => $name,
                            'ank_numbers' => $ank,
                            'jodi_numbers' => $jodi,
                            'patti_numbers' => $patti,
                            'sort_order' => $order,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }
            }
        }

        if (Schema::hasTable('site_settings')) {
            $updates = [
                'site_tagline' => 'Fastest Live Night Market Results & Panel Charts',
                'hero_subtitle' => 'Official Live Night Market Results, West Bengal Bazar Panel Chart, Jodi Records & Numeric Analytics',
                'ticker_notice' => 'LIVE UPDATE: West Bengal Bazar Night Fastest Result Portal — Live Open-Jodi-Close Results, Panel Charts, Jodi Charts & Daily Super Jodi Tips!',
                'final_ank_ticker' => 'WEST BENGAL BAZAR - 4  ★  SRIDEVI NIGHT - 3  ★  MADHUR NIGHT - 9  ★  MILAN NIGHT - 1  ★  RAJDHANI NIGHT - 3  ★  KALYAN NIGHT - 8',
                'aaj_kya_pass' => "WEST BENGAL BAZAR (NIGHT) => Close Ank 4 (189-84-130) Pass!\nSRIDEVI NIGHT => Close Ank 3 (220-43-599) Pass!\nMILAN NIGHT => Close Ank 1 (128-11-380) Pass!\nRAJDHANI NIGHT => Close Ank 3 Pass!",
                'seo_summary' => 'West Bengal Bazar brings you the fastest live Night market results, West Bengal Bazar Panel Chart, Jodi Record, Golden Ank, Final Ank, Blog Guides, and 220 Pana reference charts.',
            ];

            foreach ($updates as $key => $value) {
                DB::table('site_settings')->where('key', $key)->update([
                    'value' => $value,
                    'updated_at' => now(),
                ]);
            }
        }

        if (Schema::hasTable('blog_posts')) {
            DB::table('blog_posts')
                ->where('slug', 'how-west-bengal-bazar-open-jodi-close-calculated')
                ->update([
                    'content' => "Every result published on West Bengal Bazar follows a transparent three-part numeric structure: Open Patti - Jodi - Close Patti (for example, 189-84-130).\n\n1. Open Ank Calculation: Add the three digits of the Open Patti (1 + 8 + 9 = 18) and take the last unit digit (8).\n2. Close Ank Calculation: Add the three digits of the Close Patti (1 + 3 + 0 = 4) and take the last unit digit (4).\n3. Jodi Formation: Combine Open Ank and Close Ank to get the 2-digit Jodi (84).\n\nOur Admin Console calculates these automatically so every published Night result stays 100% consistent across the Live Card, Panel Chart, and Jodi Chart.",
                    'updated_at' => now(),
                ]);

            DB::table('blog_posts')
                ->where('slug', 'day-results-vs-night-results-market-timings')
                ->update([
                    'title' => 'Night Results: Market Timings & Live Update Schedule',
                    'slug' => 'night-results-market-timings',
                    'excerpt' => 'Complete nightly timetable covering West Bengal Bazar, Sridevi Night, Madhur Night, Milan Night, Kalyan Night, Rajdhani Night, and Bengal Night.',
                    'content' => "All active markets operate on the official Night schedule:\n\n- Sridevi Night (07:00 PM – 08:00 PM)\n- Madhur Night (08:30 PM – 10:30 PM)\n- Milan Night (09:00 PM – 11:00 PM)\n- Kalyan Night (09:25 PM – 11:30 PM)\n- Rajdhani Night (09:30 PM – 11:45 PM)\n- West Bengal Bazar (10:00 PM – 12:10 AM)\n- Bengal Night (10:15 PM – 12:15 AM)\n\nUse the Live Result board or Search page to inspect every Night market result and historical chart instantly.",
                    'updated_at' => now(),
                ]);
        }

        if (Schema::hasTable('pages')) {
            DB::table('pages')
                ->where('slug', 'about-us')
                ->update([
                    'content' => "West Bengal Bazar is a dedicated live Night market results and numeric panel chart archive platform. Designed for clarity, speed, and mobile-first readability, it brings together the West Bengal Bazar Panel Chart, Jodi Charts, Live Result Center, Super Jodi Tips & Tricks, Golden Ank, Final Ank, Blog Guides, and 220/SP/DP/TP Pana reference tables.\n\nEvery chart entry is automatically verified and color-coded according to classic double (Full Red) and 5-difference cut (Half Red) rules, with instant live synchronization whenever results are published from our management console.",
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Intentional one-way cleanup of Day/Morning markets, Starline, and Weekly Fix data.
    }
};
