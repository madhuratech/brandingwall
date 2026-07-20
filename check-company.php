<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Company;

foreach ([175, 176] as $id) {
    $c = Company::with('user')->find($id);
    if ($c) {
        echo "Company ID: {$c->id}\n";
        echo "Company Name: {$c->company_name}\n";
        echo "Phone Number: {$c->phone_number}\n";
        if ($c->user) {
            echo "  User Name: {$c->user->name}\n";
            echo "  User Phone: {$c->user->phone_number}\n";
        } else {
            echo "  User relation is null\n";
        }
    } else {
        echo "Company ID {$id} not found\n";
    }
}
