<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Company;
use App\Models\FlashSale;
use App\Http\Controllers\SupplierController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

$company = Company::where('company_name', 'like', '%Madhura Technologies%')->first();
if (!$company) {
    die("Madhura Technologies company not found!\n");
}

$user = User::find($company->user_id);
if (!$user) {
    die("User for company not found!\n");
}

$request = Request::create('/dashboard/supplier', 'GET');
app()->instance('request', $request);

Auth::guard('web')->login($user);
echo "Logged in as User ID: " . $user->id . " (" . $user->name . ")\n";
echo "Associated Company ID: " . $company->id . "\n";

$controller = app(SupplierController::class);
$response = $controller->index($request);

if ($response instanceof \Illuminate\View\View) {
    $flashSales = $response->getData()['flashSales'];
    echo "Controller returned view: " . $response->name() . "\n";
    echo "Flash sales passed to view: " . $flashSales->count() . "\n";
    foreach ($flashSales as $fs) {
        echo " - ID: " . $fs->id . ", Title: " . $fs->title . ", Owner ID: " . $fs->user_id . "\n";
    }
} else {
    echo "Controller did not return a View response.\n";
}
