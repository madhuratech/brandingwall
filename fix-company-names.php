<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\FlashSale;
use App\Models\Company;

// Get first valid company
$firstCompany = Company::first();

if ($firstCompany) {
    // Get all flash sales with invalid company IDs
    $invalidFlashSales = FlashSale::whereNotIn('user_id', Company::pluck('id'))
        ->orWhereNull('user_id')
        ->orWhere('user_id', 0)
        ->get();
    
    $count = $invalidFlashSales->count();
    
    if ($count > 0) {
        // Update them with the first valid company ID
        FlashSale::whereNotIn('user_id', Company::pluck('id'))
            ->orWhereNull('user_id')
            ->orWhere('user_id', 0)
            ->update(['user_id' => $firstCompany->id]);
        
        echo "<h2>Fix Completed!</h2>";
        echo "<p>Updated <strong>{$count}</strong> flash sales with company: <strong>{$firstCompany->company_name}</strong> (ID: {$firstCompany->id})</p>";
        echo "<p><a href='/admin/flashsales' target='_blank'>Click here to view the fixed Flash Sales page</a></p>";
    } else {
        echo "<h2>No Issues Found!</h2>";
        echo "<p>All flash sales already have valid company IDs.</p>";
    }
} else {
    echo "<h2>Error!</h2>";
    echo "<p>No companies found in the database. Please add a company first.</p>";
}
?>