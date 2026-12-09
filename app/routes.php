<?php

use ALF\Route;
use ALF\Request;

Route::get('/', \App\controllers\TestController::class, 'index');
Route::post('/test/create', \App\controllers\TestController::class, 'store');
Route::get('/test/create', \App\controllers\TestController::class, 'create');
Route::get('/test/{test}', \App\controllers\TestController::class, 'show');