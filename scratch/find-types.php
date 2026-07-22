<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\FlashSale;
use App\Models\FlashSaleLevel;

foreach (['percentage', 'fixed', 'combo', 'no_price'] as $type) {
    $level = FlashSaleLevel::where('discount_type', $type)->first();
    if ($level) {
        $fs = FlashSale::find($level->flash_sale_id);
        echo "Type: {$type} -> Flash Sale ID: {$fs->id}, Title: {$fs->title}, Level ID: {$level->id}\n";
    } else {
        echo "Type: {$type} -> NOT FOUND\n";
    }
}
