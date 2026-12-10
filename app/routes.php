<?php

use ALF\Route;
use ALF\Request;

//Route::apiResource('/test', \App\controllers\TestController::class)->withoutCsrf();

Route::group(function() {
    Route::resource('/test', \App\controllers\TestController::class);
})->guard(\App\guards\ExampleGuard::class);

\ALF\Auth::loadRoutes();

Route::fallback(\App\controllers\TestController::class, 'index');