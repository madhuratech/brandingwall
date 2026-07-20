<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {

        $zones = Zone::dropdown();

        $brandScore = 0;
        $user = auth()->guard('web')->user();
        if ($user && in_array((int)$user->account_type, [2, 3])) {
            $brandScore = (int) DB::table('flash_sale_bookings')
                ->where('company_user_id', $user->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->sum('points');
        }

        return view('user.dashboard.index', ['zones' => $zones, 'brandScore' => $brandScore]);
    }
}
