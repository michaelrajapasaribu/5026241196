<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    $count = \Illuminate\Support\Facades\DB::table('barang')->count();
    echo "OK: table barang exists, rows: $count\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
