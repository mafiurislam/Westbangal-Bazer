<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Market;
use App\Models\Page;
use App\Models\PanelEntry;
use App\Models\TipTrick;
use App\Models\User;
use App\Services\MainBazarSyncService;
use App\Services\MatkaResultService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WestBengalBazarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_portal_pages_and_reference_charts_render_night_markets_with_main_bazar_second(): void
    {
        $home = $this->get('/');
        $home->assertOk()
            ->assertSee('West Bengal Bazar')
            ->assertSee("Today's Result", false)
            ->assertSee('1st Turn')
            ->assertSee('Running Turn')
            ->assertSee('SUPER JODI')
            ->assertSee('LIVE RESULT')
            ->assertSee('JODI RECORDS CHARTS')
            ->assertSee('PANEL RECORDS CHARTS')
            ->assertSee('MATKA TIPS')
            ->assertSee('MAIN BAZAR')
            ->assertSee('456-52-679')
            ->assertSee('SRIDEVI NIGHT')
            ->assertDontSee('WEST BENGAL DAY')
            ->assertDontSee('WEST BENGAL STARLINE')
            ->assertDontSee('BENGAL 36 BAZAR')
            ->assertDontSee('KALYAN / কল্যাণ')
            ->assertDontSee('WEST BENGAL BAZAR / পশ্চিমবঙ্গ বাজার')
            ->assertDontSee('Day &amp; Night', false)
            ->assertDontSee('☀️ Day')
            ->assertDontSee('🌅 Morning')
            ->assertDontSee('/admin/login');

        $html = $home->getContent();
        $wbPos = strpos($html, '<h3 class="kc-market-title">WEST BENGAL BAZAR</h3>');
        $mbPos = strpos($html, '<h3 class="kc-market-title">MAIN BAZAR</h3>');
        $this->assertNotFalse($wbPos);
        $this->assertNotFalse($mbPos);
        $this->assertTrue($wbPos < $mbPos, 'WEST BENGAL BAZAR must appear before MAIN BAZAR.');

        $wbChartPos = strpos($html, '<h2>WEST BENGAL BAZAR PANEL CHART (LATEST WEEKS)</h2>');
        $mbChartPos = strpos($html, '<h2>MAIN BAZAR PANEL CHART</h2>');
        $this->assertNotFalse($wbChartPos);
        $this->assertNotFalse($mbChartPos);
        $this->assertTrue($wbChartPos < $mbChartPos, 'WEST BENGAL BAZAR panel chart must appear before MAIN BAZAR panel chart.');

        $this->get('/panel-chart-record/west-bengal-day')->assertNotFound();
        $this->get('/jodi-chart-record/west-bengal-day')->assertNotFound();
        $this->get('/api/live-result/west-bengal-day')->assertNotFound();

        $this->get('/admin/login')->assertOk()
            ->assertDontSee('admin12345')
            ->assertDontSee('admin123');

        $this->get('/panel-chart-record/west-bengal-bazar')->assertOk()
            ->assertSee('WEST BENGAL BAZAR PANEL CHART')
            ->assertSee('189-84-130')
            ->assertSee('Go to Bottom')
            ->assertSee('Go to Top');

        $this->get('/panel-chart-record/main-bazar')->assertOk()
            ->assertSee('MAIN BAZAR PANEL CHART')
            ->assertSee('456-52-679');

        $this->get('/jodi-chart-record/west-bengal-bazar')->assertOk()
            ->assertSee('WEST BENGAL BAZAR JODI CHART');

        $this->get('/jodi-chart-record/main-bazar')->assertOk()
            ->assertSee('MAIN BAZAR JODI CHART');

        $this->get('/panel-chart-record/sridevi-night')->assertOk()
            ->assertSee('SRIDEVI NIGHT PANEL CHART')
            ->assertSee('220-43-599');

        $this->get('/tips-and-tricks')->assertOk()
            ->assertSee('WEST BENGAL BAZAR TIPS & TRICKS');

        $this->get('/tips-and-tricks/west-bengal-bazar')->assertOk()
            ->assertSee('WEST BENGAL BAZAR TIPS & TRICKS')
            ->assertSee('1st Turn')
            ->assertSee('Running Turn')
            ->assertSee('SUPER JODI');

        $this->get('/tips-and-tricks/main-bazar')->assertOk()
            ->assertSee('MAIN BAZAR TIPS & TRICKS');

        $this->get('/220-pana-chart')->assertOk()->assertSee('220 PANA CHART (220 PANAS)');
        $this->get('/sp-pana-chart')->assertOk()->assertSee('SP PANA CHART (120 PANAS)');
        $this->get('/dp-pana-chart')->assertOk()->assertSee('DP PANA CHART (90 PANAS)');
        $this->get('/tp-pana-chart')->assertOk()->assertSee('TP PANA CHART (10 PANAS)');
        $this->get('/jodi-family-chart')->assertOk()->assertSee('JODI FAMILY CHART')->assertSee('Full Red (Double Jodi)');
        $this->get('/final-ank')->assertOk()->assertSee('FINAL ANK TODAY')->assertSee('GOLDEN ANK 2×2 CHART')->assertSee('LAST PASSING RECORD');

        $this->get('/main-bazar-panel-chart.php')->assertRedirect('/panel-chart-record/main-bazar');
        $this->get('/main-bazar-chart.php')->assertRedirect('/jodi-chart-record/main-bazar');
        $this->get('/main-bazar-tipstricks.php')->assertRedirect('/tips-and-tricks/main-bazar');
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
        $this->get('/api/live-result/main-bazar')->assertOk()
            ->assertJsonPath('formatted_result', '456-52-679')
            ->assertJsonPath('name', 'MAIN BAZAR');
        $this->get('/api/live-results')->assertOk()->assertJsonStructure(['server_time', 'markets']);
    }

    public function test_main_bazar_live_sync_parses_and_updates_from_kalyanchart_html(): void
    {
        $sampleHtml = <<<'HTML'
<!DOCTYPE html>
<html>
<body>
<div class="rslt-back">
    <h3 class="info-title heading_2">MAIN BAZAR</h3>
    <p class="description">789-41-380</p>
</div>
<div id="jodi_chart_block">
    <h3 class="date_class new_back">31/12/2026</h3>
    <table class="table_css center_table">
        <tbody>
            <tr><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr>
            <tr>
                <td style="background-color: Yellow" class="td_new">41</td>
                <td style="background-color: white" class="td_new">**</td>
                <td style="background-color: #FF9999" class="td_new">14</td>
                <td style="background-color: #99CCFF" class="td_new">69</td>
                <td style="background-color: red" class="td_new">65</td>
                <td style="background-color: white" class="td_new">**</td>
            </tr>
        </tbody>
    </table>
    <table class="table_css center_table">
        <tbody>
            <tr><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr>
            <tr>
                <td style="background-color: Yellow" class="td_new">96</td>
                <td style="background-color: white" class="td_new">**</td>
                <td style="background-color: white" class="td_new">**</td>
                <td style="background-color: white" class="td_new">??</td>
                <td style="background-color: white" class="td_new">**</td>
                <td style="background-color: white" class="td_new">**</td>
            </tr>
        </tbody>
    </table>
    <div class="super_border">
        <h2 class="mtop20">41-14-46-64-91-19-96-69<hr> SUPER CHANCE</h2>
    </div>
</div>
<table class="RECORD">
    <tbody>
        <tr><th>Date</th><th colspan="3">MON</th><th colspan="3">TUE</th><th colspan="3">WEB</th><th colspan="3">THU</th><th colspan="3">FRI</th></tr>
        <tr>
            <td>28/12/26<br>to<br>02/01/27</td>
            <td><span>3<br>8<br>8</span></td><td><span>93</span></td><td><span>2<br>5<br>6</span></td>
            <td><span>4<br>5<br>6</span></td><td><span>53</span></td><td><span>4<br>9<br>0</span></td>
            <td><span>7<br>8<br>9</span></td><td><span>41</span></td><td><span>3<br>8<br>0</span></td>
        </tr>
    </tbody>
</table>
</body>
</html>
HTML;

        Http::fake([
            MainBazarSyncService::SOURCE_URL => Http::response($sampleHtml, 200),
        ]);

        $synced = app(MainBazarSyncService::class)->sync(false);
        $this->assertTrue($synced);

        // Run a second fullHistory sync to ensure date-cast upserts never fail with unique constraint errors
        $syncedFullAgain = app(MainBazarSyncService::class)->sync(true);
        $this->assertTrue($syncedFullAgain);

        $mainBazar = Market::query()->where('slug', 'main-bazar')->firstOrFail();
        $this->assertSame('789-41-380', $mainBazar->formatted_result);
        $this->assertSame('1', $mainBazar->final_ank);

        $this->get('/')->assertOk()
            ->assertSee('789-41-380')
            ->assertSee('41-14-46-64-91-19-96-69')
            ->assertSee('kc-cell-red');
        $this->get('/panel-chart-record/main-bazar')->assertOk()->assertSee('789-41-380');
        $this->get('/api/live-result/main-bazar')->assertOk()->assertJsonPath('formatted_result', '789-41-380');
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

    public function test_admin_night_publish_and_full_crud_sync(): void
    {
        $admin = User::query()->where('email', 'admin@westbengalbazar.local')->firstOrFail();
        $nightMarket = Market::query()->where('slug', 'west-bengal-bazar')->firstOrFail();
        $srideviNight = Market::query()->where('slug', 'sridevi-night')->firstOrFail();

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
            'market_id' => $srideviNight->id,
            'entry_date' => '2026-12-26',
            'open_patti' => '156',
            'close_patti' => '237',
            'color_mode' => 'auto',
            'mark_live' => '1',
        ])->assertRedirect();

        $this->assertSame('145-05-258', $nightMarket->fresh()->formatted_result);
        $this->assertSame('156-22-237', $srideviNight->fresh()->formatted_result);

        $this->get('/panel-chart-record/west-bengal-bazar')->assertOk()->assertSee('145-05-258');
        $this->get('/panel-chart-record/sridevi-night')->assertOk()->assertSee('156-22-237');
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
        $this->actingAs($admin)->get('/admin/result-widgets')->assertOk()
            ->assertSee('Golden Ank')
            ->assertDontSee('WEST BENGAL STARLINE')
            ->assertDontSee('Weekly Fix Table');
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
        $this->actingAs($admin)->get('/admin/markets')->assertOk()->assertSee('WEST BENGAL BAZAR')->assertDontSee('WEST BENGAL DAY');
        $this->actingAs($admin)->get('/admin/settings')->assertOk()->assertSee('Customize Website Identity')->assertSee('Admin Users Manager');
        $this->actingAs($admin)->get('/admin/pages')->assertOk()->assertSee('Editable Info Pages');

        // Panel entry delete CRUD
        $entry = PanelEntry::query()->firstOrFail();
        $this->actingAs($admin)->delete('/admin/panel-editor/entry/'.$entry->id)->assertRedirect();
        $this->assertNull(PanelEntry::query()->find($entry->id));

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
            ->assertSee('Free Guessing Daily Cards')
            ->assertDontSee('Starline &amp; 36 Bazar Outcomes', false)
            ->assertDontSee('Weekly Fix Open-Close Tables');

        $this->actingAs($admin)->get('/admin/panel-editor')->assertOk()
            ->assertSee('wb-pagination')
            ->assertDontSee('w-5 h-5');

        $this->actingAs($admin)->get('/admin/tips')->assertOk()
            ->assertDontSee('w-5 h-5');
    }
}
