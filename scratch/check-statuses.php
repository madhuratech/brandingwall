<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$statuses = DB::table('flash_sale_bookings')->select('status', DB::raw('count(*) as cnt'))->groupBy('status')->get();
echo "--- BOOKING STATUSES ---\n";
foreach ($statuses as $s) {
    echo "- Status: {$s->status}, Count: {$s->cnt}\n";
}
