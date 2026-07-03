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
use Mail;
use Illuminate\Support\Facades\Crypt;
use DB;
class RegisterController extends Controller
{
    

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

    
    public function testmail(){
        $data = array('name'=>"Virat Gandhi");
   
      Mail::send(['text'=>'mail'], $data, function($message) {
         $message->to('dhanapalmca88@gmail.com', 'Tutorials Point')->subject
            ('Laravel Basic Testing Mail');
         $message->from('emartconsulting2005@gmail.com','Virat Gandhi');
      });
      echo "Basic Email Sent. Check your inbox.";
    }
    public function showRegistrationForm()
    {
        return view('user.auth.register');
    }

    public function showevoucherRegistrationForm(Request $request)
    {
       $data = DB::table('evouchers')->where('id',$request->evoucher_id)->first();
       
        return view('user.auth.evoucher_register',['evoucher_id'=>$request->evoucher_id,'data'=>$data]);
    }

    public function evoucher_register(Request $request){
        $data = $request->post();
        // DB::beginTransaction();

        // try {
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
               
                $checkExists = DB::table('evoucher_booked')
                ->where('whatsapp_no',$data['phone_number'])
                ->where('evoucher_id',$data['evoucher_id'])
                ->count();
                
                if($checkExists == 0) {
                    $reward_points = DB::table('evouchers')->where('id',$data['evoucher_id'])->select('evoucher_value','otp')->get();
                    if(count($reward_points) >0){
                        $user = User::create([
                            'name'          => $data['name'],
                            'email'         => $data['email'],
                            'account_type'  => 1,
                            'phone_number'  => $data['phone_number'],
                            'password'      => Hash::make('12345')
                        ]);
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
                    // $accountSid ='ACbea25a81743b8f44fa859af35413b20f';       
                    // $authToken = 'c88ae0a87fead237ab77928a8caa0e26';
                    // $twilioNumber = '+16205914477';
                    // $to ='+91-'.$request->whatsapp_no;
                    // $client = new Client($accountSid, $authToken);
                  
                    // $client->messages->create(
                    //     $to,
                    //     [
                    //         "body" =>'Your EVoucher has been Booked ,  OTP :'.$reward_points[0]->otp.'  Login :'.$sale_details->amount.' Offer Price:'.$sale_details->sale_amount.' Order Booked From: '.$zone_name->zone_name,
                    //         "from" => $twilioNumber
                    //     ]
                    // );
                    return redirect('/')->with('success','Booked Successfully Please Check Email/Sms !!');
                }else{
                    return redirect()->back()->with('error','Already Registered');
                } 
                
            }
        // } catch (\Exception $e) {
        //     DB::rollback();
        //     // something went wrong
        // }
        
    }

    public function sendMail($request){
             $accountSid ='ACbea25a81743b8f44fa859af35413b20f';       
            $authToken = 'c88ae0a87fead237ab77928a8caa0e26';
            $twilioNumber = '+16205914477';
            $to ='+91-'.$request->whatsapp_no;
            $client = new Client($accountSid, $authToken);
           $str = 'Your Evoucher Order has been \r\n Booked, OTP to ';
            $client->messages->create(
                $to,
                [
                    "body" =>'Your Flash Sale Order has been Booked ,  Order Id:'.$order_id.'  Actual Price:'.$sale_details->amount.' Offer Price:'.$sale_details->sale_amount.' Order Booked From: '.$zone_name->zone_name,
                    "from" => $twilioNumber
                ]
            );
            // //    dd('ff');
            // // TO Company
            $client->messages->create(
                '+91-'.$brand_details->phone_number,
                [
                    "body" =>'Your Flash Sale Order has been Booked ,  Order Id:'.$order_id.'  Actual Price:'.$sale_details->amount.' Offer Price:'.$sale_details->sale_amount.' Order Booked From: '.$zone_name->zone_name,
                    "from" => $twilioNumber
                ]
            );

            // TO Admin
            $client->messages->create(
                '+91-9629632011',
                [
                    "body" =>'Your Flash Sale Order has been Booked ,  Order Id:'.$order_id.'  Actual Price:'.$sale_details->amount.' Offer Price:'.$sale_details->sale_amount.' Order Booked From: '.$zone_name->zone_name,
                    "from" => $twilioNumber
                ]
            );

            Mail::send('user.sendmail', ['sale_details' => $sale_details,'brand_details'=>$brand_details,'order_id'=>$order_id], function ($message) use ($data) {
                $message->to($data['email'], $data['name'])->subject('Flash Sale Details From Branding Wall !');
                $message->from('emarteventures@gmail.com', 'Branding Wall');
            });
            
            
            Mail::send('user.brandemail', ['sale_details' => $sale_details,'brand_details'=>$brand_details,'order_id'=>$order_id,'data'=>$data], function ($message) use ($brand_details) {
                $message->to($brand_details->email, $brand_details->company_name)->subject('One Sale Booked !!');
                $message->from('emarteventures@gmail.com', 'Branding Wall');
            });
            
            
            Mail::send('user.brandemail', ['sale_details' => $sale_details,'brand_details'=>$brand_details,'order_id'=>$order_id,'data'=>$data], function ($message) {
                $message->to('regetworld@gmail.com', 'Admin')->subject('One Sale Booked !!');
                $message->from('emarteventures@gmail.com', 'Branding Wall');
            });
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
