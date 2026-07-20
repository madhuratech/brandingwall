<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
print_r(DB::select('SHOW TABLES LIKE "states"'));
print_r(DB::select('SHOW COLUMNS FROM states'));
