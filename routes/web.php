<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// All routes are handled by Vue SPA
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
