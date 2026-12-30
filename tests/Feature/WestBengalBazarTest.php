<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Market;
use App\Models\Page;
use App\Models\PanelEntry;
use App\Models\TipTrick;
use App\Models\User;
use App\Models\WeeklyFixRow;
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

    public function test_all_portal_pages_and_reference_charts_render_without_main_bazar(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('West Bengal Bazar')
            ->assertSee("Today's Result", false)
            ->assertSee('1st Turn')
            ->assertSee('Running Turn')
            ->assertSee('SUPER JODI')
            ->assertSee('LIVE RESULT')
            ->assertSee('JODI RECORDS CHARTS')
            ->assertSee('PANEL RECORDS CHARTS')
            ->assertSee('MATKA TIPS')
            ->assertDontSee('MAIN BAZAR')
            ->assertDontSee('Main Bazar')
            ->assertDontSee('/admin/login');

        $this->get('/admin/login')->assertOk()
            ->assertDontSee('admin12345')
            ->assertDontSee('admin123');

        $this->get('/panel-chart-record/west-bengal-bazar')->assertOk()
            ->assertSee('WEST BENGAL BAZAR PANEL CHART')
            ->assertSee('189-84-130')
            ->assertSee('Go to Bottom')
            ->assertSee('Go to Top')
            ->assertDontSee('MAIN BAZAR');

        $this->get('/jodi-chart-record/west-bengal-bazar')->assertOk()
            ->assertSee('WEST BENGAL BAZAR JODI CHART')
            ->assertDontSee('MAIN BAZAR');

        $this->get('/panel-chart-record/sridevi-night')->assertOk()
            ->assertSee('SRIDEVI NIGHT PANEL CHART')
            ->assertSee('220-43-599');

        $this->get('/tips-and-tricks/west-bengal-bazar')->assertOk()
            ->assertSee('WEST BENGAL BAZAR TIPS & TRICKS')
            ->assertSee('1st Turn')
            ->assertSee('Running Turn')
            ->assertSee('SUPER JODI')
            ->assertDontSee('MAIN BAZAR');

        $this->get('/220-pana-chart')->assertOk()->assertSee('220 PANA CHART (220 PANAS)');
        $this->get('/sp-pana-chart')->assertOk()->assertSee('SP PANA CHART (120 PANAS)');
        $this->get('/dp-pana-chart')->assertOk()->assertSee('DP PANA CHART (90 PANAS)');
        $this->get('/tp-pana-chart')->assertOk()->assertSee('TP PANA CHART (10 PANAS)');
        $this->get('/jodi-family-chart')->assertOk()->assertSee('JODI FAMILY CHART')->assertSee('Full Red (Double Jodi)');
        $this->get('/final-ank')->assertOk()->assertSee('FINAL ANK TODAY')->assertSee('GOLDEN ANK 2×2 CHART')->assertSee('LAST PASSING RECORD');

        $this->get('/main-bazar-panel-chart.php')->assertRedirect('/panel-chart-record/west-bengal-bazar');
        $this->get('/main-bazar-chart.php')->assertRedirect('/jodi-chart-record/west-bengal-bazar');
        $this->get('/main-bazar-tipstricks.php')->assertRedirect('/tips-and-tricks/west-bengal-bazar');
        $this->get('/kalyan-final-ank.php')->assertRedirect('/final-ank');
        $this->get('/results')->assertRedirect('/');

        $this->get('/search?q=189&session=night')->assertOk()->assertSee('WEST BENGAL BAZAR')->assertSee('189-84-130');
        $this->get('/blog')->assertOk()->assertSee('How West Bengal Bazar Open, Jodi & Close Patti Results Are Calculated');

        $post = BlogPost::query()->firstOrFail();
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee($post->title);

        $this->get('/page/about-us')->assertOk()->assertSee('About West Bengal Bazar');
        $this->get('/contact')->assertOk()->assertSee('CONTACT US');

        $this->get('/api/live-result/west-bengal-bazar')->assertOk()
            ->assertJsonPath('formatted_result', '189-84-130')
            ->assertJsonStructure(['slug', 'name', 'formatted_result', 'final_ank', 'updated_at', 'server_time']);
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

    public function test_admin_day_and_night_publish_and_full_crud_sync(): void
    {
        $admin = User::query()->where('email', 'admin@westbengalbazar.local')->firstOrFail();
        $nightMarket = Market::query()->where('slug', 'west-bengal-bazar')->firstOrFail();
        $dayMarket = Market::query()->where('slug', 'west-bengal-day')->firstOrFail();

        $this->get('/admin')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'username' => 'admin123',
            'password' => 'admin123',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk()->assertSee('All-in-One Website &amp; Results Management Dashboard', false);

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
        $this->get('/api/live-result/west-bengal-bazar')->assertOk()->assertJsonPath('formatted_result', '145-05-258');

        // Tips CRUD
        $this->actingAs($admin)->get('/admin/tips')->assertOk()->assertSee('1st Turn');
        $this->actingAs($admin)->post('/admin/tips', [
            'market_id' => $nightMarket->id,
            'tip_date' => '2026-12-28',
            'super_jodi' => '12-21-67-76',
            'note_badge' => 'FIXX DHAMAKA',
            'first_rows' => [['12', '23', '34', '45', '56', '67']],
            'first_colors' => [['yellow', 'white', 'pink', 'blue', 'white', 'white']],
            'run_rows' => [['78', '89', '90', '01', '14', '??']],
            'run_colors' => [['white', 'yellow', 'white', 'pink', 'blue', 'yellow']],
        ])->assertRedirect();
        $this->assertTrue(TipTrick::query()->where('super_jodi', '12-21-67-76')->exists());

        // Golden Ank & Result Widgets CRUD
        $this->actingAs($admin)->get('/admin/result-widgets')->assertOk()->assertSee('Golden Ank')->assertSee('WEST BENGAL STARLINE');
        $this->actingAs($admin)->post('/admin/result-widgets/golden-ank', [
            'golden_ank' => '1 - 2 - 3 - 4',
            'final_ank_ticker' => 'WEST BENGAL BAZAR - 9',
            'ank' => ['1', '2', '3', '4'],
            'top_l' => ['128', '129', '120', '130'],
            'top_r' => ['137', '147', '139', '149'],
            'bot_l' => ['146', '156', '148', '158'],
            'bot_r' => ['236', '237', '247', '239'],
            'jodi' => ['16-61', '27-72', '38-83', '49-94'],
        ])->assertRedirect();
        $this->get('/final-ank')->assertOk()->assertSee('1 - 2 - 3 - 4');

        $this->actingAs($admin)->get('/admin/blog')->assertOk()->assertSee('Published Articles');
        $this->actingAs($admin)->get('/admin/markets')->assertOk()->assertSee('WEST BENGAL BAZAR');
        $this->actingAs($admin)->get('/admin/settings')->assertOk()->assertSee('Customize Website Identity')->assertSee('Admin Users Manager');
        $this->actingAs($admin)->get('/admin/pages')->assertOk()->assertSee('Editable Info Pages');

        // Panel entry delete CRUD
        $entry = PanelEntry::query()->firstOrFail();
        $this->actingAs($admin)->delete('/admin/panel-editor/entry/'.$entry->id)->assertRedirect();
        $this->assertNull(PanelEntry::query()->find($entry->id));

        // Weekly Fix create + delete CRUD
        $this->actingAs($admin)->post('/admin/result-widgets/fix', [
            'board_title' => 'TEST BOARD',
            'day_label' => 'Sun / রবি',
            'ank' => ['1', '2', '3', '4'],
            'pana' => ['137', '240', '189', '359'],
            'jodi' => ['16', '27', '38', '49'],
        ])->assertRedirect();
        $fixRow = WeeklyFixRow::query()->where('board_title', 'TEST BOARD')->firstOrFail();
        $this->actingAs($admin)->delete('/admin/result-widgets/fix/'.$fixRow->id)->assertRedirect();
        $this->assertNull(WeeklyFixRow::query()->find($fixRow->id));

        // Static Page create + delete CRUD
        $this->actingAs($admin)->post('/admin/pages', [
            'title' => 'Rules Guide',
            'slug' => 'rules-guide',
            'content' => 'Market chart rules content.',
        ])->assertRedirect();
        $createdPage = Page::query()->where('slug', 'rules-guide')->firstOrFail();
        $this->get('/page/rules-guide')->assertOk()->assertSee('Rules Guide');
        $this->actingAs($admin)->delete('/admin/pages/'.$createdPage->id)->assertRedirect();
        $this->assertNull(Page::query()->find($createdPage->id));

        // Admin User create + update + delete CRUD
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Staff Moderator',
            'username' => 'staff01',
            'email' => 'staff01@westbengalbazar.local',
            'password' => 'staff123',
        ])->assertRedirect();
        $staff = User::query()->where('username', 'staff01')->firstOrFail();
        $this->actingAs($admin)->put('/admin/users/'.$staff->id, [
            'name' => 'Staff Updated',
            'username' => 'staff02',
            'email' => 'staff01@westbengalbazar.local',
            'password' => '',
        ])->assertRedirect();
        $this->assertSame('staff02', $staff->fresh()->username);
        $this->actingAs($admin)->delete('/admin/users/'.$staff->id)->assertRedirect();
        $this->assertNull(User::query()->find($staff->id));

        // Live Refresh Engine, Schedule & Unified Dashboard Verification
        $this->actingAs($admin)->post('/admin/refresh-config', [
            'auto_live_enabled' => '1',
            'auto_live_interval' => 15,
            'primary_market_slug' => 'west-bengal-bazar',
            'golden_ank' => '2 - 5 - 7 - 9',
            'final_ank_ticker' => 'WEST BENGAL BAZAR - 9',
            'ticker_notice' => 'LIVE SYNC TEST',
            'aaj_kya_pass' => 'WEST BENGAL BAZAR => 145-05-258 Pass!',
        ])->assertRedirect();

        $this->actingAs($admin)->post('/admin/force-sync-now')->assertRedirect();

        $this->get('/api/live-results')->assertOk()
            ->assertJsonPath('auto_live_enabled', true)
            ->assertJsonPath('auto_live_interval', 15);

        $this->get('/')->assertOk()
            ->assertSee('data-autolive-interval="15"', false)
            ->assertSee('2 - 5 - 7 - 9');

        $this->actingAs($admin)->get('/admin')->assertOk()
            ->assertSee('Live Refresh Engine')
            ->assertSee('All Markets Live Results')
            ->assertSee('Starline &amp; 36 Bazar Outcomes', false)
            ->assertSee('Free Guessing Daily Cards')
            ->assertSee('Weekly Fix Open-Close Tables');

        $this->actingAs($admin)->get('/admin/panel-editor')->assertOk()
            ->assertSee('wb-pagination')
            ->assertDontSee('w-5 h-5');

        $this->actingAs($admin)->get('/admin/tips')->assertOk()
            ->assertDontSee('w-5 h-5');
    }
}
