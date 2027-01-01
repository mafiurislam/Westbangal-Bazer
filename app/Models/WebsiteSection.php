<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSection extends Model
{
    public const DEFAULTS = [
        ['key' => 'hero_banner', 'name' => 'Top Hero Banner & Logo Header Box', 'section_type' => 'system', 'subtitle' => 'Hero title, subtitle, quick buttons & Golden Ank badge', 'theme_color' => 'blue', 'sort_order' => 1],
        ['key' => 'autolive_bar', 'name' => 'Auto-Live Sync Countdown Bar', 'section_type' => 'system', 'subtitle' => 'Server time & live refresh countdown strip', 'theme_color' => 'emerald', 'sort_order' => 2],
        ['key' => 'primary_result_box', 'name' => 'West Bengal Bazar Today Result & Lion Roar', 'section_type' => 'system', 'subtitle' => 'Yellow result box with 10 PM Left / 12 AM Right Lion Roar', 'theme_color' => 'gold', 'sort_order' => 3],
        ['key' => 'primary_tips_card', 'name' => 'West Bengal Bazar Tips & Super Jodi', 'section_type' => 'system', 'subtitle' => 'Black 1st Turn, Running Turn & Super Jodi box', 'theme_color' => 'pink', 'sort_order' => 4],
        ['key' => 'main_bazar_result_box', 'name' => 'Main Bazar Today Result (Auto-Synced)', 'section_type' => 'system', 'subtitle' => 'Live yellow Main Bazar result synced from kalyanchart.co.in', 'theme_color' => 'gold', 'sort_order' => 5],
        ['key' => 'main_bazar_tips_card', 'name' => 'Main Bazar Tips & Super Jodi (Auto-Synced)', 'section_type' => 'system', 'subtitle' => 'Live black Main Bazar Super Jodi & turn grid', 'theme_color' => 'pink', 'sort_order' => 6],
        ['key' => 'today_lucky_number', 'name' => 'Today Lucky Number (Golden Ank & Final Ank)', 'section_type' => 'system', 'subtitle' => 'Golden Ank & Final Ank ticker box', 'theme_color' => 'gold', 'sort_order' => 7],
        ['key' => 'live_result_board', 'name' => 'Live Result Featured Night Board', 'section_type' => 'system', 'subtitle' => 'Featured live night market cards with quick Refresh', 'theme_color' => 'blue', 'sort_order' => 8],
        ['key' => 'market_grid', 'name' => 'Night Markets Search & Full Grid', 'section_type' => 'system', 'subtitle' => 'World Me Sabse Fast Night Result cards & search bar', 'theme_color' => 'emerald', 'sort_order' => 9],
        ['key' => 'primary_panel_chart', 'name' => 'West Bengal Bazar Panel Chart (Latest Weeks)', 'section_type' => 'system', 'subtitle' => 'Framed white/pink recent panel chart preview', 'theme_color' => 'black', 'sort_order' => 10],
        ['key' => 'main_bazar_panel_chart', 'name' => 'Main Bazar Full Panel Chart & Bottom Card', 'section_type' => 'system', 'subtitle' => 'Complete live-synced Main Bazar panel chart archive', 'theme_color' => 'black', 'sort_order' => 11],
        ['key' => 'free_guessing', 'name' => 'Free Guessing Daily Cards', 'section_type' => 'system', 'subtitle' => 'Daily Open-to-Close fix Ank, Jodi & Patti guessing cards', 'theme_color' => 'pink', 'sort_order' => 12],
        ['key' => 'aaj_kya_pass', 'name' => 'Aaj Kya Pass Hua Passing Record', 'section_type' => 'system', 'subtitle' => 'Daily passing result summary box', 'theme_color' => 'emerald', 'sort_order' => 13],
        ['key' => 'directory_boxes', 'name' => 'Jodi, Panel & Matka Tips Directory Boxes', 'section_type' => 'system', 'subtitle' => 'Bottom 3 yellow-pill navigation directories', 'theme_color' => 'black', 'sort_order' => 14],
        ['key' => 'seo_intro_box', 'name' => 'Website Result Updates & Info Box', 'section_type' => 'system', 'subtitle' => 'Bottom portal info & SEO summary section', 'theme_color' => 'blue', 'sort_order' => 15],
    ];

    protected $fillable = [
        'key',
        'name',
        'section_type',
        'subtitle',
        'content',
        'theme_color',
        'is_enabled',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function seedDefaults(): void
    {
        foreach (self::DEFAULTS as $item) {
            self::query()->firstOrCreate(
                ['key' => $item['key']],
                array_merge($item, ['is_enabled' => true])
            );
        }
    }
}
