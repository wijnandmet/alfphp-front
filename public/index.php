<?php
declare(strict_types=1);

use ALF\Routes\Route;
use ALF\Languages;

try {
    require_once 'vendor/autoload.php';
    env(null, parse_ini_file('.env'));
    Languages::load();
    echo Route::load();
} catch (Exception $exception) {
	http_response_code(404);
   	echo view('errors/404')
        ->with(['error' => exception_to_error($exception)])
        ->render();
    exit;
}

register_shutdown_function('shutdown');