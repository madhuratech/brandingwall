<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\FlashSaleRequest;
use Illuminate\Http\Request;
use App\Models\{
    Evoucher,
    EvoucherZone,
    FlashSaleMedia,
    Zone
};
use Auth;
use DB;
use Mail;
use Carbon\Carbon;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Validation\{
    Rules,
    Rule
};
class UserEVoucherController extends Controller
{
    
    public function index(){
       
        $flashSales = Evoucher::when(auth()->guard('web')->check(), function($query) {

            return $query->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now());           
        })       
        ->orderBy('id', 'desc')
        ->paginate(10);
      
        return view('user.user_evoucher.list', ['flashSales' => $flashSales]);
    }

    public function existingUserBooking(Request $request){
        $checkExists = DB::table('evoucher_booked')
                ->where('whatsapp_no',Auth::guard('web')->user()->phone_number)
                ->where('evoucher_id',$request->evoucher_id)
                ->count();
        if($checkExists == 0) {
            $reward_points = DB::table('evouchers')->where('id',$request->evoucher_id)->select('evoucher_value','otp')->get();
            if(count($reward_points) >0){
               
                DB::table('evoucher_wallet')->insert([
                    'user_id' =>Auth::guard('web')->user()->id,
                    'phone_number' => Auth::guard('web')->user()->phone_number,
                    'evoucher_id' =>$request->evoucher_id,
                    'reward_points' =>$reward_points[0]->evoucher_value,

                ]);               
            
                DB::table('evoucher_booked')                        
                    ->insert([
                        'amount_received' =>$reward_points[0]->evoucher_value,
                        'status' =>'booked' ,
                        'evoucher_id' =>$request->evoucher_id,
                        'evoucher_value' =>$reward_points[0]->evoucher_value,
                        'name' => Auth::guard('web')->user()->name,
                        'email' =>Auth::guard('web')->user()->email,
                        'whatsapp_no' =>Auth::guard('web')->user()->phone_number,
                        'otp' =>$reward_points[0]->otp
                    ]);
                    return 1;

            }else{ //evougher not found
                return 3;
            }
            // $accountSid ='ACbea25a81743b8f44fa859af35413b20f';       
            // $authToken = 'c88ae0a87fead237ab77928a8caa0e26';
            // $twilioNumber = '+16205914477';
            // $to ='+91-'.Auth::guard('web')->user()->phone_number;
            // $client = new Client($accountSid, $authToken);
            
            // $client->messages->create(
            //     $to,
            //     [
            //         "body" =>'eVoucher Booking Successful. Pls follow instructions sent to your email. ,  OTP :'.$reward_points[0]->otp,
            //         "from" => $twilioNumber
            //     ]
            // );
            
            //return redirect('/')->with('success','Booked Successfully Please Check Email/Sms !!');
        }else{ //already booked
            return 2;
        } 
    }

    public static function checkBooked($valueId)
    {
        // Example logic to get booked data
        $flashSale = DB::table('evoucher_booked')->where('evoucher_id', $valueId)->where('whatsapp_no', Auth::guard('web')->user()->phone_number)->count();        
        return $flashSale;
    }
    
    
}
