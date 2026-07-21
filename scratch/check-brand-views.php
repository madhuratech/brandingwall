<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;
use App\Models\User;

$brand = User::where('email', 'Tester@gmail.com')->first();
if ($brand) {
    echo "Brand ID: {$brand->id}\n";
    $views = DB::table('brand_views')->where('brand_id', $brand->id)->first();
    echo "brand_views row: " . json_encode($views) . "\n";
    $banners = DB::table('banners')->where('user_id', $brand->id)->get();
    echo "banners count: " . $banners->count() . "\n";
    foreach ($banners as $b) {
        echo "- Banner ID: {$b->id}, title: {$b->title}, display_count: {$b->display_count}\n";
    }
} else {
    echo "Tester@gmail.com not found.\n";
}
