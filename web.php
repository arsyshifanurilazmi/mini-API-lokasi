
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;

Route::get('/', function () {
    return view('location_form');
});

Route::get('/location', [LocationController::class, 'getLocation']);

