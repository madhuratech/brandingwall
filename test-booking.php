<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\FlashSaleBooking;
use App\Models\FlashSale;
use App\Jobs\SendBookingNotifications;

// Get a valid flash sale for testing (one from company 175 - Madhura Tech)
$flashSale = FlashSale::with('levels')
    ->where('user_id', 175)
    ->where('is_active', true)
    ->whereHas('levels')
    ->latest()
    ->first();

if (!$flashSale) {
    echo 'ERROR: No active flash sale found for company 175' . PHP_EOL;
    exit(1);
}

$level = $flashSale->levels->first();

echo '=== TEST BOOKING ===' . PHP_EOL;
echo 'Flash Sale : ' . $flashSale->title . ' (ID: ' . $flashSale->id . ')' . PHP_EOL;
echo 'Offer ID   : ' . $flashSale->offer_id . PHP_EOL;
echo 'Level      : ' . $level->name . ' (ID: ' . $level->id . ')' . PHP_EOL;
echo 'Discount   : ' . $level->discount_type . PHP_EOL;
echo 'Offer Price: ' . $level->offer_price . PHP_EOL;
echo 'Actual Price: ' . $level->actual_price . PHP_EOL;
echo 'Offer Text : ' . $level->offer_text . PHP_EOL;
echo '' . PHP_EOL;

// Create a test booking
$bookingRef = 'TEST-' . strtoupper(substr(md5(uniqid()), 0, 8));
$booking = FlashSaleBooking::create([
    'flash_sale_id'       => $flashSale->id,
    'flash_sale_level_id' => $level->id,
    'customer_name'       => 'Test Customer',
    'phone'               => '8270589086',
    'quantity'            => 1,
    'status'              => 'pending',
    'payment_status'      => 'pending',
    'total_amount'        => $level->offer_price ?? $level->actual_price ?? 0,
    'booking_reference'   => $bookingRef,
    'booking_date'        => now(),
    'company_user_id'     => $flashSale->user_id,
]);

echo 'Created Booking ID: ' . $booking->id . PHP_EOL;
echo 'Dispatching SendBookingNotifications job...' . PHP_EOL;

SendBookingNotifications::dispatch($booking->id);

echo 'Job dispatched successfully! Watch the queue listener for results.' . PHP_EOL;
echo 'Check logs at: storage/logs/laravel.log' . PHP_EOL;
