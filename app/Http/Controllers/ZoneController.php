<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Zone;

class ZoneController extends Controller
{
    public function zoneUpdate(Request $request) 
    {
        $request->session()->put('zone_id', $request->zone_id);
        $request->session()->flash('from_zone_update', true);

        $zone = Zone::where('zone_id', $request->zone_id)->first();
        $locationName = '';
        if ($zone) {
            $locationName = explode(' - ', $zone->zone_name)[0];
            $locationName = explode(' / ', $locationName)[0];
        }

        $previousUrl = url()->previous();
        
        // If the user was on a specific flash sale offer page, keep them there
        if ($previousUrl && (
            (str_contains($previousUrl, '/flashsale/') && !str_contains($previousUrl, '/flashsales')) ||
            preg_match('#/flashsales/[a-zA-Z0-9_-]+#', parse_url($previousUrl, PHP_URL_PATH)) ||
            str_contains($previousUrl, '/brandflashsale/')
        )) {
            return redirect($previousUrl);
        }

        return redirect()->route('user.flashsales.index', $locationName ? ['location' => $locationName] : []);
    }

    public function zoneSearch(Request $request)
    {
        $arrayZones =  Zone::where('zones.status', ITEM_STATUS_ACTIVE)
        ->join('cities', 'zones.city_id', '=', 'cities.id')
        ->when($request->q, function($query) use($request) {
            return $query->where('zones.zone_name', 'like', "%$request->q%")->orWhere('cities.city_name', 'like', "%$request->q%");
        })
        ->orderBy('zones.zone_name')
        ->select(DB::raw("CONCAT(zone_name, ' - ', cities.city_name) AS text"), 'zone_id as value')
        ->get()
        ->toArray();
        return response()->json($arrayZones);
    }
}
