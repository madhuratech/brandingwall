<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\{
    Company,
    Country,
    City,
    State
};
use App\Services\ImageUploadService;
use App\Http\Requests\User\{
    CompanyGeneralRequest,
    CompanyAddressRequest,
    CompanyContactRequest
};
use Illuminate\Support\Facades\File;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        //dd(Hash::make('Billy@9791'));
        $user = Auth::guard('web')->user();
        $model = Company::where('user_id', $user->getKey())->first();
        if(!$model) {
            return redirect()->route(USER_ROUTE_NAME_PREFIX.'.dashboard.company.edit');
        }
        $countryList = Country::dropdown();
        $stateList = $model ? State::dropdown($model->country_id) : [];
        $cityList = $model ? City::dropdown($model->country_id, $model->state_id) : [];
        return view('user.dashboard.company.view', [
            'model' => $model,
            'user' => $user,
            'countryList' => $countryList,
            'stateList' => $stateList,
            'cityList' => $cityList
        ]);
    }

    public function general(Request $request)
    {
       
        $user = Auth::guard('web')->user();
        $model = Company::where('user_id', $user->getKey())->first();
        if(!$model) {
            $model = new Company();
            $model->user_id = $user->getKey();
        }
        $model = $model->fill($request->except(['comapny_logo', 'registration_certificate', 'cover_img']));
        
        if ($request->hasFile('comapny_logo')) {
            $path = ImageUploadService::upload($request->file('comapny_logo'), 'company-logo', $model->comapny_logo);
            $model->comapny_logo = $path;
        }
        if ($request->hasFile('registration_certificate')) {
            $path = ImageUploadService::upload($request->file('registration_certificate'), 'registration-certificate', $model->registration_certificate);
            $model->registration_certificate = $path;
        }
        if ($request->hasFile('cover_img')) {
            $path = ImageUploadService::upload($request->file('cover_img'), 'profile-cover', $model->cover_img);
            $model->cover_img = $path;
        }
        if($model->steps_completed != 3) {
            $model->steps_completed = 1;
        }
        $model->save();
        return redirect()->route(USER_ROUTE_NAME_PREFIX.'.dashboard.company');
    }


    public function address(Request $request)
    {
       
        $user = Auth::guard('web')->user();
        $model = Company::where('user_id', $user->getKey())->first();
        if(!$model) {
            $model = new Company();
            $model->user_id = $user->getKey();
        }
        $model = $model->fill($request->all());
        if($model->steps_completed != 3) {
            $model->steps_completed = 2;
        }
        $model->save();
        return redirect()->route(USER_ROUTE_NAME_PREFIX.'.dashboard.company');
    }

//CompanyContactRequest
    public function contact(Request $request)
    {
        
        $user = Auth::guard('web')->user();
        $model = Company::where('user_id', $user->getKey())->first();
        if(!$model) {
            $model = new Company();
            $model->user_id = $user->getKey();
        }
        $model = $model->fill($request->all());
        if($model->steps_completed != 3) {
            $model->steps_completed = 3;
        }
        $model->save();
        return redirect()->route(USER_ROUTE_NAME_PREFIX.'.dashboard.company');
    }
    
    public function edit()
    {
        
        $user = Auth::guard('web')->user();
        $model = Company::where('user_id', $user->getKey())->first();
        if(!$model) {
            $model = new Company();
        }
        $countryList = Country::dropdown();
        $stateList = $model->country_id ? State::dropdown($model->country_id) : [];
        $cityList = $model->state_id ? City::dropdown($model->country_id, $model->state_id) : [];
        return view('user.dashboard.company.edit', [
            'model' => $model, 
            'user' => $user,
            'countryList' => $countryList,
            'stateList' => $stateList,
            'cityList' => $cityList
        ]);
    }

}
