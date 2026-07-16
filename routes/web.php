<?php

use Illuminate\Support\Facades\Route;
use Spatie\Activitylog\Models\Activity;

/*
|--------------------------------------------------------------------------
| Auth Suite routes
|--------------------------------------------------------------------------
|
| Supplementary routes outside the Filament panel. Signed so they can be
| shared as one-off links without requiring a panel session.
|
*/

Route::middleware(['web', 'signed'])
    ->prefix('auth-suite')
    ->name('auth-suite.')
    ->group(function () {
        Route::get('/activity/{activity}/export', function (Activity $activity) {
            return response()->json($activity);
        })->name('activity.export');
    });
