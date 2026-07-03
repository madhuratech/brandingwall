<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\Admin\CityDataTable;
use App\Models\{
    City,
    Country,
    State
};

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(CityDataTable $dataTable)
    {
        return $dataTable->render("admin.city.index");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $model = new City();
        $state = State::where('state_id', $request->state_id)->first();
        return view('admin.city.create', ['model' => $model, 'state' => $state]);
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
            'city_name' => 'required|max:150',
        ]);

        $model = new City();
        $model = $model->fill($request->all());
        $model->save();
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.'.city.index')->with('success', 'City has been created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $model = City::where('city_id', $id)->first();
        $htmlContent = view('admin.city.view', ['model' => $model])->render();
        return response()->json(['htmlContent' => $htmlContent, 'title' => "City Details"]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $model = City::where('city_id', $id)->first();
        $state = State::find($model->state_id);
        return view('admin.city.edit', ['model' => $model, 'state' => $state]);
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
            'city_name' => 'required|max:150',
        ]);

        $model = City::where('city_id', $id)->first();
        $model = $model->fill($request->all());
        $model->save();
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.'.city.index')->with('success', 'City has been updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Validate the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request     
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request)
    {
        City::whereIn('city_id', $request->id)->update(['status' => $request->action]);
        return response()->json(['message' => 'Status has been updated'], HTTP_SUCCESS);
    }  
}
