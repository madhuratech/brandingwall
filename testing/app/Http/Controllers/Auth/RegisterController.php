<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Validation\{
    Rules,
    Rule
};
use Illuminate\Support\Facades\Crypt;
use DB;
class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        //$this->middleware('guest:web');
        $this->redirectTo = USER_ROUTE_NAME_PREFIX.".login-form";
    }

    public function showRegistrationForm()
    {
        return view('user.auth.register');
    }

    public function showevoucherRegistrationForm(Request $request)
    {
       
        return view('user.auth.evoucher_register',['evoucher_id'=>$request->evoucher_id]);
    }

    public function evoucher_register(Request $request){
        $data = $request->post();
       
        $validator =  Validator::make($data, [
            'name' => ['required','string', 'max:150'],
            'email' => [
                'required',
                'email', 
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'phone_number' => [
                'required', 
                'numeric', 
                'digits:10',
                Rule::unique('users', 'phone_number')->whereNull('deleted_at'),
            ],
           
        ]);
      
        if($validator->fails()){           
            return $validator->errors();

        }else{
            $user = User::create([
                'name'          => $data['name'],
                'email'         => $data['email'],
                'account_type'  => 1,
                'phone_number'  => $data['phone_number'],
                'password'      => Hash::make('12345')
            ]);
           
            $checkExists = DB::table('evoucher_booked')
            ->where('whatsapp_no',$data['phone_number'])
            ->where('evoucher_id',$data['evoucher_id'])
            ->count();
            
            if($checkExists == 0) {
                $reward_points = DB::table('evouchers')->where('id',$data['evoucher_id'])->select('evoucher_value','otp')->get();
                if(count($reward_points) >0){
                    DB::table('evoucher_wallet')->insert([
                        'user_id' =>$user->id,
                        'phone_number' => $data['phone_number'],
                        'evoucher_id' =>$data['evoucher_id'],
                        'reward_points' =>$reward_points[0]->evoucher_value,
    
                    ]);

                    DB::table('evoucher_booked')                        
                        ->insert([
                            'amount_received' =>$reward_points[0]->evoucher_value,
                            'status' =>'booked' ,
                            'evoucher_id' =>$data['evoucher_id'],
                            'evoucher_value' =>$reward_points[0]->evoucher_value,
                            'name' => $data['name'],
                            'email' =>$data['email'],
                            'whatsapp_no' =>$data['phone_number'],
                            'otp' =>$reward_points[0]->otp
                        ]);

                }else{
                    return redirect()->back()->with('error','Not Found');
                }
                
                return redirect('/')->with('success','Booked Successfully Please Check Email/Sms !!');
            }else{
                return redirect()->back()->with('error','Already Registered');
            }
               
            

        }
        
    }
    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
       
        return Validator::make($data, [
            'name' => ['required','string', 'max:150'],
            'email' => [
                'required',
                'email', 
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'phone_number' => [
                'required', 
                'numeric', 
                'digits:10', 
                //Rule::unique('users', 'phone_number')->whereNull('deleted_at'),
            ],
            // 'dob' => ['required'],
            // 'gender' => ['required'],
            'is_agree' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        
    }


    public function user_register(Request $request){
        $data = $request->post();
        $validator =  Validator::make($data, [
            'name' => ['required','string', 'max:150'],
            'email' => [
                'required',
                'email', 
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'phone_number' => [
                'required', 
                'numeric', 
                'digits:10', 
                //Rule::unique('users', 'phone_number')->whereNull('deleted_at'),
            ],
           
            'is_agree'  => ['required'],
            'password'  => ['required', 'confirmed', Rules\Password::defaults()->min(4)],
        ]);
      
        if($validator->fails()){
           
            return redirect()->back()->with('error','Registration failed');

        }else{
             User::create([
                'name'          => $data['name'],
                'email'         => $data['email'],
                'account_type'  => $data['account_type'] ?? 1,
                'phone_number'  => $data['phone_number'],
                'password'      => Hash::make($data['password']),
                // 'gender'        => $data['gender'],            
                // 'dob'           => date(DB_DATE_FORMAT, strtotime($data['dob'])),
                'is_agreed'     => $data['is_agree'],
            ]);
            
            return redirect()->route(USER_ROUTE_NAME_PREFIX . '.login')->withInput($request->only('email', 'remember'))->withSuccess('User Created Successfully');

        }
        
    }


    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        return redirect()->route($this->redirectTo)->with('success','Your account has been created. Please login.');

    }
}
