<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\{
Country,
City,
State,
User,
Company,
FlashSale
};
use DB;
class ProfileController extends Controller
{

    public function index(Request $request)
    {
        
       $flash_sale_test_data = FlashSale::limit(1)->get();
       
        foreach ($flash_sale_test_data as $value) {
            $company_id = Company::where('user_id',Auth::guard('web')->user()->id)->first();           
            
        }
        
        $model              = Auth::guard('web')->user();
      
        $countryList        = Country::dropdown();
        $stateList          = State::dropdown($model->country_id);
        $cityList           = City::dropdown($model->country_id, $model->state_id);
        if($model->account_type == 2){
            $company            = Company::where('user_id', $model->id)->first();       
           
            $totalProfileViews  = DB::table('brand_views')->where('brand_id', '=', $company->id)->pluck('profile_views_count');
            $totalFlashsales    = DB::table('flash_sales')->where('company_id', '=', $company->id)->count();
            $totalBooked        = DB::table('flash_sale_booked')->where('brand_id', '=', $company->id)->count();
            $totalFsViews       = DB::table('flashsale_views')->where('brand_id', '=', $company->id)->pluck('views_count');
        }else{
            $totalProfileViews = []; 
            $totalFlashsales = 0;
            $totalBooked =0;
            $totalFsViews = [];
        }
        
        
        $commission         = DB::table('companies as c')->where('c.user_id', '=', $model->id)
                                ->leftjoin('users','users.id','=','c.user_id')
                                ->leftjoin('lead_costs as l','l.client_id','=','c.id')
                                ->select('l.response_commission_amt as commission_amt','l.client_id')
                                ->first();
                
        if(!empty($commission->commission_amt)) {
            $payment_details = DB::table('payment_master')->where('client_id',$commission->client_id)->first();
            $payment_history = DB::table('payment_history')->where('client_id',$commission->client_id)->get();
            return view('user.dashboard.profile.view', [
                'model'             => $model,
                'countryList'       => $countryList,
                'stateList'         => $stateList, 
                'cityList'          => $cityList,
                'payments'          => $payment_details,
                'payment_history'   => $payment_history,
                'profileViews'      => count($totalProfileViews) > 0 ? $totalProfileViews[0]:0,
                'flashsaleCount'    => $totalFlashsales,
                'totalBooked'       => $totalBooked,
                'flashViews'        => count($totalFsViews) > 0 ? $totalFsViews[0]:0,
               
            ]);
        }else {
            $payment_details =[];
            $payment_history = DB::table('flash_sale_booked')->where('email',$model->email)->get();
           
        return view('user.dashboard.profile.view', [
            'model'             => $model,
            'countryList'       => $countryList,
            'stateList'         => $stateList,
            'cityList'          => $cityList,
            'payments'          => $payment_details,
            'payment_history'   => $payment_history,
            'profileViews'      => count($totalProfileViews) > 0 ? $totalProfileViews[0] :0,
            'flashsaleCount'    => $totalFlashsales,
            'totalBooked'       => $totalBooked,
            'flashViews'        => count($totalFsViews) > 0 ? $totalFsViews[0] : 0
        ]);
        }

       
    }

    public function personal(Request $request)
    {
        $user = Auth::guard('web')->user();
        $model = User::find($user->getKey());
        $model = $model->fill($request->except(['profile_img', 'cover_img']));
        
        if ($request->hasFile('profile_img')) {
            $model->profile_img = $request->profile_img->store('public/profile');
        }
        if ($request->hasFile('cover_img')) {
            $model->cover_img = $request->cover_img->store('public/profile-cover');
        }
        $model->save();
        return redirect()->route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile')->withSuccess('Details Updated Successfully');
        
    }

    public function address(Request $request)
    {
        $user = Auth::guard('web')->user();
        $model = User::find($user->getKey());
        $model = $model->fill($request->all());
        $model->save();
        return redirect()->route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile');
    }

    public function socialMedia(Request $request)
    {
        $user = Auth::guard('web')->user();
        $model = User::find($user->getKey());
        $model = $model->fill($request->all());
        $model->save();
        return redirect()->route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile');
    }

    public function changePassword(Request $request)
    {
        $model = Auth::guard('web')->user();
        if ($model->password) {
            $model->password = Hash::make($request->password);
            $model->save();
            return response()->json(['status' => 200, 'message' => 'Password has been changed']);
        }
        else {
            return response()->json(['status' => 417, 'message' => 'Your old password is incorrect']);
        }
    }

    public function edit()
    {
        $model = Auth::guard('web')->user();
        $countryList = Country::dropdown();
        $stateList = $model->country_id ? State::dropdown($model->country_id) : [];
        $cityList = $model->state_id ? City::dropdown($model->country_id, $model->state_id) : [];
        
        return view('user.dashboard.profile.edit', [
            'model' => $model, 
            'countryList' => $countryList,
            'stateList' => $stateList,
            'cityList' => $cityList
        ]);
    }
}