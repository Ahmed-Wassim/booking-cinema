<?php

use App\Http\Controllers\Landlord\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Landlord\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Landlord\Auth\NewPasswordController;
use App\Http\Controllers\Landlord\Auth\PasswordResetLinkController;
use App\Http\Controllers\Landlord\Auth\VerifyEmailController;
use App\Http\Controllers\Landlord\Dashboard\AdminPaymentController;
use App\Http\Controllers\Landlord\Dashboard\DashboardController;
use App\Http\Controllers\Landlord\Dashboard\PlanController;
use App\Http\Controllers\Landlord\Dashboard\RegistrationRequestController;
use App\Http\Controllers\Landlord\Dashboard\SupplierController;
use App\Http\Controllers\Landlord\Dashboard\TemplateController;
use App\Http\Controllers\Landlord\Dashboard\TenantController;
use App\Http\Controllers\Landlord\Dashboard\TenantWassimoAccountController;
use App\Http\Controllers\Landlord\Dashboard\ThemeChangeRequestController;
use App\Http\Controllers\Landlord\Dashboard\UserController;
use App\Http\Controllers\Landlord\LocaleController;
use App\Http\Controllers\Landlord\PaymentController;
use Illuminate\Support\Facades\Route;

Route::domain(env('LANDLORD_DOMAIN'))->group(function () {
    Route::get('lang/{locale}', [LocaleController::class, 'switchLang'])->name('lang.switch');

    Route::get('/', function () {
        return auth('web')->check()
            ? redirect()->route('landlord.dashboard')
            : redirect()->route('landlord.login');
    });

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('guest')
        ->name('login');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->middleware('guest')
        ->name('login');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('guest')
        ->name('password.email');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('guest')
        ->name('password.store');

    Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['auth:web', 'signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware(['auth:web', 'throttle:6,1'])
        ->name('verification.send');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth:web')
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth:web')->name('dashboard');

    Route::resource('users', UserController::class)->middleware('auth:web');
    Route::resource('tenants', TenantController::class)->middleware('auth:web');
    Route::get('tenants/{tenant}/wassimo-account', [TenantWassimoAccountController::class, 'edit'])->middleware('auth:web')->name('tenants.wassimo-account.edit');
    Route::put('tenants/{tenant}/wassimo-account', [TenantWassimoAccountController::class, 'update'])->middleware('auth:web')->name('tenants.wassimo-account.update');
    Route::resource('plans', PlanController::class)->middleware('auth:web');
    Route::resource('payments', AdminPaymentController::class)->only(['index', 'show'])->middleware('auth:web');
    Route::get('suppliers', [SupplierController::class, 'index'])->middleware('auth:web')->name('suppliers.index');

    Route::resource('templates', TemplateController::class)->only(['index', 'edit', 'update'])->middleware('auth:web');
    Route::put('templates/{template}/palettes/{palette}', [TemplateController::class, 'updatePalette'])
        ->middleware('auth:web')
        ->name('templates.palettes.update');

    Route::get('theme-change-requests', [ThemeChangeRequestController::class, 'index'])
        ->middleware('auth:web')
        ->name('theme-change-requests.index');
    Route::post('theme-change-requests/{themeChangeRequest}/approve', [ThemeChangeRequestController::class, 'approve'])
        ->middleware('auth:web')
        ->name('theme-change-requests.approve');
    Route::post('theme-change-requests/{themeChangeRequest}/reject', [ThemeChangeRequestController::class, 'reject'])
        ->middleware('auth:web')
        ->name('theme-change-requests.reject');

    Route::get('registration-requests', [RegistrationRequestController::class, 'index'])
        ->middleware('auth:web')
        ->name('registration-requests.index');
    Route::post('registration-requests/{registrationRequest}/approve', [RegistrationRequestController::class, 'approve'])
        ->middleware('auth:web')
        ->name('registration-requests.approve');
    Route::post('registration-requests/{registrationRequest}/reject', [RegistrationRequestController::class, 'reject'])
        ->middleware('auth:web')
        ->name('registration-requests.reject');

    Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');
});
