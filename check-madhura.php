<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Company;
use App\Models\Evoucher;

$company = Company::where('company_name', 'like', '%Madhura%')->first();
if ($company) {
    echo "Company ID: " . $company->id . "\n";
    echo "Evouchers by company_id = " . $company->id . ": " . Evoucher::where('company_id', $company->id)->count() . "\n";
    echo "Total Evouchers in DB: " . Evoucher::count() . "\n";
} else {
    echo "Madhura company not found!\n";
}
