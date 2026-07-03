<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {

        $zones = Zone::dropdown();
        return view('user.dashboard.index', ['zones' => $zones]);
    }
}
