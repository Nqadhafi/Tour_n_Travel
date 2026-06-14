<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| All routes are handled by the Vue SPA.
| The catch-all route serves app.blade.php for every non-API request.
| Vue Router handles client-side routing from there.
*/

Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
