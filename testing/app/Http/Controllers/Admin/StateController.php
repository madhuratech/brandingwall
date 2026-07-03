<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\Admin\StateDataTable;
use App\Models\{
    Country,
    State
};


class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(StateDataTable $dataTable)
    {
        return $dataTable->render('admin.state.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = new State;
        $countryList = Country::dropdown();
        return view('admin.state.create', ['model' => $model, 'countryList' => $countryList]);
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
            'state_name' => 'required|max:150',
            'code_alpha_2' => 'required|max:8',
            'capital' => 'required|max:150'
        ]);

        $model = new State;
        $model = $model->fill($request->all());
        $model->save();
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.'.state.index')->with('success', 'State has been created');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $model = State::whereStateId($id)->first();
        $htmlContent = view('admin.state.view', ['model' => $model])->render();
        return response()->json(['htmlContent' => $htmlContent, 'title' => "State Details"]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $model = State::whereStateId($id)->first();
        $countryList = Country::dropdown();
        return view('admin.state.edit', ['model' => $model, 'countryList' => $countryList]);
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
            'state_name' => 'required|max:150',
            'code_alpha_2' => 'required|max:8',
            'capital' => 'required|max:150'
        ]);

        $model = State::whereStateId($id)->first();
        $model = $model->fill($request->all());
        $model->save();
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.'.state.index')->with('success', 'State has been updated');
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
        State::whereIn('state_id', $request->id)->update(['status' => $request->action]);
        return response()->json(['message' => 'Status has been updated'], HTTP_SUCCESS);
    }  
}
