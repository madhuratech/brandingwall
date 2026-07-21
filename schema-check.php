<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

foreach (['evouchers', 'evoucher_booked'] as $table) {
    if (Schema::hasTable($table)) {
        echo "--- " . strtoupper($table) . " ---\n";
        print_r(array_column(DB::select("SHOW COLUMNS FROM $table"), 'Field'));
    } else {
        echo "--- " . strtoupper($table) . " (NOT FOUND) ---\n";
    }
}
