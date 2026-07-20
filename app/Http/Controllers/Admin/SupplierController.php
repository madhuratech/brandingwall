<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\SupplierDataTable;
use App\Http\Controllers\Controller;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\SupplierRequest;
use App\Models\Supplier;
use App\Models\User;
use DB;
use Illuminate\Support\Facades\File;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function index(SupplierDataTable $dataTable)
    {
      
        return $dataTable->render('admin.supplier.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = new Supplier;
        return view('admin.supplier.create', ['model' => $model]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SupplierRequest $request)
    {
        
        $user = new User();
        $user = $user->fill($request->all());
        $user->is_agreed = 1;
        $user->account_type = 3;
        $user->password = Hash::make($request->password);
      
        $user->save();

        $model = new Supplier();
        $model->user_id = $user->id;
        $model = $model->fill($request->all());  
        if ($request->hasFile('company_logo')) {
            $model->company_logo = ImageUploadService::upload($request->file('company_logo'), 'company-logo');
        }
        if ($request->hasFile('cover_img')) {
            $model->cover_img = ImageUploadService::upload($request->file('cover_img'), 'profile-cover');
        }
        $model->save();
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX . '.supplier.index')->with('success', 'Supplier has been created.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $model = User::where('user_id', $id)->first();
        $htmlContent = view('admin.supplier.view', ['model' => $model])->render();
        return response()->json(['htmlContent' => $htmlContent, 'title' => "Supplier Details"]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $model = User::where('user_id', $id)->first();
        return view('admin.supplier.edit', ['model' => $model]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CustomerRequest $request, $id)
    {
       
        $model = User::where('user_id', $id)->first();
        $model = $model->fill($request->except('password'));
        if (!$request->password && $request->password !== null) {
            $model->password = Hash::make($request->password);
        }
        if(!$request->account_type) {
            $model->account_type = 3;
        }
        $model->save();
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX . '.supplier.index')->with('success', 'Supplier info has been updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::where('user_id', $id)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Unable to delete user.'
            ], 404);
        }

        // Prevent deletion of currently logged-in Admin
        if (auth('admin')->check() && (auth('admin')->user()->email === $user->email || auth('admin')->id() === $user->id)) {
            return response()->json([
                'message' => 'You cannot delete the currently logged-in Admin.'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'message' => 'Brand deleted successfully.'
        ], HTTP_SUCCESS);
    }


    /**
     * Validate the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request     
     * @return \Illuminate\Http\Response
     */
    public function status(Request $request)
    {
        User::whereIn('user_id', $request->id)->update(['status' => $request->action]);
        return response()->json(['message' => 'Status has been updated'], HTTP_SUCCESS);
    }


    /**
     * Validate the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request     
     * @return \Illuminate\Http\Response
     */
    public function verify(Request $request)
    {
        User::where('user_id', $request->user_id)->update(['email_verified_at' => date('Y-m-d H:i:s')]);
        return redirect()->route('admin.customer.index')->with('success', 'User Email is verified');
    }
}