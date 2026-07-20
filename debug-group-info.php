<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$groups = DB::select("
    SELECT g.id, g.name, COUNT(m.id) as member_count, 
           MAX(c.company_name) as company_name, 
           MAX(c.address_line_1) as address,
           MAX(c.state_id) as state_id,
           MAX(c.city_id) as city_id,
           MAX(c.pincode) as pincode,
           MAX(u.name) as user_name
    FROM groups g
    LEFT JOIN members m ON m.group_id = g.id
    LEFT JOIN companies c ON c.id = m.company_id
    LEFT JOIN users u ON u.id = c.user_id
    GROUP BY g.id, g.name
    HAVING member_count > 0
    LIMIT 10
");
print_r($groups);
