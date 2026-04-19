<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    Illuminate\Support\Facades\DB::connection()->getPdo();
    echo "Connected successfully to " . Illuminate\Support\Facades\DB::connection()->getDatabaseName() . "\n";
    $tables = Illuminate\Support\Facades\DB::select('SHOW TABLES');
    print_r($tables);
} catch (\Exception $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
