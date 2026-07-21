<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\User\LoginRequest;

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

        $this->middleware('guest:web')->except(['logout', 'showLoginForm']);
    }

    public function showLoginForm()
    {
        return view('user.auth.login');
    }

    public function login(LoginRequest $request)
    {
        $remember = $request->has('remember') || $request->filled('remember');

        // Diagnostic logging — helps trace login failures for existing users
        $userRecord = \App\Models\User::where('email', $request->email)->first();
        \Illuminate\Support\Facades\Log::info('LOGIN_ATTEMPT', [
            'email'           => $request->email,
            'user_found'      => $userRecord ? true : false,
            'status'          => $userRecord ? $userRecord->status : null,
            'email_verified'  => $userRecord ? ($userRecord->email_verified_at !== null) : null,
            'account_type'    => $userRecord ? $userRecord->account_type : null,
        ]);

        if (Auth::guard('web')->attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            $user = Auth::guard('web')->user();
           
            if ((int)$user->status === ITEM_STATUS_INACTIVE) {
                Auth::guard('web')->logout();
                return redirect()->route(USER_ROUTE_NAME_PREFIX . '.login')->withInput($request->only('email', 'remember'))->withErrors(['Your account has been Inactivated. Please Contact Admin Support.']);
            }
            return redirect()->route(USER_ROUTE_NAME_PREFIX . ".dashboard");
        } else {
            \Illuminate\Support\Facades\Log::warning('LOGIN_FAILED', [
                'email' => $request->email,
                'hash_algo' => $userRecord ? (str_starts_with($userRecord->password ?? '', '$2y$') ? 'bcrypt' : 'unknown') : 'no_record',
            ]);
            return redirect()->route(USER_ROUTE_NAME_PREFIX . '.login')->withInput($request->only('email', 'remember'))->withErrors(['Email-Address And Password Are Wrong.']);
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route(USER_ROUTE_NAME_PREFIX . ".login");
    }
}