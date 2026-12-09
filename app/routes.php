<?php

use ALF\Route;
use ALF\Request;

Route::get('/', \App\controllers\TestController::class, 'index');
Route::get('/test/{test}', \App\controllers\TestController::class, 'show');