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
use App\Services\ImageUploadService;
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

        $totalProfileViews  = DB::table('brand_views')->where('brand_id', '=', $model->id)->value('profile_views_count') ?? 0;
        $bannerViews        = DB::table('banners')->where('user_id', '=', $model->id)->sum('display_count') ?? 0;
        $totalFlashsales    = $companyId ? DB::table('flash_sales')->where('user_id', $companyId)->count() : 0;
        $activeOffers       = $companyId ? DB::table('flash_sales')->where('user_id', $companyId)->where('is_active', 1)->where('start_date', '<=', now())->where('end_date', '>=', now())->count() : 0;
        $totalBookings      = DB::table('flash_sale_bookings')->where('company_user_id', $model->id)->count();
        $totalBooked        = DB::table('flash_sale_bookings')->where('company_user_id', $model->id)->whereIn('status', ['pending', 'confirmed'])->count();
        $totalCustomers     = DB::table('flash_sale_bookings')->where('company_user_id', $model->id)->distinct('email')->count('email');
        $totalFsViews       = $companyId ? DB::table('flashsale_views')->where('brand_id', $companyId)->sum('views_count') : 0;

        $commission         = DB::table('companies as c')->where('c.user_id', '=', $model->id)
                                ->leftjoin('users','users.id','=','c.user_id')
                                ->leftjoin('lead_costs as l','l.client_id','=','c.id')
                                ->select('l.commission_amt','l.client_id')
                                ->first();
                   
        $viewData = [
            'model'             => $model, 
            'countryList'       => $countryList,
            'stateList'         => $stateList,
            'cityList'          => $cityList,
            'payments'          => !empty($commission->commission_amt) ? DB::table('payment_master')->where('client_id',$commission->client_id)->first() : [],
            'payment_history'   => !empty($commission->commission_amt) ? DB::table('payment_history')->where('client_id',$commission->client_id)->get() : [],
            'profileViews'      => $totalProfileViews,
            'flashsaleCount'    => $totalFlashsales,
            'activeOffers'      => $activeOffers,
            'bookingCount'      => $totalBookings,
            'totalBooked'       => $totalBooked,
            'customerCount'     => $totalCustomers,
            'flashViews'        => $totalFsViews > 0 ? $totalFsViews : 0,
            'bannerViews'       => $bannerViews
        ];

        return view('user.dashboard.profile.view', $viewData);

       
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
            $path = ImageUploadService::upload($request->file('profile_img'), 'profile', $model->profile_img);
            $model->profile_img = $path;
            $profilePath = $path;
        }

        if ($request->hasFile('cover_img')) {
            $path = ImageUploadService::upload($request->file('cover_img'), 'profile-cover', $model->cover_img);
            $model->cover_img = $path;
            $coverPath = $path;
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