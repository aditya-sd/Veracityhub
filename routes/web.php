<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Models\Service;
use App\Http\Controllers\AuthController;

//authentication
Route::controller(AuthController::class)->group(function () {
    // Login
    Route::get('login', 'showLoginForm')->name('login');
    Route::post('login', 'login')->name('login.attempt');
    Route::post('logout', 'logout')->name('logout');

    // Registration
    Route::get('register', 'showRegisterForm')->name('register');
    Route::post('register', 'register');

    // Password reset (forgot password)
    Route::get('forgot-password', 'showForgotPasswordForm')->name('password.request');
    Route::post('forgot-password', 'sendResetLinkEmail')->name('password.email');

    // Reset password (from email link)
    Route::get('reset-password/{token}', 'showResetPasswordForm')->name('password.reset');
    Route::post('reset-password', 'resetPassword')->name('password.update');

    // Social login
    Route::get('auth/{provider}/redirect', 'redirectToProvider')->name('oauth.redirect');
    Route::get('auth/{provider}/callback', 'handleProviderCallback')->name('oauth.callback');
});

Route::get('/status.json', function () {
    $services = Service::all();
    $data = $services->map(fn($s) => Cache::remember(
        "status:service:{$s->id}", 50, fn() => app(\App\Console\Commands\RunHealthChecks::class)->serviceSummary($s->id)
    ));
    return response()->json(['systems' => $data, 'generated_at'=>now()->toIso8601String()]);
});

Route::get('/status', function () {
    // Simple blade view reading /status.json via fetch()
    return view('status.index');
});

Route::get('/', function () { return view('welcome'); });

Route::get('/terms', function() { return view('terms'); })->name('terms');
Route::get('/privacy', function() { return view('privacy'); })->name('privacy');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
        ->name('dashboard.index');
});

Route::match(['get', 'post'], 'logout', function() {
    auth()->logout();
})->name('logout');

Route::prefix('v1')->group(function () {
    //softpull
    Route::match(['get', 'post'], 'soft-pull', [\App\Http\Controllers\V1\SoftPullController::class, 'runSoftPull']);

    //phone verify api
    Route::post('phone-validate', [\App\Http\Controllers\V1\PhoneVerifyController::class, 'carrierInfo']);
    Route::post('send-code', [\App\Http\Controllers\V1\PhoneVerifyController::class, 'sendCode']);
    Route::post('check-code', [\App\Http\Controllers\V1\PhoneVerifyController::class, 'checkCode']);

    /** DOCUMENTATION */
    Route::get('/docs/{service}', function (string $service) {
        $map = [
            'softpull'    => asset('/docs/v1/softpull.yaml'),
            'phone-verify'    => asset('/docs/v1/phone-verify.yaml'),
        ];

        abort_unless(isset($map[$service]), 404);

        return view('swagger', [
            'title'   => ucwords(str_replace('-', ' ', $service)) . ' API Docs',
            'specUrl' => $map[$service],
        ]);
    })->where('service', 'softpull');

    Route::redirect('/docs', '/v1/docs/softpull');
    /** DOCUMENTATION */
});

Route::match(['get', 'post'], 'v2/csrf-check', fn () => response()->json(['ok' => true]));

Route::prefix('v2')->group(function () {
    /** DOCUMENTATION */
    Route::get('/docs/{service}', function (string $service) {
        $map = [
            'phone-verify'    => asset('/docs/v2/phone-verify.yaml'),
            'data-append'    => asset('/docs/v2/data-append.yaml'),
            'soft-pull'    => asset('/docs/v2/soft-pull.yaml'),
        ];

        abort_unless(isset($map[$service]), 404);

        return view('swagger', [
            'title'   => ucwords(str_replace('-', ' ', $service)) . ' API Docs',
            'specUrl' => $map[$service],
        ]);
    });

    Route::redirect('/docs', '/v1/docs/softpull');
    /** DOCUMENTATION */
});



//Route::get('/v1/soft-pull', [\App\Http\Controllers\SoftPullController::class, 'runSoftPull']);
//
//Route::get('/v1/docs', function () {
//    return view('swagger');
//});

// SUPER ADMIN ONLY
Route::prefix('superAdmin')->group(function () {

    Route::get('/companies', function () {
        return view('superAdmin.companies.index');
    })->name('superAdmin.companies.index');

    Route::get('/companies/create', function () {
        return view('superAdmin.companies.create');
    })->name('superAdmin.companies.create');

    Route::get('/companies/{id}', function ($id) {
        return view('superAdmin.companies.show', compact('id'));
    })->name('superAdmin.companies.show');

});