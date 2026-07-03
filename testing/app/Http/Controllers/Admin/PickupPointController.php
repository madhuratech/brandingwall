<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\PickupPoint;
use App\DataTables\Admin\PickupPointDataTable;

class PickupPointController extends Controller
{
    /**
     * Display the data table for pickup points.
     */
    public function index(PickupPointDataTable $dataTable)
    {
        return $dataTable->render('admin.pickup_point_master.index');
    }

    /**
     * Show the form to create a new pickup point.
     */
    public function create()
    {
        return view('admin.pickup_point_master.create');
    }

    /**
     * Save multiple pickup points.
     */
    public function save_pickup(Request $request)
    {
        $request->validate([
            'pickup_area' => 'required|array|min:1',
            'pickup_address' => 'required|array|min:1',
        ]);

        $data = [];
        foreach ($request->pickup_area as $index => $area) {
            $data[] = [
                'pickup_area' => $area,
                'pickup_address' => $request->pickup_address[$index],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('pickup_points')->insert($data);

        return redirect()->route('admin.pickup_point_master.index')
                         ->with('success', 'Pickup points added successfully!');
    }

    /**
     * Store multiple pickup points (alternate method).
     */
    public function store(Request $request)
    {
        $request->validate([
            'pickup_area' => 'required|array|min:1',
            'pickup_address' => 'required|array|min:1',
        ]);

        $data = [];
        foreach ($request->pickup_area as $index => $area) {
            $data[] = [
                'pickup_area' => $area,
                'pickup_address' => $request->pickup_address[$index],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('pickup_points')->insert($data);

        return redirect('/admin/pickup_point_master')
               ->with('success', 'Pickup points added successfully!');
    }

    public function checkExistingPickup(Request $request)
    {
        $pickup_area = $request->pickup_area;
        $pickup_address = $request->pickup_address;

        // Check if the combination exists in the database
        $exists = PickupPoint::where('pickup_area', $pickup_area)
                            ->where('pickup_address', $pickup_address)
                            ->exists();

        return response()->json(['exists' => $exists]);
    }
    /**
     * Delete a pickup point by ID.
     */
    public function edit($id)
    {
        
        $pickupPoint = PickupPoint::findOrFail($id);
        $pickupPoint->edit();
        return view('admin.pickup_point_master.edit', compact('pickupPoint'));
    }
    
    public function destroy($id)
    {
        $pickupPoint = PickupPoint::findOrFail($id); 
        $pickupPoint->delete();
        return response()->json(['success' => true, 'message' => 'Pickup point deleted successfully']);
    }
    
}
