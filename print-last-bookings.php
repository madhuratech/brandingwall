<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\FlashSaleBooking;

$bookings = FlashSaleBooking::orderBy('id', 'desc')->take(5)->get();
foreach ($bookings as $b) {
    echo "Booking ID: {$b->id}\n";
    echo "Phone: {$b->phone}\n";
    echo "Customer Name: {$b->customer_name}\n";
    echo "Created At: {$b->created_at}\n";
    echo "-------------------------\n";
}
