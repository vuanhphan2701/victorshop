<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderLookupController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ZaloRedirectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Storefront Routes (Toggle via STOREFRONT_ENABLED in .env)
| Default is false (hidden as 404), keeping all storefront source code intact.
|--------------------------------------------------------------------------
*/
if (config('app.storefront_enabled', false)) {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
    Route::get('/order-lookup', [OrderLookupController::class, 'index'])
        ->middleware('throttle:30,1')
        ->name('orders.lookup');
    Route::get('/warranty-policy', [HomeController::class, 'policy'])->name('policy');
    Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

    // Legacy Vietnamese URL redirects (301) so old bookmarks never 404
    Route::get('/dich-vu/{slug}', fn (string $slug) => redirect()->route('services.show', $slug, 301));
    Route::get('/tra-cuu-don-hang', fn () => redirect()->route('orders.lookup', request()->query(), 301));
    Route::get('/chinh-sach-bao-hanh', fn () => redirect()->route('policy', [], 301));

    Route::post('/go-zalo', [ZaloRedirectController::class, 'store'])
        ->middleware('throttle:go-zalo')
        ->name('go-zalo');
}

Route::get('/quan-tri', fn () => redirect('/admin', 301));
Route::get('/quan-tri/dang-nhap', fn () => redirect('/admin/login', 301));
Route::get('/quan-tri/{any}', fn (string $any) => redirect('/admin/'.$any, 301))->where('any', '.*');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])
            ->middleware('throttle:admin-login')
            ->name('login.submit');
    });

    Route::middleware(['auth', 'is_admin'])->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', AdminCategoryController::class)->except(['show']);

        Route::resource('services', AdminServiceController::class)->except(['show']);
        Route::put('/services/{service}/plans', [AdminServiceController::class, 'updatePlans'])
            ->name('services.plans.update');
        Route::post('/services/{service}/plans/{plan}/orders', [AdminServiceController::class, 'storePlanOrder'])
            ->name('services.plans.orders.store');

        Route::resource('customers', AdminCustomerController::class);

        Route::get('/orders/export-csv', [AdminOrderController::class, 'exportCsv'])->name('orders.export-csv');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::resource('orders', AdminOrderController::class)->except(['show']);

        Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');

        Route::resource('faqs', AdminFaqController::class)->except(['show']);

        Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});
