<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\FlashSale;
use App\Models\FlashSaleLevel;

$level = FlashSaleLevel::where('discount_type', 'no_price')->first();
if ($level) {
    $fs = FlashSale::find($level->flash_sale_id);
    echo "Found Flash Sale with no_price level:\n";
    echo "- ID: {$fs->id}, Title: {$fs->title}\n";
    echo "- Level ID: {$level->id}, Name: {$level->name}, Discount Type: {$level->discount_type}\n";
} else {
    echo "No flash sale with no_price level found.\n";
}
