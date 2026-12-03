<?php

use App\Http\Controllers\Api\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/track/{trackingNumber}', [TrackingController::class, 'show'])
    ->name('api.track');
