<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\Admin\ZoneDataTable;
use App\Models\{
    City,
    Country,
    State,
    Zone
};

class ZoneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(ZoneDataTable $dataTable)
    {
        return $dataTable->render("admin.zone.index");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $model = new Zone();
        $city = City::where('city_id', $request->city_id)->first();
        return view('admin.zone.create', ['model' => $model, 'city' => $city]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required',            
            'state_id' => 'required',
            'city_id' => 'required',
            'zone_name' => 'required|max:150',
            'pincode' => 'required|max:10',
        ]);

        $model = new Zone();
        $model = $model->fill($request->all());
        $model->save();
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.'.zone.index')->with('success', 'Zone has been created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $model = Zone::where('zone_id', $id)->first();
        $htmlContent = view('admin.zone.view', ['model' => $model])->render();
        return response()->json(['htmlContent' => $htmlContent, 'title' => "Zone Details"]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $model = Zone::where('zone_id', $id)->first();
        $city = City::find($model->city_id);
        return view('admin.zone.edit', ['model' => $model, 'city' => $city]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'country_id' => 'required',            
            'state_id' => 'required',
            'city_id' => 'required',
            'zone_name' => 'required|max:150',
            'pincode' => 'required|max:10',
        ]);

        $model = Zone::where('zone_id', $id)->first();
        $model = $model->fill($request->all());
        $model->save();
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.'.zone.index')->with('success', 'Zone has been updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $model = Zone::where('zone_id', $id)->first();

        if (!$model) {
            return response()->json([
                'message' => 'Zone not found.'
            ], 404);
        }

        $model->delete();

        return response()->json([
            'message' => 'Zone has been deleted successfully.'
        ], 200);
    }

    /**
     * Validate the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request     
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request)
    {
        Zone::whereIn('zone_id', $request->id)->update(['status' => $request->action]);
        return response()->json(['message' => 'Status has been updated'], HTTP_SUCCESS);
    }  
}
