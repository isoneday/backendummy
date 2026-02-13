<?php

use App\Http\Controllers\Api\WorkshopController;
use App\Http\Controllers\Api\WorkshopRegistrationController;
use Illuminate\Support\Facades\Route;

Route::prefix('workshop')->group(function (): void {
    Route::get('/info', [WorkshopController::class, 'info']);
    Route::get('/registrations', [WorkshopRegistrationController::class, 'index']);
    Route::post('/registrations', [WorkshopRegistrationController::class, 'store']);
    Route::put('/registrations/{registration}', [WorkshopRegistrationController::class, 'update']);
    Route::delete('/registrations/{registration}', [WorkshopRegistrationController::class, 'destroy']);
});
