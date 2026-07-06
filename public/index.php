<?php
use ALF\View;
use ALF\Route;

try {
    require_once './vendor/autoload.php';
    env(null, parse_ini_file('.env'));
    \ALF\Languages::load();
    echo Route::load();
} catch (Exception $exception) {
    http_response_code(404);
    echo view('errors/404')->with(['error' => exception_to_error($exception)])->render();
    exit;
}

register_shutdown_function('shutdown');