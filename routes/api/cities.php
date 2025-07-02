<?php

use App\Http\Controllers\CityController;

Route::group([
    'prefix' => 'cities'
], function () {
    Route::get('/', [CityController::class, 'index']);
});