<?php

// Redirect root to dashboard or login
\Illuminate\Support\Facades\Route::get('/', function () {
    return \auth()->check() ? \redirect('/dashboard') : \redirect('/login');
});
// Installer routes
\Illuminate\Support\Facades\Route::get('/install', [\App\Http\Controllers\InstallController::class, 'index'])->name('install.index');
\Illuminate\Support\Facades\Route::post('/install/mode', function (\Illuminate\Http\Request $request) {
    $request->validate(['mode' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN_GUIDED_WEB_VPS_SERVER_LOCAL_TEST_632b12fe']]);
    $request->session()->put('install.mode', $request->string('mode')->toString());
    return \redirect()->route('install.requirements');
})->name('install.mode');
\Illuminate\Support\Facades\Route::get('/install/requirements', [\App\Http\Controllers\InstallController::class, 'requirements'])->name('install.requirements');
\Illuminate\Support\Facades\Route::get('/install/database', [\App\Http\Controllers\InstallController::class, 'database'])->name('install.database');
\Illuminate\Support\Facades\Route::post('/install/database', [\App\Http\Controllers\InstallController::class, 'saveDatabase'])->name('install.saveDatabase');
\Illuminate\Support\Facades\Route::get('/install/setup', [\App\Http\Controllers\InstallController::class, 'setup'])->name('install.setup');
\Illuminate\Support\Facades\Route::post('/install/run', [\App\Http\Controllers\InstallController::class, 'install'])->name('install.run');
\Illuminate\Support\Facades\Route::get('/install/complete', [\App\Http\Controllers\InstallController::class, 'complete'])->name('install.complete');
\Illuminate\Support\Facades\Route::post('/install/complete/snapshot', [\App\Http\Controllers\InstallController::class, 'createInitialSnapshot'])->name('install.complete.snapshot');
// Public lead capture web forms
\Illuminate\Support\Facades\Route::get('/forms/{api_key}', [\App\Http\Controllers\Api\WebFormController::class, 'show'])->name('forms.show');
\Illuminate\Support\Facades\Route::post('/forms/{api_key}', [\App\Http\Controllers\Api\WebFormController::class, 'submit'])->middleware('throttle:10,1')->name('forms.submit');
// Public buyer portal (no auth)
\Illuminate\Support\Facades\Route::get('/p/{slug}', [\App\Http\Controllers\BuyerPortalController::class, 'show'])->name('buyer-portal.show');
\Illuminate\Support\Facades\Route::post('/p/{slug}/register', [\App\Http\Controllers\BuyerPortalController::class, 'register'])->middleware('throttle:10,1')->name('buyer-portal.register');
\Illuminate\Support\Facades\Route::get('/p/{slug}/registered', [\App\Http\Controllers\BuyerPortalController::class, 'registered'])->name('buyer-portal.registered');
\Illuminate\Support\Facades\Route::get('/p/{slug}/properties', [\App\Http\Controllers\BuyerPortalController::class, \App\Support\Constants::ENUM_PROPERTIES])->name('buyer-portal.properties');
// Offline fallback (PWA)
\Illuminate\Support\Facades\Route::get('/offline', fn() => \view('offline'))->name('offline');
// 2FA challenge routes (no auth required — user not yet authenticated)
\Illuminate\Support\Facades\Route::get('/two-factor/challenge', [\App\Http\Controllers\TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
\Illuminate\Support\Facades\Route::post('/two-factor/verify', [\App\Http\Controllers\TwoFactorController::class, 'verify'])->name('two-factor.verify')->middleware('throttle:5,1');
// Calendar iCal feed (no auth — uses token)
\Illuminate\Support\Facades\Route::get('/calendar/feed/{token}.ics', [\App\Http\Controllers\CalendarSyncController::class, 'icalFeed'])->name('calendar.feed');
// SSO routes (no auth required — user is logging in)
\Illuminate\Support\Facades\Route::get('/sso/{driver}/redirect', [\App\Http\Controllers\SsoController::class, 'redirect'])->name('sso.redirect');
\Illuminate\Support\Facades\Route::match(['get', 'post'], '/sso/{driver}/callback', [\App\Http\Controllers\SsoController::class, 'callback'])->name('sso.callback');
// Guest routes
\Illuminate\Support\Facades\Route::middleware('guest')->group(function () {
    \Illuminate\Support\Facades\Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    \Illuminate\Support\Facades\Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])->middleware('throttle:5,1');
    \Illuminate\Support\Facades\Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    \Illuminate\Support\Facades\Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register'])->middleware('throttle:5,1');
    \Illuminate\Support\Facades\Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    \Illuminate\Support\Facades\Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:5,1');
    \Illuminate\Support\Facades\Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    \Illuminate\Support\Facades\Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update')->middleware('throttle:5,1');
});
// Authenticated routes
\Illuminate\Support\Facades\Route::middleware(['auth', 'tenant', 'require2fa', 'workspace.setup'])->group(function () {
    require base_path('routes/web/login-3.php');
    require base_path('routes/web/tag-4.php');
    require base_path('routes/web/list-5.php');
});
