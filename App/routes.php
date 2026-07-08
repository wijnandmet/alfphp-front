<?php

use ALF\Route;
use ALF\Request;

Route::get('/', \App\Controllers\TestController::class, 'index');