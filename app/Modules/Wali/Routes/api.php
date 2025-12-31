<?php

use Illuminate\Support\Facades\Route;
use Modules\Wali\Controllers\SettingsController;

Route::middleware('auth:sanctum')->prefix('wali')->group(function () {
    Route::post('/settings/notification', [SettingsController::class, 'updateNotification']);
    Route::post('/logout', [SettingsController::class, 'logout']);
    Route::delete('/delete-account', [SettingsController::class, 'deleteAccount']);
});
