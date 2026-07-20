<?php

namespace App\Http\Controllers;

use App\Services\ImageUploadService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{
    Package,
    Transaction
};
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $packages = Package::where('status', ITEM_STATUS_ACTIVE)->get();
        return view('user.dashboard.package.index', ['packages' => $packages]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function subscribe($packageId, Request $request)
    {
        $package = Package::where('package_id', $packageId)->first();
        if($request->isMethod('get')) {
            
            return view('user.dashboard.package.subscribe', ['package' => $package]);
        }
        $user = Auth::guard('web')->user();
        $model = new Transaction();
        $model = $model->fill($request->all());
        $model->package_id = $package->getKey();
        $model->user_id = $user->getKey();
        $model->paid_datetime = date(DB_DATETIME_FORMAT);
        $model->amount_paid = $package->amount;
        $model->package_name = $package->package_name;
        $model->validity_days = $package->validity_days;
        $model->post_count = $package->post_count;
        if ($request->hasFile('transaction_file')) {
            $model->transaction_file = ImageUploadService::upload($request->file('transaction_file'), 'transaction-files');
        }        
        $model->post_count = $package->post_count;
        $model->save();
        return redirect()->route(USER_ROUTE_NAME_PREFIX.'.dashboard.transaction.index')->with('success', 'Your Request has been sent. We will you activate your plan ASAP.');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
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
}
