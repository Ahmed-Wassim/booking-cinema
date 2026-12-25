<?php

use App\Http\Controllers\Landlord\Home\LandingController;
use App\Http\Controllers\Landlord\Home\LandingRegisterController;
use App\Http\Controllers\Landlord\LocaleController;
use App\Http\Controllers\Landlord\PaymentController;
use Illuminate\Support\Facades\Route;

Route::domain(env('LANDLORD_DOMAIN'))->group(function () {
    Route::get('lang/{locale}', [LocaleController::class, 'switchLang'])->name('lang.switch');

    Route::get('/', [LandingController::class, 'home'])->name('landing');
    Route::get('/features', [LandingController::class, 'features'])->name('landing.features');
    Route::get('/pricing', [LandingController::class, 'pricing'])->name('landing.pricing');

    Route::get('/register', [LandingRegisterController::class, 'create'])->name('register');
    Route::post('/register', [LandingRegisterController::class, 'store'])->name('register.store');

    Route::get('/payment/plans', [PaymentController::class, 'plans'])->name('payment.plans');
    Route::get('/payment/confirm/{plan}', [PaymentController::class, 'confirm'])->name('payment.confirm');
    Route::post('/payment/pay/{plan}', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/status', [PaymentController::class, 'status'])->name('payment.status');
    Route::get('/payment/failure', [PaymentController::class, 'failure'])->name('payment.failure');
    Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');
});
