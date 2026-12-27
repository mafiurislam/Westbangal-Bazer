<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Auto-create required writable directories on fresh Git deployments (e.g. Hostinger)
$requiredDirs = [
    __DIR__.'/../bootstrap/cache',
    __DIR__.'/../storage/app/public',
    __DIR__.'/../storage/framework/cache/data',
    __DIR__.'/../storage/framework/sessions',
    __DIR__.'/../storage/framework/views',
    __DIR__.'/../storage/logs',
];

foreach ($requiredDirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Auto-create .env from .env.example and generate APP_KEY on first boot if missing
$envPath = __DIR__.'/../.env';
$examplePath = __DIR__.'/../.env.example';
if (! file_exists($envPath) && file_exists($examplePath)) {
    @copy($examplePath, $envPath);
}

if (file_exists($envPath) && is_writable($envPath)) {
    $envContent = (string) @file_get_contents($envPath);
    if (preg_match('/^APP_KEY=\s*$/m', $envContent)) {
        $generatedKey = 'base64:'.base64_encode(random_bytes(32));
        $updatedEnv = preg_replace('/^APP_KEY=\s*$/m', 'APP_KEY='.$generatedKey, $envContent, 1);
        if ($updatedEnv !== null) {
            @file_put_contents($envPath, $updatedEnv, LOCK_EX);
        }
    }
}

// Ensure SQLite file exists before Laravel boots if SQLite is used
$sqlitePath = __DIR__.'/../database/database.sqlite';
if (! file_exists($sqlitePath) && is_writable(dirname($sqlitePath))) {
    @touch($sqlitePath);
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
