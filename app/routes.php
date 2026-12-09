<?php

use ALF\Route;
use ALF\Request;

//Route::apiResource('/test', \App\controllers\TestController::class);

Route::group(function() {
    Route::resource('/test', \App\controllers\TestController::class);
})->prefix('/cms')->guard(\App\guards\ExampleGuard::class);