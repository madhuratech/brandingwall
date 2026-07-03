<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// use App\Http\Requests\User\{
// ProfilePersonalRequest,
// ProfileAddressRequest,
// PersonalPasswordRequest
// };
use App\Models\{
Country,
City,
State,
User,FlashSale,Company
};
use DB;
use Illuminate\Support\Facades\File;
class ProfileController extends Controller
{

    public function index(Request $request)
    {
        
        $model              = Auth::guard('web')->user();
        $countryList        = Country::dropdown();
        $stateList          = State::dropdown($model->country_id);
        $cityList           = City::dropdown($model->country_id, $model->state_id);
        
        $company = DB::table('companies')->where('user_id', $model->id)->first();
        $companyId = $company ? $company->id : null;

        $totalProfileViews  = DB::table('brand_views')->where('brand_id', '=', $model->id)->pluck('profile_views_count');
        $brandBannerviews  = DB::table('banners')->where('user_id', '=', $model->id)->pluck('display_count');
        $totalFlashsales    = $companyId ? DB::table('flash_sales')->where('user_id', $companyId)->count() : 0;
        $totalBooked        = $companyId ? DB::table('flash_sale_bookings')->where('company_user_id', $companyId)->count() : 0;
        $totalFsViews       = $companyId ? DB::table('flashsale_views')->where('brand_id', $companyId)->sum('views_count') : 0;
        // dd($model->id,$brand_id);
        $commission         = DB::table('companies as c')->where('c.user_id', '=', $model->id)
                                ->leftjoin('users','users.id','=','c.user_id')
                                ->leftjoin('lead_costs as l','l.client_id','=','c.id')
                                ->select('l.commission_amt','l.client_id')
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
                'flashViews'        => $totalFsViews > 0 ? $totalFsViews:0,
                'bannerViews'       => $brandBannerviews->sum() ?? 0
            ]);
        }else {
            $payment_details =[]; 
            $payment_history = [];
            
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
                'flashViews'        => $totalFsViews > 0 ? $totalFsViews:0,
                'bannerViews'       => $brandBannerviews->sum() ?? 0
        ]);
        }

       
    }
    public function brandflashsale(Request $request)
    {
          
        $flashSales = FlashSale::with([
        'levels' => function($query) {
            $query->orderBy('level_order');
        },
            'company' // Add this line to load the company relationship
        ])->when($request->keyword, function ($query) use ($request) {
            return $query->where(function ($subQuery) use ($request) {
                $subQuery->where('title', 'like', "%{$request->keyword}%")
                         ->orWhere('offer_id', 'like', "%{$request->keyword}%");
            });
        })
       
        ->where('user_id',Auth::guard('web')->user()->id)
        // ->where('start_date', '<=', now())
        // ->where('end_date', '>=', now())
        ->latest()
        ->paginate(10);
        
        return view('user.dashboard.flash-sale.index', compact('flashSales'));
    }
    
    public function personal(Request $request)
    {
      
        $user = Auth::guard('web')->user();
        $model = User::find($user->getKey());
        $model = $model->fill($request->except(['profile_img', 'cover_img']));
       
        $profilePath = null;
        $coverPath = null;

        if ($request->hasFile('profile_img')) {
            $directory = public_path('profile');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $filename = uniqid() . '.' . $request->file('profile_img')->getClientOriginalExtension();
            $request->file('profile_img')->move($directory, $filename);
            $model->profile_img = 'profile/' . $filename;
            $profilePath = $model->profile_img;
        }

        if ($request->hasFile('cover_img')) {
            $directory = public_path('profile-cover');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $filename = uniqid() . '.' . $request->file('cover_img')->getClientOriginalExtension();
            $request->file('cover_img')->move($directory, $filename);
            $model->cover_img = 'profile-cover/' . $filename;
            $coverPath = $model->cover_img;
        }
        $model->save();

        $company = Company::where('user_id', $user->id)->first();

        if (!$company) {
            $company = new Company();
            $company->user_id = $user->id;
            $company->company_name = $request->name;
        }

        $company->fill($request->except(['profile_img', 'cover_img','name','email','user_id']));

        if ($profilePath) {
            $company->company_logo = $profilePath;
        }
        if ($coverPath) {
            $company->cover_img = $coverPath;
        }

        $company->save();
        return redirect()->route(USER_ROUTE_NAME_PREFIX . '.dashboard.profile');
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
        if (Hash::check($request->old_password, $model->password)) {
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