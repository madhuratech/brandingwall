<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$u = User::find(175);
if ($u) {
    echo "User 175 - Name: {$u->name}, Phone: {$u->phone_number}\n";
}
$u2 = User::find(176);
if ($u2) {
    echo "User 176 - Name: {$u2->name}, Phone: {$u2->phone_number}\n";
}
