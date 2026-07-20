<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
echo "--- GROUPS ---\n";
print_r(array_column(DB::select('SHOW COLUMNS FROM groups'), 'Field'));
echo "\n--- COMPANIES ---\n";
print_r(array_column(DB::select('SHOW COLUMNS FROM companies'), 'Field'));
