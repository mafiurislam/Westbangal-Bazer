<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Market;
use App\Models\User;
use App\Services\MatkaResultService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WestBengalBazarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_bossdp_streamlined_pages_render_without_main_bazar(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('West Bengal Bazar')
            ->assertSee('LIVE RESULT')
            ->assertSee('WORLD ME SABSE FAST WEST BENGAL BAZAR RESULT')
            ->assertSee('WEST BENGAL STARLINE')
            ->assertSee('FREE GUESSING DAILY')
            ->assertSee('AAJ KYA PASS HUA')
            ->assertSee('WEST BENGAL BAZAR / পশ্চিমবঙ্গ বাজার')
            ->assertDontSee('MAIN BAZAR')
            ->assertDontSee('Main Bazar')
            ->assertDontSee('/admin/login')
            ->assertDontSee('Admin Dashboard');

        $this->get('/admin/login')->assertOk()
            ->assertDontSee('admin12345')
            ->assertDontSee('admin123')
            ->assertDontSee('Admin@123');

        $this->get('/panel-chart-record/west-bengal-bazar')->assertOk()
            ->assertSee('WEST BENGAL BAZAR PANEL CHART')
            ->assertSee('189-84-130')
            ->assertDontSee('MAIN BAZAR');

        $this->get('/jodi-chart-record/west-bengal-bazar')->assertOk()
            ->assertSee('WEST BENGAL BAZAR JODI CHART')
            ->assertDontSee('MAIN BAZAR');

        $this->get('/main-bazar-panel-chart.php')->assertRedirect('/panel-chart-record/west-bengal-bazar');
        $this->get('/results')->assertRedirect('/');
        $this->get('/search?q=189&session=night')->assertOk()->assertSee('WEST BENGAL BAZAR')->assertSee('189-84-130');
        $this->get('/blog')->assertOk()->assertSee('How West Bengal Bazar Open, Jodi & Close Patti Results Are Calculated');

        $post = BlogPost::query()->firstOrFail();
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee($post->title);

        $this->get('/page/about-us')->assertOk()->assertSee('About West Bengal Bazar');
        $this->get('/contact')->assertOk()->assertSee('CONTACT US');
        $this->get('/api/live-result/west-bengal-bazar')->assertOk()->assertJsonPath('formatted_result', '189-84-130');
        $this->get('/api/live-results')->assertOk()->assertJsonStructure(['server_time', 'markets']);
    }

    public function test_matka_formula_and_red_color_rules(): void
    {
        $this->assertSame('8', MatkaResultService::calculateAnk('189'));
        $this->assertSame('4', MatkaResultService::calculateAnk('130'));
        $this->assertSame('84', MatkaResultService::calculateJodi('189', '130'));

        $this->assertFalse(MatkaResultService::isRedJodi('84'));
        $this->assertTrue(MatkaResultService::isRedJodi('11'));
        $this->assertTrue(MatkaResultService::isRedJodi('66'));
        $this->assertTrue(MatkaResultService::isRedJodi('05'));
        $this->assertTrue(MatkaResultService::isRedJodi('61'));
        $this->assertTrue(MatkaResultService::isRedJodi('**'));
    }

    public function test_admin_day_and_night_publish_syncs_all_views(): void
    {
        $admin = User::query()->where('email', 'admin@westbengalbazar.local')->firstOrFail();
        $nightMarket = Market::query()->where('slug', 'west-bengal-bazar')->firstOrFail();
        $dayMarket = Market::query()->where('slug', 'west-bengal-day')->firstOrFail();

        $this->get('/admin')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect('/admin');

        $this->actingAs($admin)->post('/admin/publish-result', [
            'market_id' => $nightMarket->id,
            'entry_date' => '2026-12-25',
            'open_patti' => '145',
            'close_patti' => '258',
            'color_mode' => 'auto',
            'mark_live' => '1',
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/publish-result', [
            'market_id' => $dayMarket->id,
            'entry_date' => '2026-12-26',
            'open_patti' => '156',
            'close_patti' => '237',
            'color_mode' => 'auto',
            'mark_live' => '1',
        ])->assertRedirect();

        $this->assertSame('145-05-258', $nightMarket->fresh()->formatted_result);
        $this->assertSame('156-22-237', $dayMarket->fresh()->formatted_result);

        $this->get('/panel-chart-record/west-bengal-bazar')->assertOk()->assertSee('145-05-258');
        $this->get('/panel-chart-record/west-bengal-day')->assertOk()->assertSee('156-22-237');
        $this->get('/')->assertOk()->assertSee('145-05-258')->assertSee('156-22-237');

        $this->actingAs($admin)->get('/admin/result-widgets')->assertOk()->assertSee('WEST BENGAL STARLINE')->assertSee('Weekly Fix Table');
        $this->actingAs($admin)->get('/admin/blog')->assertOk()->assertSee('Published Articles');
    }
}
