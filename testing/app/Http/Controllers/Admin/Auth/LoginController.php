<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Admin\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\Admin;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        
        $this->middleware('guest:admin')->except('logout');        
    }

    public function login(Request $request)
    {   
        if($request->isMethod("get")) { 

            return view('admin.auth.login');
        }
     
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required',
        ]);     	
        if(Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password], $request->get('remember'))) {
            
            return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.".dashboard");
        } else {
            return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.'.login')->withInput($request->only('email', 'remember'))->withErrors(['Email-Address And Password Are Wrong.']);
        }          
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();     
        $request->session()->regenerateToken();     
        return redirect()->route(ADMIN_ROUTE_NAME_PREFIX.".login");
    }
}
