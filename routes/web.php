<?php

use App\Http\Controllers\Landlord\Home\LandingController;
use Illuminate\Support\Facades\Route;

Route::domain(env('LANDLORD_DOMAIN'))->group(function () {
    Route::get('/', [LandingController::class, 'home'])->name('landing');
    Route::get('/features', [LandingController::class, 'features'])->name('landing.features');
    Route::get('/pricing', [LandingController::class, 'pricing'])->name('landing.pricing');
});
