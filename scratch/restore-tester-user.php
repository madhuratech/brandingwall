<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$email = 'Tester@gmail.com';
$user = User::withTrashed()->where('email', $email)->first();

if ($user && $user->deleted_at !== null) {
    echo "Restoring user: {$email} (ID: {$user->id})...\n";
    $user->restore();
    echo "User restored successfully! deleted_at is now: " . ($user->fresh()->deleted_at ?: 'NULL') . "\n";
} else {
    echo "User not found or is not deleted.\n";
}
