<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BiolinkController;
use App\Http\Controllers\BiolinkPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicShortlinkController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShortlinkController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketing pages
|--------------------------------------------------------------------------
*/
// Landing page with the public shortener — the first page visitors see.
Route::view('/', 'public.home')->name('home');
Route::redirect('/home', '/');
Route::view('/privacy', 'public.privacy')->name('privacy');
Route::view('/terms', 'public.terms')->name('terms');
Route::view('/docs', 'public.docs')->name('docs');
Route::view('/contact', 'public.contact')->name('contact');
Route::view('/pricing', 'public.pricing')->name('pricing');
Route::get('/report', [ReportController::class, 'create'])->name('report');
Route::post('/report', [ReportController::class, 'store'])->name('report.store')
    ->middleware('throttle:5,1');

// Public (no-login) shortlink creation from the homepage.
Route::post('/shorten', [PublicShortlinkController::class, 'store'])
    ->name('shorten.store')
    ->middleware('throttle:10,1');
Route::get('/s/{shortlink}/ready', [PublicShortlinkController::class, 'result'])->name('shorten.result');
// Realtime custom-code availability for the homepage form (no login needed).
Route::get('/s/check', [PublicShortlinkController::class, 'check'])
    ->name('shorten.check')
    ->middleware('throttle:60,1');

/*
|--------------------------------------------------------------------------
| Authenticated dashboard
|--------------------------------------------------------------------------
*/
// Admins never see the user dashboard — they are redirected to /admin.
Route::middleware(['auth', 'user-dashboard'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/analytics', [DashboardController::class, 'analytics'])->name('analytics.index');

    // Reports (user's own reports + progress tracking)
    Route::get('/dashboard/reports', [DashboardController::class, 'reports'])->name('reports.index');
    Route::post('/dashboard/reports', [DashboardController::class, 'storeReport'])->name('reports.store');

    // Shortlinks
    Route::get('/dashboard/shortlinks', [ShortlinkController::class, 'index'])->name('shortlinks.index');
    Route::get('/dashboard/shortlinks/create', [ShortlinkController::class, 'create'])->name('shortlinks.create');
    Route::post('/dashboard/shortlinks', [ShortlinkController::class, 'store'])->name('shortlinks.store');
    Route::get('/dashboard/shortlinks/check', [ShortlinkController::class, 'checkAvailability'])->name('shortlinks.check');
    Route::get('/dashboard/shortlinks/{shortlink}/edit', [ShortlinkController::class, 'edit'])->name('shortlinks.edit');
    Route::put('/dashboard/shortlinks/{shortlink}', [ShortlinkController::class, 'update'])->name('shortlinks.update');
    Route::delete('/dashboard/shortlinks/{shortlink}', [ShortlinkController::class, 'destroy'])->name('shortlinks.destroy');
    Route::get('/dashboard/shortlinks/{shortlink}/analytics', [ShortlinkController::class, 'analytics'])->name('shortlinks.analytics');

    // Custom domains (admin only — custom domain untuk user belum dirilis)
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard/domains', [DomainController::class, 'index'])->name('domains.index');
        Route::post('/dashboard/domains', [DomainController::class, 'store'])->name('domains.store');
        Route::post('/dashboard/domains/{domain}/verify', [DomainController::class, 'verify'])->name('domains.verify');
        Route::post('/dashboard/domains/{domain}/set-primary', [DomainController::class, 'setPrimary'])->name('domains.set-primary');
        Route::delete('/dashboard/domains/{domain}', [DomainController::class, 'destroy'])->name('domains.destroy');
    });

    // Biolink
    Route::get('/dashboard/biolink', [BiolinkController::class, 'edit'])->name('biolink.edit');
    Route::put('/dashboard/biolink', [BiolinkController::class, 'update'])->name('biolink.update');
    Route::get('/dashboard/biolink/links', [BiolinkController::class, 'links'])->name('biolink.links');
    Route::post('/dashboard/biolink/links', [BiolinkController::class, 'storeItem'])->name('biolink.items.store');
    Route::put('/dashboard/biolink/links/{item}', [BiolinkController::class, 'updateItem'])->name('biolink.items.update');
    Route::post('/dashboard/biolink/links/{item}/toggle', [BiolinkController::class, 'toggleItem'])->name('biolink.items.toggle');
    Route::delete('/dashboard/biolink/links/{item}', [BiolinkController::class, 'destroyItem'])->name('biolink.items.destroy');
    Route::post('/dashboard/biolink/reorder', [BiolinkController::class, 'reorder'])->name('biolink.reorder');
    Route::get('/dashboard/biolink/preview', [BiolinkController::class, 'preview'])->name('biolink.preview');
    Route::get('/dashboard/biolink/analytics', [BiolinkController::class, 'analytics'])->name('biolink.analytics');

    // Settings
    Route::get('/dashboard/settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
    Route::put('/dashboard/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::put('/dashboard/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');

    // Breeze profile (kept for account deletion / verified email flows)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin panel (role: admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // Users CRUD
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('users.show');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::post('/users/{user}/toggle-role', [AdminController::class, 'toggleRole'])->name('users.toggle-role');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Shortlinks CRUD
    Route::get('/shortlinks', [AdminController::class, 'shortlinks'])->name('shortlinks');
    Route::get('/shortlinks/create', [AdminController::class, 'createShortlink'])->name('shortlinks.create');
    Route::post('/shortlinks', [AdminController::class, 'storeShortlink'])->name('shortlinks.store');
    Route::get('/shortlinks/{shortlink}/edit', [AdminController::class, 'editShortlink'])->name('shortlinks.edit');
    Route::put('/shortlinks/{shortlink}', [AdminController::class, 'updateShortlink'])->name('shortlinks.update');
    Route::delete('/shortlinks/{shortlink}', [AdminController::class, 'destroyShortlink'])->name('shortlinks.destroy');

    // System domains (base URL / custom domains for users)
    Route::get('/domains', [AdminController::class, 'domains'])->name('domains');
    Route::post('/domains', [AdminController::class, 'storeDomain'])->name('domains.store');
    Route::post('/domains/{domain}/set-primary', [AdminController::class, 'setPrimaryDomain'])->name('domains.set-primary');
    Route::post('/domains/{domain}/verify', [AdminController::class, 'verifyDomain'])->name('domains.verify');
    Route::post('/domains/{domain}/toggle-verify', [AdminController::class, 'toggleVerifyDomain'])->name('domains.toggle-verify');
    Route::delete('/domains/{domain}', [AdminController::class, 'destroyDomain'])->name('domains.destroy');

    // User reports moderation
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::put('/reports/{report}', [AdminController::class, 'updateReport'])->name('reports.update');
    Route::delete('/reports/{report}', [AdminController::class, 'destroyReport'])->name('reports.destroy');

    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

    // Backup (streams a pg_dump of the current database)
    Route::get('/backup', [AdminController::class, 'downloadBackup'])->name('backup');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Public link resolution (keep LAST so it does not shadow app routes)
|--------------------------------------------------------------------------
*/
// Biolink profile: bezn.me/@username
Route::get('/@{username}', [BiolinkPageController::class, 'show'])->name('biolink.public');
Route::get('/biolink/item/{item}', [BiolinkPageController::class, 'trackItem'])->name('biolink.item.click');

// Shortlink redirect: bezn.me/{code}
Route::get('/{code}', [RedirectController::class, 'show'])
    ->where('code', '[A-Za-z0-9_-]+')
    ->name('shortlink.redirect');
Route::post('/{code}', [RedirectController::class, 'unlock'])
    ->where('code', '[A-Za-z0-9_-]+')
    ->name('shortlink.unlock');
