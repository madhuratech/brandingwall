<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'Tester@gmail.com';
$user = User::withTrashed()->where('email', $email)->first();

if (!$user) {
    echo "USER NOT FOUND in database!\n";
    
    // Let's print a few users to see what emails exist
    echo "\nSample Users in Database:\n";
    foreach (User::withTrashed()->take(10)->get() as $u) {
        echo "- ID: {$u->id}, Email: {$u->email}, Deleted: " . ($u->deleted_at ? 'Yes' : 'No') . "\n";
    }
} else {
    echo "USER FOUND!\n";
    echo "ID: " . $user->id . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Status: " . $user->status . "\n";
    echo "Account Type: " . $user->account_type . "\n";
    echo "Email Verified At: " . ($user->email_verified_at ?: 'NULL') . "\n";
    echo "Deleted At: " . ($user->deleted_at ?: 'NULL') . "\n";
    
    $passwordTest = 'Test@002';
    $check = Hash::check($passwordTest, $user->password);
    echo "Password check for '{$passwordTest}': " . ($check ? "MATCH" : "FAIL") . "\n";
    echo "Password hash in DB: " . $user->password . "\n";
}
