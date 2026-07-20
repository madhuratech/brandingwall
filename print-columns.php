<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "Table evouchers columns:\n";
print_r(Schema::getColumnListing('evouchers'));
