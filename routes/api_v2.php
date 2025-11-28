<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V2\PhoneVerifyController;
use App\Http\Controllers\V2\SoftPullController;

// Sanity check endpoint:
Route::get('/ping', fn() => response()->json(['pong' => true]));

Route::get('/health', fn() => response()->json(['ok'=>true,'ts'=>now()->toIso8601String()], 200));


// Phone Verify endpoints (stateless API stack, no CSRF)
Route::middleware(['api_token'])->group(function () {
    Route::post('/verify/start',    [PhoneVerifyController::class, 'start']);
    Route::post('/verify/complete', [PhoneVerifyController::class, 'complete']);
    Route::post('/verify/carrier',  [PhoneVerifyController::class, 'carrierInfo']);

    Route::post('/data/append', [PhoneVerifyController::class, 'dataAppend']);

    Route::match(['get', 'post'], 'soft-pull', [SoftPullController::class, 'runSoftPull']);
});
