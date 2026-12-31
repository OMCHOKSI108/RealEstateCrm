<?php

\Illuminate\Support\Facades\Route::get('/settings/snapshots', fn() => \redirect()->route('settings.index', ['tab' => \App\Support\Constants::ENUM_SYSTEM]))->name('settings.snapshots.index');
\Illuminate\Support\Facades\Route::get('/settings/snapshots/{snapshot}/status', [\App\Http\Controllers\UpdateController::class, 'snapshotStatus'])->name('settings.snapshots.status');
\Illuminate\Support\Facades\Route::post('/settings/snapshots', [\App\Http\Controllers\UpdateController::class, 'createSnapshot'])->name('settings.snapshots.create');
\Illuminate\Support\Facades\Route::post('/settings/snapshots/{snapshot}/restore', [\App\Http\Controllers\UpdateController::class, 'restoreManualSnapshot'])->name('settings.snapshots.restore');
\Illuminate\Support\Facades\Route::delete('/settings/snapshots/{snapshot}', [\App\Http\Controllers\UpdateController::class, 'deleteManualSnapshot'])->name('settings.snapshots.delete');
// API Logs
\Illuminate\Support\Facades\Route::get('/settings/api-logs', [\App\Http\Controllers\SettingsController::class, 'apiLogs'])->name('settings.apiLogs');
// Factory Reset
\Illuminate\Support\Facades\Route::post('/settings/factory-reset', [\App\Http\Controllers\SettingsController::class, 'factoryReset'])->name('settings.factoryReset');
// Language Management
\Illuminate\Support\Facades\Route::get('/settings/languages', [\App\Http\Controllers\SettingsController::class, 'getLanguages'])->name('settings.getLanguages');
\Illuminate\Support\Facades\Route::post('/settings/languages/upload', [\App\Http\Controllers\SettingsController::class, 'uploadLanguageFile'])->name('settings.uploadLanguageFile');
\Illuminate\Support\Facades\Route::get('/settings/languages/{code}', [\App\Http\Controllers\SettingsController::class, 'getLanguageFile'])->name('settings.getLanguageFile');
\Illuminate\Support\Facades\Route::put('/settings/languages/{code}', [\App\Http\Controllers\SettingsController::class, 'saveLanguageFile'])->name('settings.saveLanguageFile');
// Buyer Portal Settings
\Illuminate\Support\Facades\Route::put('/settings/buyer-portal', [\App\Http\Controllers\BuyerPortalSettingsController::class, \App\Support\Constants::ENUM_UPDATE])->name('settings.updateBuyerPortal');
// Webhook Integration Recipes
\Illuminate\Support\Facades\Route::get('/webhooks/recipes', [\App\Http\Controllers\WebhookRecipeController::class, 'index'])->name('webhooks.recipes');
// Error / Bug Reports
\Illuminate\Support\Facades\Route::get('/error-logs', [\App\Http\Controllers\ErrorLogController::class, 'index'])->name('error-logs.index');
\Illuminate\Support\Facades\Route::delete('/error-logs/clear', [\App\Http\Controllers\ErrorLogController::class, 'clear'])->name('error-logs.clear');
\Illuminate\Support\Facades\Route::get('/error-logs/{id}', [\App\Http\Controllers\ErrorLogController::class, 'show'])->name('error-logs.show');
\Illuminate\Support\Facades\Route::patch('/error-logs/{id}/toggle', [\App\Http\Controllers\ErrorLogController::class, 'toggleResolved'])->name('error-logs.toggle');
\Illuminate\Support\Facades\Route::get('/error-logs/{id}/export', [\App\Http\Controllers\ErrorLogController::class, 'export'])->name('error-logs.export');
