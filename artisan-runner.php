<?php

// SECURITY: Only allow access when called manually
$allowed_ip = $_SERVER['REMOTE_ADDR'];
$server_ip = $_SERVER['SERVER_ADDR'];
if ($allowed_ip !== $server_ip) {
    http_response_code(403);
    exit('Access denied.');
}

// Adjust the Laravel base path relative to this script
$laravel_base = __DIR__ . '/../order-dev';

chdir($laravel_base);

require $laravel_base . '/vendor/autoload.php';
$app = require_once $laravel_base . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<pre>";

// Run config clear
$kernel->call('config:clear');
echo $kernel->output();

// Run config cache
$kernel->call('config:cache');
echo $kernel->output();

// Run optimize clear
$kernel->call('optimize:clear');
echo $kernel->output();

echo "</pre>";

?>