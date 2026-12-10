<?php

use ALF\Routes\Route;

//Route::apiResource('/test', \App\Controllers\TestController::class)->withoutCsrf();

Route::group(function() {
    Route::resource('/test', \App\Controllers\TestController::class);
})->guard(\App\Guards\ExampleGuard::class);

\ALF\Auth::loadRoutes();

Route::fallback(\App\Controllers\TestController::class, 'index');