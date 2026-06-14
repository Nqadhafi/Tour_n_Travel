<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Public\OtpController;
use App\Http\Controllers\Api\Public\PackageController;
use App\Http\Controllers\Api\Public\CategoryController;
use App\Http\Controllers\Api\Public\CartController;
use App\Http\Controllers\Api\Public\BookingController;
use App\Http\Controllers\Api\Public\TrackingController;
use App\Http\Controllers\Api\Public\QuotaController;
use App\Http\Controllers\Api\Public\CustomerController;
use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Api\Admin\GalleryController;
use App\Http\Controllers\Api\Admin\QuotaController as AdminQuotaController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\Admin\ServerStatusController;
use App\Http\Controllers\Api\WebhookController;

/*
|--------------------------------------------------------------------------
| API Routes — Putra Tour Organizer
|--------------------------------------------------------------------------
*/

// ═══════════════════════════════════════════════════════════════════════
// 🔓 PUBLIC ROUTES (no auth)
// ═══════════════════════════════════════════════════════════════════════

Route::prefix('public')->name('public.')->group(function () {

    // ─── Packages & Categories ─────────────────────────────────────
    Route::get('categories',             [CategoryController::class, 'index']);
    Route::get('packages',               [PackageController::class, 'index']);
    Route::get('packages/featured',      [PackageController::class, 'featured']);
    Route::get('packages/{slug}',        [PackageController::class, 'show']);
    Route::get('packages/{slug}/quota',  [QuotaController::class, 'check']);

    // ─── Cart (session-based, no auth) ─────────────────────────────
    Route::get('cart',                   [CartController::class, 'index']);
    Route::post('cart',                  [CartController::class, 'store']);
    Route::patch('cart/{id}',            [CartController::class, 'update']);
    Route::delete('cart/{id}',           [CartController::class, 'destroy']);
    Route::delete('cart',                [CartController::class, 'clear']);

    // ─── OTP (WA verification & login) ─────────────────────────────
    Route::post('otp/send',              [OtpController::class, 'send']);
    Route::post('otp/verify',            [OtpController::class, 'verify']);
    Route::post('otp/resend',            [OtpController::class, 'resend']);

    // ─── Booking (checkout → create order → payment) ───────────────
    Route::post('orders',                [BookingController::class, 'store']);
    Route::post('orders/{code}/pay',     [BookingController::class, 'initiatePayment']);

    // ─── Order Tracking by PIN (no auth needed) ────────────────────
    Route::get('track/{pin}',            [TrackingController::class, 'show']);

    // ─── Settings (public-facing site config) ──────────────────────
    Route::get('settings/public',        [SettingController::class, 'public']);
});

// ═══════════════════════════════════════════════════════════════════════
// 🔐 CUSTOMER ROUTES (WA OTP auth → Sanctum token)
// ═══════════════════════════════════════════════════════════════════════

Route::prefix('customer')
     ->middleware(['auth:sanctum', 'customer.only'])
     ->name('customer.')
     ->group(function () {

    // Profile
    Route::get('me',                     [CustomerController::class, 'me']);

    // Booking history (all orders by this WA number)
    Route::get('bookings',               [CustomerController::class, 'bookings']);
    Route::get('bookings/{code}',        [CustomerController::class, 'bookingDetail']);

    // Pay remaining balance (second payment for DP orders)
    Route::post('bookings/{code}/pay-remaining', [CustomerController::class, 'payRemaining']);

    // Logout (revoke current token)
    Route::post('logout',                [CustomerController::class, 'logout']);
});

// ═══════════════════════════════════════════════════════════════════════
// 🛡️ ADMIN ROUTES (email/password → Sanctum token)
// ═══════════════════════════════════════════════════════════════════════

Route::prefix('admin')->name('admin.')->group(function () {

    // Auth (no middleware)
    Route::post('login',                 [AuthController::class, 'login']);

    // Protected admin routes
    Route::middleware(['auth:sanctum', 'admin.only'])->group(function () {

        Route::post('logout',            [AuthController::class, 'logout']);
        Route::get('me',                 [AuthController::class, 'me']);

        // Dashboard
        Route::get('dashboard',          [DashboardController::class, 'index']);
        Route::get('dashboard/stats',    [DashboardController::class, 'stats']);
        Route::get('dashboard/revenue',  [DashboardController::class, 'revenue']);
        Route::get('dashboard/recent',   [DashboardController::class, 'recentBookings']);

        // Categories
        Route::apiResource('categories', AdminCategoryController::class);
        Route::patch('categories/{id}/toggle', [AdminCategoryController::class, 'toggle']);
        Route::patch('categories/reorder',     [AdminCategoryController::class, 'reorder']);

        // Packages
        Route::apiResource('packages', AdminPackageController::class);
        Route::patch('packages/{id}/toggle',   [AdminPackageController::class, 'toggle']);
        Route::patch('packages/{id}/featured', [AdminPackageController::class, 'toggleFeatured']);
        Route::post('packages/from-template',  [AdminPackageController::class, 'fromTemplate']);

        // Package sub-resources
        Route::post('packages/{id}/days',              [AdminPackageController::class, 'storeDays']);
        Route::post('packages/{id}/tiers',             [AdminPackageController::class, 'storeTiers']);
        Route::post('packages/{id}/inclusions',        [AdminPackageController::class, 'storeInclusions']);

        // Gallery
        Route::get('packages/{id}/gallery',            [GalleryController::class, 'index']);
        Route::post('packages/{id}/gallery',           [GalleryController::class, 'store']);
        Route::delete('packages/{id}/gallery/{gid}',   [GalleryController::class, 'destroy']);
        Route::patch('packages/{id}/gallery/reorder',  [GalleryController::class, 'reorder']);
        Route::patch('packages/{id}/gallery/{gid}/cover', [GalleryController::class, 'setCover']);

        // Bookings
        Route::get('bookings',                         [AdminBookingController::class, 'index']);
        Route::get('bookings/calendar',                [AdminBookingController::class, 'calendar']);
        Route::get('bookings/export',                  [AdminBookingController::class, 'export']);
        Route::get('bookings/{id}',                    [AdminBookingController::class, 'show']);
        Route::patch('bookings/{id}/status',           [AdminBookingController::class, 'updateStatus']);
        Route::patch('bookings/{id}/payment-status',   [AdminBookingController::class, 'updatePaymentStatus']);
        Route::post('bookings/{id}/note',              [AdminBookingController::class, 'addNote']);

        // Quota Management
        Route::get('quota',                            [AdminQuotaController::class, 'index']);
        Route::post('quota',                           [AdminQuotaController::class, 'store']);
        Route::patch('quota/{id}',                     [AdminQuotaController::class, 'update']);
        Route::post('quota/block-date',                [AdminQuotaController::class, 'blockDate']);
        Route::delete('quota/{id}',                    [AdminQuotaController::class, 'destroy']);

        // Settings
        Route::get('settings',                         [SettingController::class, 'index']);
        Route::get('settings/{group}',                 [SettingController::class, 'group']);
        Route::post('settings',                        [SettingController::class, 'update']);
        Route::post('settings/upload',                 [SettingController::class, 'upload']);

        // Server Status
        Route::get('server-status',                    [ServerStatusController::class, 'index']);
        Route::post('server-status/test-wa',           [ServerStatusController::class, 'testWhatsApp']);
        Route::post('server-status/test-mail',         [ServerStatusController::class, 'testMail']);
    });
});

// ═══════════════════════════════════════════════════════════════════════
// 🔔 WEBHOOKS (Midtrans callback — IP-whitelisted)
// ═══════════════════════════════════════════════════════════════════════

Route::prefix('webhook')->name('webhook.')->group(function () {
    Route::post('midtrans', [WebhookController::class, 'midtrans'])
         ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
});
