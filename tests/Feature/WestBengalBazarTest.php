<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Market;
use App\Models\Page;
use App\Models\PanelEntry;
use App\Models\TipTrick;
use App\Models\User;
use App\Models\WebsiteSection;
use App\Services\KalyanChartSyncService;
use App\Services\MainBazarSyncService;
use App\Services\MatkaResultService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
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

        $this->get('/admin')->assertOk()->assertSee('West Bengal Bazar — Control Dashboard');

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

        Http::fake([
            'https://www.kalyanchart.co.in/*' => Http::response('<html><body>OK</body></html>', 200),
        ]);

        $this->actingAs($admin)->post('/admin/force-sync-now')->assertRedirect();

        $this->get('/api/live-results')->assertOk()
            ->assertJsonPath('auto_live_enabled', true)
            ->assertJsonPath('auto_live_interval', 15);

        $this->get('/')->assertOk()
            ->assertSee('data-autolive-interval="15"', false)
            ->assertSee('2 - 5 - 7 - 9');

        $this->actingAs($admin)->get('/admin')->assertOk()
            ->assertSee('Live Refresh Engine')
            ->assertSee('Section 1: West Bengal Bazar Today Result')
            ->assertSee('Section 2: West Bengal Bazar Super Jodi')
            ->assertSee('Section 3: West Bengal Bazar Panel')
            ->assertSee('Website Sections')
            ->assertSee('WB Bazar Today Result')
            ->assertSee('WB Bazar Super Jodi')
            ->assertSee('Sections On/Off &amp; Custom', false)
            ->assertSee('Blog Articles')
            ->assertSee('Pages &amp; Messages', false);

        $this->actingAs($admin)->get('/admin/panel-editor')->assertOk()
            ->assertSee('wb-pagination')
            ->assertDontSee('w-5 h-5');

        $this->actingAs($admin)->get('/admin/tips')->assertOk()
            ->assertDontSee('w-5 h-5');
    }

    public function test_all_directory_charts_and_kalyanchart_routes_work_and_sync(): void
    {
        $home = $this->get('/');
        $home->assertOk()
            ->assertSee('SRIDEVI Chart')
            ->assertSee('MILAN DAY Chart')
            ->assertSee('RAJDHANI DAY Chart')
            ->assertSee('KALYAN Chart')
            ->assertSee('SRIDEVI Panel Chart')
            ->assertSee('KALYAN Panel Chart')
            ->assertSee('220 Pana Chart')
            ->assertSee('Final Ank')
            ->assertDontSee('WEST BENGAL DAY');

        $directorySlugs = [
            'west-bengal-bazar',
            'main-bazar',
            'sridevi',
            'milan-day',
            'rajdhani-day',
            'kalyan',
            'sridevi-night',
            'milan-night',
            'rajdhani-night',
            'kalyan-night',
        ];

        foreach ($directorySlugs as $slug) {
            $this->get('/panel-chart-record/'.$slug)->assertOk();
            $this->get('/jodi-chart-record/'.$slug)->assertOk();
            $this->get('/tips-and-tricks/'.$slug)->assertOk();
            $this->get('/api/live-result/'.$slug)->assertOk()->assertJsonPath('slug', $slug);
        }

        // Legacy .php redirects matching kalyanchart.co.in URLs
        foreach (array_keys(KalyanChartSyncService::MARKETS) as $kcSlug) {
            $this->get('/'.$kcSlug.'-panel-chart.php')->assertRedirect('/panel-chart-record/'.$kcSlug);
            $this->get('/'.$kcSlug.'-chart.php')->assertRedirect('/jodi-chart-record/'.$kcSlug);
            $this->get('/'.$kcSlug.'-tipstricks.php')->assertRedirect('/tips-and-tricks/'.$kcSlug);
        }

        // West Bengal Day must stay completely removed
        $this->get('/panel-chart-record/west-bengal-day')->assertNotFound();
        $this->get('/jodi-chart-record/west-bengal-day')->assertNotFound();
    }

    public function test_kalyan_chart_sync_service_parses_multi_day_charts_and_final_ank(): void
    {
        $srideviHtml = <<<'HTML'
<!DOCTYPE html>
<html>
<body>
    <div class="rslt-back">
        <span class="rslt-menu-span">SRIDEVI</span>
        <p class="description">128-14-356</p>
    </div>
    <div id="jodi_chart_block">
        <div>
            <h3 class="date_class">31/12/2026</h3>
            <table>
                <tr><td style="background-color: #ff9999;">14</td><td>22</td><td>33</td><td>44</td><td>55</td><td>66</td></tr>
            </table>
            <table>
                <tr><td style="background-color: yellow;">41</td><td>12</td><td>23</td><td>34</td><td>45</td><td>56</td></tr>
            </table>
            <div class="super_border">
                <h2 class="mtop20">14-41-69-96<hr>SUPER CHANCE</h2>
            </div>
        </div>
    </div>
    <table class="RECORD">
        <thead><tr><th>Date</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th></tr></thead>
        <tbody>
            <tr>
                <td>30/12/2024<br>to<br>5/1/2025</td>
                <td>1<br>2<br>3</td><td style="color: red;">66</td><td>4<br>5<br>7</td>
                <td>2<br>3<br>4</td><td>91</td><td>1<br>4<br>6</td>
                <td>*</td><td>*</td><td>*</td>
                <td>3<br>4<br>5</td><td>27</td><td>2<br>5<br>0</td>
                <td>1<br>5<br>8</td><td>40</td><td>1<br>3<br>6</td>
                <td>2<br>4<br>9</td><td>55</td><td>3<br>5<br>7</td>
                <td>1<br>1<br>9</td><td style="color: red;">11</td><td>2<br>9<br>0</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
HTML;

        $finalAnkHtml = <<<'HTML'
<!DOCTYPE html>
<html>
<body>
    <div>Result Menu</div>
    <div class="section-divider">K-7,M-4</div>
    <div class="all">
        <div class="pb-1">
            <div class="texthead">SRIDEVI</div>
            <div class="number">128-14-356</div>
            <div class="number">2</div>
        </div>
        <div class="pb-1">
            <div class="texthead">MAIN BAZAR</div>
            <div class="number">456-52-679</div>
            <div class="number">9</div>
        </div>
        <div class="pb-1">
            <div class="texthead">KALYAN</div>
            <div class="number">138-27-359</div>
            <div class="number">7</div>
        </div>
    </div>
    <div class="golden-wrap">
        <table class="io4">
            <tr><td><table>
                <tr><td>178</td><td rowspan="2">6</td><td>268</td></tr>
                <tr><td>790</td><td>330</td></tr>
                <tr><td colspan="2">KALYAN</td><td>62-26</td></tr>
            </table></td></tr>
        </table>
    </div>
    <div class="passing-wrap">
        <div class="fa-item">SRIDEVI OPEN 1 PASS :: MAIN BAZAR JODI 52 PASS</div>
    </div>
</body>
</html>
HTML;

        Http::fake([
            'https://www.kalyanchart.co.in/sridevi-panel-chart.php' => Http::response($srideviHtml, 200),
            'https://www.kalyanchart.co.in/kalyan-final-ank.php' => Http::response($finalAnkHtml, 200),
        ]);

        /** @var KalyanChartSyncService $service */
        $service = app(KalyanChartSyncService::class);
        $this->assertTrue($service->syncMarket('sridevi', true));
        $this->assertTrue($service->syncFinalAnk());

        $sridevi = Market::query()->where('slug', 'sridevi')->firstOrFail();
        $this->assertSame('128-14-356', $sridevi->formatted_result);
        $this->assertSame('2', $sridevi->final_ank);
        $this->assertSame(7, $sridevi->days_per_week);

        $week = $sridevi->panelWeeks()->latest('week_start')->firstOrFail();
        $this->assertSame(7, $week->entries()->count());
        $sunEntry = $week->entries()->where('day_index', 7)->firstOrFail();
        $this->assertSame('11', $sunEntry->jodi);
        $this->assertSame('red', $sunEntry->resolved_color);
        $this->assertTrue($sunEntry->is_live);

        $this->get('/final-ank')->assertOk()
            ->assertSee('K-7,M-4')
            ->assertSee('SRIDEVI OPEN 1 PASS');

        // Future-year typo dates (e.g. 30/10/2206 from upstream archive) must be rejected cleanly
        $bogusTipHtml = <<<'HTML'
<!DOCTYPE html>
<html><body>
<div class="col-md-12"><div>
    <h3 class="date_class">30/10/2206</h3>
    <table><tr><td>12</td><td>22</td><td>33</td><td>44</td><td>55</td><td>66</td></tr></table>
    <table><tr><td>45</td><td>12</td><td>23</td><td>34</td><td>45</td><td>56</td></tr></table>
    <div class="super_border"><h2 class="mtop20">40-45-90-95<hr>DON'T MISS</h2></div>
</div></div>
</body></html>
HTML;
        $this->assertSame([], $service->parseTipsArchiveHtml($bogusTipHtml));
    }

    public function test_west_bengal_bazar_daily_auto_date_and_dedicated_admin_crud(): void
    {
        // Frontend West Bengal Bazar card automatically shows today's IST date
        $expectedDate = now('Asia/Kolkata')->format('d/m/Y');
        $this->get('/')->assertOk()->assertSee($expectedDate);

        $admin = User::query()->where('email', 'admin@westbengalbazar.local')->firstOrFail();
        $wb = Market::query()->where('slug', 'west-bengal-bazar')->firstOrFail();

        // Dedicated Today Result CRUD page + Clear/Reset
        $this->actingAs($admin)->get('/admin/today-result')->assertOk()
            ->assertSee('West Bengal Bazar Today Result')
            ->assertSee($wb->formatted_result);

        $this->actingAs($admin)->post('/admin/markets/'.$wb->id.'/reset')->assertRedirect();
        $this->assertSame('Loading...', $wb->fresh()->formatted_result);

        // Quick Super Jodi create & update without full turn matrices
        $this->actingAs($admin)->post('/admin/tips', [
            'market_id' => $wb->id,
            'tip_date' => '2027-01-01',
            'super_jodi' => '55-00-50-05',
            'note_badge' => 'DAILY SUPER JODI',
        ])->assertRedirect();

        $tip = TipTrick::query()->where('market_id', $wb->id)->where('super_jodi', '55-00-50-05')->firstOrFail();
        $this->get('/')->assertOk()->assertSee('55-00-50-05');

        $this->actingAs($admin)->put('/admin/tips/'.$tip->id, [
            'market_id' => $wb->id,
            'tip_date' => '2027-01-01',
            'super_jodi' => '11-66-16-61',
            'note_badge' => 'UPDATED JODI',
            'is_active' => '1',
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('11-66-16-61');

        $this->actingAs($admin)->get('/admin/tips?market=west-bengal-bazar')->assertOk()
            ->assertSee('West Bengal Bazar Super Jodi')
            ->assertSee('11-66-16-61');
    }

    public function test_west_bengal_bazar_yellow_box_renders_dual_side_lion_roar_reveal(): void
    {
        $this->travelTo(Carbon::create(2027, 1, 1, 18, 40, 0, 'Asia/Kolkata'));

        $home = $this->get('/');
        $home->assertOk()
            ->assertSee('images/lion-roar.webm')
            ->assertSee('wb-wave-strip')
            ->assertSee('wb-wave-track')
            ->assertDontSee('wb-slot-matrix')
            ->assertDontSee('wb-roar-phase-pills')
            ->assertDontSee('10:00 PM (Left Roar)')
            ->assertDontSee('12:00 AM (Right Roar)')
            ->assertSee('data-wb-roar-stage', false)
            ->assertSee('data-stage-mode="dual_both"', false)
            ->assertSee('data-initial-phase="both"', false)
            ->assertSee('data-has-close="1"', false)
            ->assertSee('data-open-patti="189"', false)
            ->assertSee('data-open-ank="8"', false)
            ->assertSee('data-close-patti="130"', false)
            ->assertSee('data-close-ank="4"', false)
            ->assertSee('data-dual-open-patti>189</span>', false)
            ->assertSee('wb-hero-eq', false)
            ->assertSee('data-dual-open-ank>8</span>', false)
            ->assertSee('data-dual-close-patti>130</span>', false)
            ->assertSee('data-dual-close-ank>4</span>', false)
            ->assertSee('wb-mouth-waves', false)
            ->assertSee('wb-mouth-arcs', false)
            ->assertSee('data-roar-sound-btn', false);

        // West Bengal Bazar Panel Chart yellow box must NOT render static kc-result-val or Updated date
        $this->get('/panel-chart-record/west-bengal-bazar')->assertOk()
            ->assertSee('data-wb-roar-stage', false)
            ->assertSee('10:00 PM - 12:00 AM')
            ->assertSee('Final Ank:')
            ->assertDontSee('Updated:')
            ->assertDontSee('<div class="kc-result-val"', false);

        // Window 1: 10:00 PM to 11:59 PM IST => ONLY Single Left Lion (10:00 PM Result) + Open wave strip
        $this->travelTo(Carbon::create(2027, 1, 1, 22, 30, 0, 'Asia/Kolkata'));
        $this->get('/')->assertOk()
            ->assertSee('data-stage-mode="single_left"', false)
            ->assertSee('data-initial-phase="left"', false)
            ->assertSee('10:00 PM LEFT ROAR RESULT')
            ->assertSee('<span class="wb-wave-row-1" data-wave-patti>189</span>', false)
            ->assertDontSee('<span class="wb-wave-row-1" data-wave-patti>130</span>', false);

        // Window 2: 12:00 AM onwards (00:30 AM IST) => BOTH Left (189 8) & Right (4 130) Lions roar together at the same time
        $this->travelTo(Carbon::create(2027, 1, 2, 0, 30, 0, 'Asia/Kolkata'));
        $this->get('/')->assertOk()
            ->assertSee('data-stage-mode="dual_both"', false)
            ->assertSee('data-initial-phase="both"', false)
            ->assertSee('is-dual-mode', false)
            ->assertSee('10:00 PM LEFT &bull; 12:00 AM RIGHT LIVE ROAR', false)
            ->assertSee('<span class="wb-wave-row-1" data-wave-patti>189</span>', false)
            ->assertSee('<span class="wb-wave-row-1" data-wave-patti>130</span>', false);

        // Window 3: All day until 09:59 PM IST (14:00 IST) => Both Lions stay active together until next 10:00 PM reset
        $this->travelTo(Carbon::create(2027, 1, 2, 14, 0, 0, 'Asia/Kolkata'));
        $this->get('/')->assertOk()
            ->assertSee('data-stage-mode="dual_both"', false)
            ->assertSee('if (hour >= 22)', false)
            ->assertSee('if (hour < 2 || (!getIsOpenOnly() && getHasClose()))', false);

        // Live API includes open_patti/open_ank and close_patti/close_ank for seamless in-place Lion updates
        $this->getJson('/api/live-result/west-bengal-bazar')->assertOk()
            ->assertJsonFragment([
                'slug' => 'west-bengal-bazar',
                'open_patti' => '189',
                'open_ank' => '8',
                'close_patti' => '130',
                'close_ank' => '4',
            ]);

        // When Admin publishes 10:00 PM Open Patti only (open_only), Lion stays Single Left until 12:00 AM Close is published
        $admin = User::query()->where('email', 'admin@westbengalbazar.local')->firstOrFail();
        $wb = Market::query()->where('slug', 'west-bengal-bazar')->firstOrFail();
        $this->actingAs($admin)->post('/admin/publish-result', [
            'market_id' => $wb->id,
            'entry_date' => '2027-01-01',
            'open_patti' => '245',
            'close_patti' => '',
            'color_mode' => 'auto',
            'wb_lion_mode' => 'auto',
            'mark_live' => '1',
        ])->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('data-stage-mode="single_left"', false)
            ->assertSee('data-initial-phase="left"', false)
            ->assertSee('data-open-patti="245"', false)
            ->assertSee('data-open-ank="1"', false);

        // Other markets like Main Bazar still use the standard kc-result-val, no Lion Roar, and no Updated date
        $this->get('/panel-chart-record/main-bazar')->assertOk()
            ->assertSee('<div class="kc-result-val"', false)
            ->assertDontSee('Updated:')
            ->assertDontSee('lion-roar.webm');

        $this->travelBack();
    }

    public function test_admin_can_toggle_edit_create_and_delete_website_sections(): void
    {
        $admin = User::query()->where('email', 'admin@westbengalbazar.local')->firstOrFail();

        $this->actingAs($admin)->get('/admin/sections')->assertOk()
            ->assertSee('All Website Sections Manager');

        $freeGuessing = WebsiteSection::query()->where('key', 'free_guessing')->firstOrFail();
        $heroBanner = WebsiteSection::query()->where('key', 'hero_banner')->firstOrFail();

        // Toggle Free Guessing & Hero Banner OFF => hidden on frontend
        $this->actingAs($admin)->post('/admin/sections/'.$freeGuessing->id.'/toggle')->assertRedirect();
        $this->actingAs($admin)->post('/admin/sections/'.$heroBanner->id.'/toggle')->assertRedirect();

        $this->get('/')->assertOk()
            ->assertDontSee('FREE GUESSING DAILY')
            ->assertDontSee('<section class="wb-hero">', false);

        // Toggle both back ON => visible again
        $this->actingAs($admin)->post('/admin/sections/'.$freeGuessing->id.'/toggle')->assertRedirect();
        $this->actingAs($admin)->post('/admin/sections/'.$heroBanner->id.'/toggle')->assertRedirect();

        $this->get('/')->assertOk()
            ->assertSee('FREE GUESSING DAILY')
            ->assertSee('<section class="wb-hero">', false);

        // Create, update & delete custom section
        $this->actingAs($admin)->post('/admin/sections', [
            'name' => 'VIP Night Notice',
            'subtitle' => 'Updated Notice',
            'content' => 'Special 10 PM notice live!',
            'theme_color' => 'gold',
            'sort_order' => 4,
            'is_enabled' => '1',
        ])->assertRedirect();

        $custom = WebsiteSection::query()->where('name', 'VIP Night Notice')->firstOrFail();
        $this->get('/')->assertOk()->assertSee('VIP Night Notice')->assertSee('Special 10 PM notice live!');

        $this->actingAs($admin)->put('/admin/sections/'.$custom->id, [
            'name' => 'VIP Special Update',
            'subtitle' => 'Daily',
            'content' => 'Updated notice body.',
            'theme_color' => 'blue',
            'sort_order' => 4,
            'is_enabled' => '1',
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('VIP Special Update')->assertSee('Updated notice body.');

        $this->actingAs($admin)->delete('/admin/sections/'.$custom->id)->assertRedirect();
        $this->get('/')->assertOk()->assertDontSee('VIP Special Update');

        // Deleting a default section removes it until Restored
        $seoSec = WebsiteSection::query()->where('key', 'seo_intro_box')->firstOrFail();
        $this->actingAs($admin)->delete('/admin/sections/'.$seoSec->id)->assertRedirect();
        $this->get('/')->assertOk()->assertDontSee('RESULT UPDATES &mdash;', false);

        $this->actingAs($admin)->post('/admin/sections/restore-defaults')->assertRedirect();
        $this->get('/')->assertOk()->assertSee('RESULT UPDATES &mdash;', false);
    }
}
