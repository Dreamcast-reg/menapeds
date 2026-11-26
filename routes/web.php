<?php

use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Event Registration Portal
|--------------------------------------------------------------------------
|
| Governed by the dynamic registration gate middleware ('event.reg.gate') 
| to allow closing the portal instantly via environmental controls.
|
*/

Route::get('/clear-cache', function () {
    \Illuminate\Support\Facades\Artisan::call('cache:clear');
    \Illuminate\Support\Facades\Artisan::call('config:clear');
    \Illuminate\Support\Facades\Artisan::call('route:clear');
    \Illuminate\Support\Facades\Artisan::call('view:clear');
    return response()->json([
        'status' => 'success',
        'message' => 'All caches (cache, config, route, view) cleared successfully!',
    ]);
});

Route::get('/run-migrations', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return response()->json([
            'status' => 'success',
            'message' => 'Migrations executed successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Migrations failed: ' . $e->getMessage()
        ], 500);
    }
});

Route::middleware(['event.reg.gate'])->group(function () {
    Route::get('/', [RegistrationController::class, 'index'])->name('web.home');
    Route::post('/register/submit', [RegistrationController::class, 'submitForm'])->name('web.register.submit');
    Route::get('/thank-you/{code}', [RegistrationController::class, 'thankYou'])->name('web.register.thankyou');
    Route::post('/upload-media', [RegistrationController::class, 'uploadMedia'])->name('web.upload-media');
});
