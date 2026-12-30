<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('markets')) {
            return;
        }

        $orderMap = [
            'west-bengal-bazar' => 1,
            'main-bazar' => 2,
            'sridevi-night' => 3,
            'madhur-night' => 4,
            'milan-night' => 5,
            'rajdhani-night' => 6,
            'kalyan-night' => 7,
            'bengal-night' => 8,
        ];

        foreach ($orderMap as $slug => $order) {
            DB::table('markets')->where('slug', $slug)->update(['sort_order' => $order]);
        }

        if (! DB::table('markets')->where('slug', 'main-bazar')->exists()) {
            $now = now();
            DB::table('markets')->insert([
                'name' => 'MAIN BAZAR',
                'slug' => 'main-bazar',
                'session_type' => 'night',
                'days_per_week' => 5,
                'open_time' => '09:35 PM',
                'close_time' => '12:05 AM',
                'open_patti' => '456',
                'jodi' => '5',
                'close_patti' => null,
                'live_status' => 'open_only',
                'final_ank' => '5',
                'is_highlighted' => true,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
                'last_result_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (Schema::hasTable('free_guessings')) {
            $guessOrders = [
                'WEST BENGAL BAZAR' => 1,
                'MAIN BAZAR' => 2,
                'SRIDEVI NIGHT' => 3,
                'MADHUR NIGHT' => 4,
                'MILAN NIGHT' => 5,
                'RAJDHANI NIGHT' => 6,
                'KALYAN NIGHT' => 7,
            ];

            foreach ($guessOrders as $name => $order) {
                DB::table('free_guessings')->where('market_name', $name)->update(['sort_order' => $order]);
            }

            if (! DB::table('free_guessings')->where('market_name', 'MAIN BAZAR')->exists()) {
                $now = now();
                DB::table('free_guessings')->insert([
                    'market_name' => 'MAIN BAZAR',
                    'ank_numbers' => '4 - 9 - 3 - 8',
                    'jodi_numbers' => '48, 43, 98, 93, 34, 39',
                    'patti_numbers' => '456, 490, 388',
                    'sort_order' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        //
    }
};
