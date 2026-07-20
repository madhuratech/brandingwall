<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Company;

$u = User::where('phone_number', 'like', '%8270589086%')->get();
echo "Users with phone 8270589086:\n";
foreach ($u as $user) {
    $role = isset($user->role) ? $user->role : 'N/A';
    echo "ID: {$user->id}, Name: {$user->name}, Role: {$role}\n";
}

$c = Company::where('phone_number', 'like', '%8270589086%')->get();
echo "Companies with phone 8270589086:\n";
foreach ($c as $comp) {
    echo "ID: {$comp->id}, Name: {$comp->company_name}\n";
}
