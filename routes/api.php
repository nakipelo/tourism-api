<?php

use Illuminate\Support\Facades\Route;
use YourVendor\TourismApi\Http\Controllers\TourismController;

Route::prefix('tourism')->group(function () {
    Route::get('/destinations', [TourismController::class, 'destinations']);
    Route::get('/destinations/{id}', [TourismController::class, 'destination']);
    Route::get('/attractions', [TourismController::class, 'attractions']);
    Route::get('/attractions/{id}', [TourismController::class, 'attraction']);
    Route::get('/hotels', [TourismController::class, 'hotels']);
    Route::get('/hotels/{id}', [TourismController::class, 'hotel']);
});
