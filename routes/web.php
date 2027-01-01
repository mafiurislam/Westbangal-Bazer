<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Public Portal (West Bengal Bazar with kalyanchart.co.in layout & charts)
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/search', [PortalController::class, 'search'])->name('search');

// Panel & Jodi Chart Record Pages
Route::get('/panel-chart-record/{slug}', [PortalController::class, 'panelChart'])->name('panel.record');
Route::get('/jodi-chart-record/{slug}', [PortalController::class, 'jodiChart'])->name('jodi.record');

// Clean aliases & legacy .php redirects
Route::get('/results', fn () => redirect()->route('home'));
Route::get('/panel-chart/{slug}', fn (string $slug) => redirect()->route('panel.record', ['slug' => $slug]))->name('panel.chart');
Route::get('/jodi-chart/{slug}', fn (string $slug) => redirect()->route('jodi.record', ['slug' => $slug]))->name('jodi.chart');
Route::get('/west-bengal-bazar-panel-chart', fn () => redirect()->route('panel.record', ['slug' => 'west-bengal-bazar']));
Route::get('/main-bazar-panel-chart', fn () => redirect()->route('panel.record', ['slug' => 'main-bazar']));
Route::get('/main-bazar-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'main-bazar']));
Route::get('/main-bazar-chart.php', fn () => redirect()->route('jodi.record', ['slug' => 'main-bazar']));
Route::get('/sridevi-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'sridevi']));
Route::get('/sridevi-chart.php', fn () => redirect()->route('jodi.record', ['slug' => 'sridevi']));
Route::get('/milan-day-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'milan-day']));
Route::get('/milan-day-chart.php', fn () => redirect()->route('jodi.record', ['slug' => 'milan-day']));
Route::get('/rajdhani-day-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'rajdhani-day']));
Route::get('/rajdhani-day-chart.php', fn () => redirect()->route('jodi.record', ['slug' => 'rajdhani-day']));
Route::get('/kalyan-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'kalyan']));
Route::get('/kalyan-chart.php', fn () => redirect()->route('jodi.record', ['slug' => 'kalyan']));
Route::get('/sridevi-night-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'sridevi-night']));
Route::get('/sridevi-night-chart.php', fn () => redirect()->route('jodi.record', ['slug' => 'sridevi-night']));
Route::get('/milan-night-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'milan-night']));
Route::get('/milan-night-chart.php', fn () => redirect()->route('jodi.record', ['slug' => 'milan-night']));
Route::get('/rajdhani-night-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'rajdhani-night']));
Route::get('/rajdhani-night-chart.php', fn () => redirect()->route('jodi.record', ['slug' => 'rajdhani-night']));
Route::get('/kalyan-night-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'kalyan-night']));
Route::get('/kalyan-night-chart.php', fn () => redirect()->route('jodi.record', ['slug' => 'kalyan-night']));

// Tips & Tricks + Matka Reference Charts (220 Pana, SP, DP, TP, Jodi Family, Final Ank)
Route::get('/tips-and-tricks/{slug?}', [PortalController::class, 'tipsAndTricks'])->name('tips.index');
Route::get('/west-bengal-bazar-tipstricks', fn () => redirect()->route('tips.index', ['slug' => 'west-bengal-bazar']));
Route::get('/main-bazar-tipstricks.php', fn () => redirect()->route('tips.index', ['slug' => 'main-bazar']));
Route::get('/sridevi-tipstricks.php', fn () => redirect()->route('tips.index', ['slug' => 'sridevi']));
Route::get('/milan-day-tipstricks.php', fn () => redirect()->route('tips.index', ['slug' => 'milan-day']));
Route::get('/rajdhani-day-tipstricks.php', fn () => redirect()->route('tips.index', ['slug' => 'rajdhani-day']));
Route::get('/kalyan-tipstricks.php', fn () => redirect()->route('tips.index', ['slug' => 'kalyan']));
Route::get('/milan-night-tipstricks.php', fn () => redirect()->route('tips.index', ['slug' => 'milan-night']));
Route::get('/rajdhani-night-tipstricks.php', fn () => redirect()->route('tips.index', ['slug' => 'rajdhani-night']));
Route::get('/kalyan-night-tipstricks.php', fn () => redirect()->route('tips.index', ['slug' => 'kalyan-night']));
Route::get('/sridevi-night-tipstricks.php', fn () => redirect()->route('tips.index', ['slug' => 'sridevi-night']));

Route::get('/220-pana-chart', [PortalController::class, 'panaChart'])->defaults('type', '220')->name('pana.220');
Route::get('/220-pana-chart.php', fn () => redirect()->route('pana.220'));
Route::get('/sp-pana-chart', [PortalController::class, 'panaChart'])->defaults('type', 'sp')->name('pana.sp');
Route::get('/sp-pana-chart.php', fn () => redirect()->route('pana.sp'));
Route::get('/dp-pana-chart', [PortalController::class, 'panaChart'])->defaults('type', 'dp')->name('pana.dp');
Route::get('/dp-pana-chart.php', fn () => redirect()->route('pana.dp'));
Route::get('/tp-pana-chart', [PortalController::class, 'panaChart'])->defaults('type', 'tp')->name('pana.tp');
Route::get('/tp-pana-chart.php', fn () => redirect()->route('pana.tp'));
Route::get('/jodi-family-chart', [PortalController::class, 'jodiFamilyChart'])->name('jodi.family');
Route::get('/jodi-family-chart.php', fn () => redirect()->route('jodi.family'));
Route::get('/final-ank', [PortalController::class, 'finalAnk'])->name('final.ank');
Route::get('/kalyan-final-ank', fn () => redirect()->route('final.ank'));
Route::get('/kalyan-final-ank.php', fn () => redirect()->route('final.ank'));

// Blog & Static Pages
Route::get('/blog', [PortalController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [PortalController::class, 'blogShow'])->name('blog.show');
Route::get('/page/{slug}', [PortalController::class, 'page'])->name('page.show');
Route::get('/contact', [PortalController::class, 'contact'])->name('contact.show');
Route::post('/contact', [PortalController::class, 'submitContact'])->name('contact.submit');

// Live Result JSON APIs (No-Cache for Instant Live Sync & Refresh)
Route::get('/api/live-result/{slug}', [PortalController::class, 'liveResultJson'])->name('api.live-result');
Route::get('/api/live-results', [PortalController::class, 'allLiveResultsJson'])->name('api.live-results');

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Dashboard (Full CRUD)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/today-result', [DashboardController::class, 'todayResult'])->name('today-result');
    Route::post('/publish-result', [DashboardController::class, 'publishResult'])->name('publish-result');
    Route::post('/markets/{market}/reset', [DashboardController::class, 'resetMarketResult'])->name('markets.reset');
    Route::post('/refresh-config', [DashboardController::class, 'updateRefreshConfig'])->name('refresh-config.update');
    Route::post('/force-sync-now', [DashboardController::class, 'forceSyncNow'])->name('force-sync-now');

    Route::get('/markets', [DashboardController::class, 'markets'])->name('markets');
    Route::post('/markets', [DashboardController::class, 'storeMarket'])->name('markets.store');
    Route::put('/markets/{market}', [DashboardController::class, 'updateMarket'])->name('markets.update');
    Route::delete('/markets/{market}', [DashboardController::class, 'destroyMarket'])->name('markets.destroy');

    Route::get('/panel-editor', [DashboardController::class, 'panelEditor'])->name('panel-editor');
    Route::post('/panel-editor/week', [DashboardController::class, 'storeWeek'])->name('panel-editor.week.store');
    Route::post('/panel-editor/entry', [DashboardController::class, 'updateEntry'])->name('panel-editor.entry.update');
    Route::delete('/panel-editor/entry/{entry}', [DashboardController::class, 'deleteEntry'])->name('panel-editor.entry.delete');
    Route::delete('/panel-editor/week/{week}', [DashboardController::class, 'deleteWeek'])->name('panel-editor.week.delete');

    Route::get('/tips', [DashboardController::class, 'tips'])->name('tips');
    Route::post('/tips', [DashboardController::class, 'storeTip'])->name('tips.store');
    Route::put('/tips/{tip}', [DashboardController::class, 'updateTip'])->name('tips.update');
    Route::delete('/tips/{tip}', [DashboardController::class, 'deleteTip'])->name('tips.delete');

    Route::get('/result-widgets', [DashboardController::class, 'resultWidgets'])->name('result-widgets');
    Route::post('/result-widgets/guessing', [DashboardController::class, 'storeGuessing'])->name('result-widgets.guessing.store');
    Route::put('/result-widgets/guessing/{guessing}', [DashboardController::class, 'updateGuessing'])->name('result-widgets.guessing.update');
    Route::delete('/result-widgets/guessing/{guessing}', [DashboardController::class, 'deleteGuessing'])->name('result-widgets.guessing.delete');
    Route::post('/result-widgets/weekly', [DashboardController::class, 'updateWeeklyBlocks'])->name('result-widgets.weekly.update');
    Route::post('/result-widgets/golden-ank', [DashboardController::class, 'updateGoldenAnk'])->name('result-widgets.golden-ank.update');

    Route::get('/blog', [DashboardController::class, 'blog'])->name('blog');
    Route::post('/blog', [DashboardController::class, 'storeBlog'])->name('blog.store');
    Route::put('/blog/{post}', [DashboardController::class, 'updateBlog'])->name('blog.update');
    Route::delete('/blog/{post}', [DashboardController::class, 'deleteBlog'])->name('blog.delete');

    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::post('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');
    Route::post('/users', [DashboardController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}', [DashboardController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [DashboardController::class, 'deleteUser'])->name('users.delete');

    Route::get('/sections', [DashboardController::class, 'sections'])->name('sections');
    Route::post('/sections', [DashboardController::class, 'storeSection'])->name('sections.store');
    Route::put('/sections/{section}', [DashboardController::class, 'updateSection'])->name('sections.update');
    Route::post('/sections/{section}/toggle', [DashboardController::class, 'toggleSection'])->name('sections.toggle');
    Route::delete('/sections/{section}', [DashboardController::class, 'deleteSection'])->name('sections.delete');
    Route::post('/sections/restore-defaults', [DashboardController::class, 'restoreDefaultSections'])->name('sections.restore');

    Route::get('/pages', [DashboardController::class, 'pages'])->name('pages');
    Route::post('/pages', [DashboardController::class, 'storePage'])->name('pages.store');
    Route::put('/pages/{page}', [DashboardController::class, 'updatePage'])->name('pages.update');
    Route::delete('/pages/{page}', [DashboardController::class, 'deletePage'])->name('pages.delete');
    Route::post('/messages/{message}/read', [DashboardController::class, 'markMessageRead'])->name('messages.read');
    Route::delete('/messages/{message}', [DashboardController::class, 'deleteMessage'])->name('messages.delete');
});
