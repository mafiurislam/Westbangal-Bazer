<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// Public Portal (bossdp.in structure with West Bengal Bazar branding & UI)
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/search', [PortalController::class, 'search'])->name('search');

// Panel & Jodi Chart Record Pages (bossdp.in primary chart URLs)
Route::get('/panel-chart-record/{slug}', [PortalController::class, 'panelChart'])->name('panel.record');
Route::get('/jodi-chart-record/{slug}', [PortalController::class, 'jodiChart'])->name('jodi.record');

// Clean aliases redirecting to canonical record URLs
Route::get('/results', fn () => redirect()->route('home'));
Route::get('/panel-chart/{slug}', fn (string $slug) => redirect()->route('panel.record', ['slug' => $slug]))->name('panel.chart');
Route::get('/jodi-chart/{slug}', fn (string $slug) => redirect()->route('jodi.record', ['slug' => $slug]))->name('jodi.chart');
Route::get('/main-bazar-panel-chart', fn () => redirect()->route('panel.record', ['slug' => 'west-bengal-bazar']));
Route::get('/main-bazar-panel-chart.php', fn () => redirect()->route('panel.record', ['slug' => 'west-bengal-bazar']));

// Blog & Static Pages
Route::get('/blog', [PortalController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [PortalController::class, 'blogShow'])->name('blog.show');
Route::get('/page/{slug}', [PortalController::class, 'page'])->name('page.show');
Route::get('/contact', [PortalController::class, 'contact'])->name('contact.show');
Route::post('/contact', [PortalController::class, 'submitContact'])->name('contact.submit');

// Live Result JSON APIs (for Refresh & Auto-Live Sync)
Route::get('/api/live-result/{slug}', [PortalController::class, 'liveResultJson'])->name('api.live-result');
Route::get('/api/live-results', [PortalController::class, 'allLiveResultsJson'])->name('api.live-results');

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Dashboard
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/publish-result', [DashboardController::class, 'publishResult'])->name('publish-result');

    Route::get('/markets', [DashboardController::class, 'markets'])->name('markets');
    Route::post('/markets', [DashboardController::class, 'storeMarket'])->name('markets.store');
    Route::put('/markets/{market}', [DashboardController::class, 'updateMarket'])->name('markets.update');
    Route::delete('/markets/{market}', [DashboardController::class, 'destroyMarket'])->name('markets.destroy');

    Route::get('/panel-editor', [DashboardController::class, 'panelEditor'])->name('panel-editor');
    Route::post('/panel-editor/week', [DashboardController::class, 'storeWeek'])->name('panel-editor.week.store');
    Route::post('/panel-editor/entry', [DashboardController::class, 'updateEntry'])->name('panel-editor.entry.update');
    Route::delete('/panel-editor/week/{week}', [DashboardController::class, 'deleteWeek'])->name('panel-editor.week.delete');

    Route::get('/result-widgets', [DashboardController::class, 'resultWidgets'])->name('result-widgets');
    Route::post('/result-widgets/starline', [DashboardController::class, 'storeStarline'])->name('result-widgets.starline.store');
    Route::put('/result-widgets/starline/{starline}', [DashboardController::class, 'updateStarline'])->name('result-widgets.starline.update');
    Route::delete('/result-widgets/starline/{starline}', [DashboardController::class, 'deleteStarline'])->name('result-widgets.starline.delete');
    Route::post('/result-widgets/guessing', [DashboardController::class, 'storeGuessing'])->name('result-widgets.guessing.store');
    Route::delete('/result-widgets/guessing/{guessing}', [DashboardController::class, 'deleteGuessing'])->name('result-widgets.guessing.delete');
    Route::post('/result-widgets/weekly', [DashboardController::class, 'updateWeeklyBlocks'])->name('result-widgets.weekly.update');
    Route::put('/result-widgets/fix/{fixRow}', [DashboardController::class, 'updateFixRow'])->name('result-widgets.fix.update');

    Route::get('/blog', [DashboardController::class, 'blog'])->name('blog');
    Route::post('/blog', [DashboardController::class, 'storeBlog'])->name('blog.store');
    Route::delete('/blog/{post}', [DashboardController::class, 'deleteBlog'])->name('blog.delete');

    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::post('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

    Route::get('/pages', [DashboardController::class, 'pages'])->name('pages');
    Route::put('/pages/{page}', [DashboardController::class, 'updatePage'])->name('pages.update');
    Route::post('/messages/{message}/read', [DashboardController::class, 'markMessageRead'])->name('messages.read');
});
