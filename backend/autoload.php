<?php
// KolkataCommercials Custom PSR-4 Autoloader
// Maps App\* Namespace to the lowercase subdirectory layout (e.g., App\Controllers\AuthController -> controllers/AuthController.php)

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);

    // Split class paths into directories and className
    $parts = explode('\\', $relative_class);
    $className = array_pop($parts);
    $subDirs = array_map('strtolower', $parts); // Lowercase the directory structure

    $path = $base_dir;
    if (!empty($subDirs)) {
        $path .= implode('/', $subDirs) . '/';
    }
    $path .= $className . '.php';

    // Load file if present
    if (file_exists($path)) {
        require_once $path;
    }
});

// Load Composer libraries if present
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}
