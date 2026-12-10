<?php
/**
 * Custom autoloader: directories lowercase, class files PascalCase.
 *
 * App\Validations\Rules\StrongPassword  -> app/validations/rules/StrongPassword.php
 * ALF\Controllers\AuthController        -> packages/wijnandmet/alfphp-framework/src/controllers/AuthController.php
 *
 * Geregistreerd via composer.json "autoload.files" — draait automatisch
 * na `composer install` / `composer dump-autoload`.
 */

spl_autoload_register(function (string $class): void {
    $map = [
        'App\\' => __DIR__ . '/app/',
        'ALF\\' => __DIR__ . '/packages/wijnandmet/alfphp-framework/src/',
    ];

    foreach ($map as $prefix => $baseDir) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $relative = substr($class, strlen($prefix));
        $parts = explode('\\', $relative);
        $file = array_pop($parts);
        $dir = strtolower(implode('/', $parts));

        $path = $baseDir . ($dir !== '' ? $dir . '/' : '') . $file . '.php';

        if (is_file($path)) {
            require $path;
        }
        return;
    }
}, true, true);
