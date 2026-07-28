<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as EventAdminController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\JabatanController;
use App\Http\Controllers\Admin\PengurusController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\WithdrawalController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\IconController;

// Rute User Area
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', fn () => view('auth.public-login'))->name('login.public');
Route::get('/event/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/checkout', fn () => redirect('/'));
Route::get('/checkout/{event}', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout/{event}', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/payment/{order_id}', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::get('/success/{order_id}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/my-ticket', [EventController::class, 'ticket'])->name('ticket');

// SSO Google Login
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/google', [SocialiteController::class, 'redirectToGoogle'])->name('google');
    Route::get('/google/callback', [SocialiteController::class, 'handleGoogleCallback'])->name('google.callback');
});

// Organizer Profile
Route::get('/organizer/{organization}', [EventController::class, 'organizerProfile'])->name('organizer.profile');

// Review & Rating
Route::post('/event/{event}/review', [ReviewController::class, 'store'])->name('events.review');

// PWA
Route::get('/manifest.json', [IconController::class, 'manifest'])->name('manifest');
Route::get('/icon/png/{size}', [IconController::class, 'png'])->where('size', '192|512')->name('icon.png');
Route::get('/offline', fn () => view('offline'))->name('offline');

// Auth redirect untuk middleware auth bawaan
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');

// Rute Admin Area (SuperAdmin & Organizer)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

    // Webhook Midtrans
    Route::post('/midtrans/callback', [\App\Http\Controllers\MidtransWebhookController::class, 'handle']);

    // Organizer Registration (no auth required)
    Route::get('/register-organizer', [OrganizationController::class, 'showRegisterForm'])->name('register-organizer');
    Route::post('/register-organizer', [OrganizationController::class, 'register'])->name('register-organizer.post');

    // Rute yang hanya butuh auth (bisa diakses organizer tanpa org aktif)
    Route::middleware(['auth'])->group(function () {
        Route::get('organization/settings', [OrganizationController::class, 'settings'])->name('organization.settings');
        Route::post('organization/settings', [OrganizationController::class, 'updateSettings']);
    });

    // Rute yang membutuhkan auth & organizer/admin middleware (butuh org aktif)
    Route::middleware(['auth', 'organizer'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('events', EventAdminController::class);
        Route::post('events/{event}/approve', [EventAdminController::class, 'approve'])->name('events.approve');
        Route::resource('categories', CategoryController::class);
        Route::resource('partners', PartnerController::class);
        Route::resource('jabatan', JabatanController::class);
        Route::resource('pengurus', PengurusController::class);
        Route::resource('organizations', OrganizationController::class)->except(['show']);

        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('transactions/export', [TransactionController::class, 'export'])->name('transactions.export');

        Route::get('dashboard/analytics', [AdminDashboardController::class, 'index'])->name('dashboard.analytics');
        Route::get('dashboard/analytics/event-revenue', [AdminDashboardController::class, 'eventRevenue'])->name('dashboard.analytics.event-revenue');
        Route::get('dashboard/analytics/org-revenue', [AdminDashboardController::class, 'organizationRevenue'])->name('dashboard.analytics.org-revenue');

        Route::get('withdrawals', [WithdrawalController::class, 'index'])->name('withdrawals.index');
        Route::get('withdrawals/create', [WithdrawalController::class, 'create'])->name('withdrawals.create');
        Route::post('withdrawals', [WithdrawalController::class, 'store'])->name('withdrawals.store');
        Route::post('withdrawals/{withdrawal}/approve', [WithdrawalController::class, 'approve'])->name('withdrawals.approve');
        Route::post('withdrawals/{withdrawal}/reject', [WithdrawalController::class, 'reject'])->name('withdrawals.reject');
    });
});