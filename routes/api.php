<?php

use App\Http\Controllers\Api\VehicleAvailabilityController;
use Illuminate\Support\Facades\Route;

Route::get('/vehicles/availability', VehicleAvailabilityController::class);
