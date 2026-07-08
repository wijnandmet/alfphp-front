<?php

// Get the requested file
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$file = __DIR__ . '/public' . $path;

// Serve existing files directly
if (is_file($file)) {
	$mime = mime_content_type($file);

	header('Content-Type: ' . $mime);
	readfile($file);
	exit;
}

// Serve existing directories with index files
if (is_dir($file)) {
	$index = $file . '/index.php';

	if (is_file($index)) {
		require $index;
		exit;
	}
}

// Send everything else to the framework
require __DIR__ . '/public/index.php';