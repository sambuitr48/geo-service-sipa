<?php
use App\Http\Controllers\Api\LocationController;
use Illuminate\Support\Facades\Route;

Route::middleware('gateway.user')->group(function () {
    Route::post('/user/location', [LocationController::class, 'store']);
    Route::get('/user/location/last', [LocationController::class, 'last']);
});

