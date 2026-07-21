<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$banners = DB::table('banners')->get();
echo "--- ALL BANNERS ---\n";
foreach ($banners as $b) {
    echo "- ID: {$b->id}, Title: {$b->title}, user_id: " . ($b->user_id ?? 'NULL') . ", display_count: {$b->display_count}\n";
}
