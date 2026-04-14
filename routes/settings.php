<?php

use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use App\Http\Controllers\Settings\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::resource('settings', SettingsController::class)->only(['index']);

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::resource('profile', ProfileController::class)
            ->parameters(['profile' => 'user'])
            ->only(['edit', 'update', 'destroy'])
            ->middleware('settings.user')
            ->middlewareFor('destroy', 'verified');

        $security = Route::resource('security', SecurityController::class)
            ->parameters(['security' => 'user'])
            ->only(['edit', 'update'])
            ->middleware(['verified', 'settings.user'])
            ->middlewareFor('edit', 'settings.security.confirm-password')
            ->middlewareFor('update', 'throttle:6,1');
    });
});
