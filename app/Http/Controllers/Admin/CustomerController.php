<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\CustomerDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CustomerRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use DB;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function index(CustomerDataTable $dataTable)
    {
      
        return $dataTable->render('admin.customer.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = new User;
        return view('admin.customer.create', ['model' => $model]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   public function store(CustomerRequest $request)
    {
        // Start database transaction
        DB::beginTransaction();

        try {
            // Create the user
            $user = new User();
            $user->fill($request->all());
            $user->password = Hash::make($request->password);
            $user->dob = date(DB_DATE_FORMAT, strtotime($request->dob));
            $user->is_agreed = 1;
            $user->save();

            // Only create company if account_type is for company (assuming 2 is company type)
            if ($request->account_type == 2) {
                $company = new Company();
                $company->user_id = $user->id;
                $company->company_name = $request->name; // Using user's name as default company name
                $company->email = $user->email;
                $company->phone_number = $user->phone_number;
                $company->status = ITEM_STATUS_ACTIVE; // Assuming you have this constant
                $company->steps_completed = 3; // Initial step completed
                $company->save();
            }

            // Commit transaction
            DB::commit();

            return redirect()
                ->route(ADMIN_ROUTE_NAME_PREFIX . '.customer.index')
                ->with('success', 'Customer has been created successfully');

        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Error creating customer: ' . $e->getMessage());
        }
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
        $htmlContent = view('admin.customer.view', ['model' => $model])->render();
        return response()->json(['htmlContent' => $htmlContent, 'title' => "Customer Details"]);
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
        return view('admin.customer.edit', ['model' => $model]);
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
            $model->account_type = 1;
        }
        $model->dob = date(DB_DATE_FORMAT, strtotime($request->dob));
        $model->save();
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX . '.customer.index')->with('success', 'Customer info has been updated.');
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