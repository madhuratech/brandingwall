<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CustomerRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
Use DB;
use App\Models\{
    Company,
    State,
    LeadCost
};

use App\DataTables\Admin\LeadCostDataTable;

class LeadCostController extends Controller
{
    public function index(LeadCostDataTable $dataTable)
    {
       
        return $dataTable->render('admin.lead_cost.index');
    }
    public function create()
    {        
        
        $companyList = Company::dropdown();
       
        return view('admin.lead_cost.create', [ 'companyList' => $companyList]);
    }
    public function save_commision(Request $request)
    {
       
        $client_id = explode('-', $request->brand_name); 
        
        if(!DB::table('lead_costs')->where('client_id',$client_id[0])->first()){
            $model = DB::table('lead_costs')->insert(
                    ['client_id'      => $client_id[0] ,
                     'client_name'    => $client_id[1], 
                     'response_commission_amt' => $request->response_commission_amt, 
                     'transaction_completed_amt' => $request->transaction_completed_amt
                    ]);

            if($model){
                    return redirect('/admin/lead_cost')->with('success', 'Lead Cost has been created'); 
            }
        }else{
            return redirect('/admin/lead_cost')->with('error', 'Record Already Exists'); 
        }
            

    }
    public function destroy($id)
    {
        DB::table('lead_costs')->where('id', $id)->delete();
        //return redirect('/admin/lead_cost')->with('success', 'Lead Cost has been created'); 
         return response()->json(['message' => 'Status has been updated'], HTTP_SUCCESS);
    }
}
    
