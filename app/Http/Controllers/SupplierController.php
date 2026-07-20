<?php

namespace App\Http\Controllers;

use App\Services\ImageUploadService;
use App\Http\Requests\User\FlashSaleRequest;
use Illuminate\Http\Request;
use App\Models\{
    FlashSale,
    FlashSaleZone,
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
  
class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        
        $company = \App\Models\Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;

        $flashSales = FlashSale::when($request->title, function($query) use($request) {
            return $query->where('title', $request->title);
        })
        ->when($request->status, function($query) use($request) {
            return $query->where('status', $request->status);
        })
        ->where(function($query) use ($user, $companyId) {
            $query->where('user_id', $companyId)
                  ->orWhere('user_id', $user->id);
        })
        ->when($request->content, function($query) use($request) {
            return $query->where('content', 'like', "%$request->is_live%");
        })
        ->orderBy('id', 'desc')
        ->paginate(10);
       
        return view('user.dashboard.supplier.index', ['flashSales' => $flashSales]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = new FlashSale;
       
        $zones = Zone::dropdown();
        return view('user.dashboard.flash-sale.form', ['zones' => $zones, 'model' => $model]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FlashSaleRequest $request)
    {
        
        $model = $this->save($request);
        return redirect()->route('user.dashboard.flash-sale.index')->with('success', 'Flash sale has been created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $company = \App\Models\Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;

        $model = FlashSale::where('flash_sale_id', $id)->firstOrFail();
        
        if ($model->user_id != $companyId && $model->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $zoneIds = FlashSaleZone::where('flash_sale_id', $model->getKey())->pluck('zone_id')->toArray();
        $targetedLocation = Zone::select(DB::raw("CONCAT(zone_name, ' - ', cities.city_name) AS zone_name"))->join('cities', 'zones.city_id', '=', 'cities.id')->whereIn('zones.id', $zoneIds)->get();
       
        return view('user.dashboard.flash-sale.show', ['targetedLocation' => $targetedLocation, 'model' => $model]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {       
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $company = \App\Models\Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;

        $model = FlashSale::where('flash_sale_id', $id)->firstOrFail();
        
        if ($model->user_id != $companyId && $model->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $zones = Zone::dropdown();
        $model->target_location = FlashSaleZone::where('flash_sale_id', $model->getKey())->pluck('zone_id')->toArray();
        
        return view('user.dashboard.flash-sale.form', ['zones' => $zones, 'model' => $model]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(FlashSaleRequest $request, $id)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $company = \App\Models\Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;

        $model = FlashSale::where('flash_sale_id', $id)->firstOrFail();
        
        if ($model->user_id != $companyId && $model->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }
       
        $model = $this->save($request, $id);
        return redirect()->route('user.dashboard.flash-sale.index')->with('success', 'Flash sale has been updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $company = \App\Models\Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;

        $flashsale = FlashSale::where('flash_sale_id', $id)->firstOrFail();
        
        if ($flashsale->user_id != $companyId && $flashsale->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($flashsale) {
            if ($flashsale->offer_banner) {
                ImageUploadService::delete($flashsale->offer_banner);
            }
            if ($flashsale->media_path) {
                ImageUploadService::delete($flashsale->media_path);
            }
            $flashsale->delete();
        }
        return redirect()->back()->with('success', 'Flash sale has been deleted');
    }

  
    public function save($request, $id = null)
    {
       
        if ($id == null) 
        {
            $level_id   = rand(1000, 9999);           
            $otp        = rand(100, 999); 
            foreach($request->level as $key => $val){
            
                $flashSale                          = new FlashSale;
                $flashSale->title                   = $request->title[$key];
                $flashSale->level_id                = $level_id;
                $flashSale->content                 = $request->content;
                $flashSale->usage_limit             = $request->usage_limit[$key];
                $flashSale->navigation_link         = $request->navigation_link;
                $flashSale->sale_type               = $request->sale_type[$key];
                $flashSale->amount                  = $request->amount;
                $flashSale->sale_amount             = $request->sale_amount[$key];
                $flashSale->discount                = $request->discount[$key];
                $flashSale->keywords                = $request->keywords;
                $flashSale->expiry_date             = $request->expiry_date;
                $flashSale->start_date              = $request->start_date;
                $flashSale->instruction_for_use     = $request->instruction_for_use;
                $flashSale->terms_note              = $request->terms_note;
                $flashSale->pickup_location         = $request->pickup_location;
                $flashSale->pre_booking             = $request->pre_booking;
                $flashSale->additional_order_price  = $request->additional_order_price;
                $flashSale->additional_order_status = $request->additional_order;
                $flashSale->otp                     = $otp;
                
                if($request->coupon_code[$key]){
                    $flashSale->coupon_code         = $request->coupon_code[$key];
                }
                if($request->file('media') !== NULL) {
                    $flashSale->media_path = ImageUploadService::upload($request->file('media'), 'flash-sale-media');
                }   
                
                $flashSale->offer_id    = $request->offer_id[$key];
                $flashSale->user_id     = Auth::guard('web')->user()->id;
                $flashSale->company_id  = Auth::guard('web')->user()->company->id;
                $flashSale->status      = 1;
                $flashSale->save();
                $flashSaleId = $flashSale->getKey();
            
                $existingZones = FlashSaleZone::where('flash_sale_id', $flashSaleId)->pluck('zone_id')->toArray();
                foreach ($request->target_location as $key_k => $value) {
                    $aZone = FlashSaleZone::where('flash_sale_id', $flashSaleId)->where('zone_id', $value)->first();
                    if ($aZone) {
                        $flashSaleZone = FlashSaleZone::where('flash_sale_id', $flashSaleId)->where('zone_id', $value)->update(['status' => ITEM_STATUS_ACTIVE]);
                    } else {
                        $flashSaleZone = new FlashSaleZone();
                        $flashSaleZone = $flashSaleZone->fill([
                            'flash_sale_id' => $flashSaleId,
                            'zone_id' => $value
                        ]);
                        $flashSaleZone->save();
                    }
                }
                $deleteZones = array_diff($existingZones, $request->target_location);
                FlashSaleZone::where('flash_sale_id', $flashSaleId)->whereIn('zone_id', $deleteZones)->update(['status' => ITEM_STATUS_INACTIVE]);
            
                // if($request->file('media') !== NULL) {
                //     $file = $request->file('media');
                      
                //         $filename = $file->store('flash-sale-media');
                //         $aMedia = new FlashSaleMedia();
                //         $aMedia = $aMedia->fill([
                //             'flash_sale_id' => $flashSaleId,
                //             'media_type' => 1,
                //             'media_path' => $filename,
                //             'status' => ITEM_STATUS_ACTIVE
                //         ]);
                //         $aMedia->save();
                
                // }   
                
            }
            return $flashSale;
         
         }
        // Update
        if ($id) {
            $flashSale = FlashSale::where('flash_sale_id', $id)->first();
           
            $flashSale->title = $request->title[0];
            $flashSale->content = $request->content;
            $flashSale->usage_limit = $request->usage_limit[0];
            $flashSale->navigation_link = $request->navigation_link;
            $flashSale->sale_type = $request->sale_type[0];
            $flashSale->amount = $request->amount;
            $flashSale->sale_amount = $request->sale_amount[0];
            $flashSale->discount = $request->discount[0];
            $flashSale->keywords = $request->keywords;
            $flashSale->start_date = $request->start_date;
            $flashSale->expiry_date = $request->expiry_date;
            $flashSale->offer_id = $request->offer_id[0];
            $flashSale->coupon_code = $request->coupon_code[0];
            $flashSale->user_id = Auth::guard('web')->user()->id;
            $flashSale->company_id = Auth::guard('web')->user()->company->id;
            $flashSale->instruction_for_use = $request->instruction_for_use;
            $flashSale->terms_note = $request->terms_note;
            $flashSale->pickup_location = $request->pickup_location;
            $flashSale->pre_booking = $request->pre_booking;
            $flashSale->additional_order_price = $request->additional_order_price;
            $flashSale->status = 1;
            if($request->media !== NULL) {
                $flashSale->media_path = ImageUploadService::upload($request->file('media'), 'flash-sale-media', $flashSale->media_path ?? null);
             }    
            $flashSale->save();
            $flashSaleId = $flashSale->getKey();
    
            /** Save Zones */
            $existingZones = FlashSaleZone::where('flash_sale_id', $flashSaleId)->pluck('zone_id')->toArray();
            foreach ($request->target_location as $key => $value) {
                $aZone = FlashSaleZone::where('flash_sale_id', $flashSaleId)->where('zone_id', $value)->first();
                if ($aZone) {
                    $flashSaleZone = FlashSaleZone::where('flash_sale_id', $flashSaleId)->where('zone_id', $value)->update(['status' => ITEM_STATUS_ACTIVE]);
                } else {
                    $flashSaleZone = new FlashSaleZone();
                    $flashSaleZone = $flashSaleZone->fill([
                        'flash_sale_id' => $flashSaleId,
                        'zone_id' => $value
                    ]);
                    $flashSaleZone->save();
                }
            }
            $deleteZones = array_diff($existingZones, $request->target_location);
            FlashSaleZone::where('flash_sale_id', $flashSaleId)->whereIn('zone_id', $deleteZones)->update(['status' => ITEM_STATUS_INACTIVE]);
          
            
            return $flashSale;
        
        }
       
    }


    public function status(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $company = \App\Models\Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;

        $flashSale = FlashSale::where('flash_sale_id', $request->flash_sale_id)->firstOrFail();
        
        if ($flashSale->user_id != $companyId && $flashSale->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $flashSale->status = $request->status;
        $flashSale->save();
        return redirect()->back()->with('success', 'Flash sale status has been updated');
    }

    public function liveMode(Request $request)
    {       
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $company = \App\Models\Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;

        $flashSale = FlashSale::where('flash_sale_id', $request->flash_sale_id)->firstOrFail();
        
        if ($flashSale->user_id != $companyId && $flashSale->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $flashSale->update(['is_live' => $request->is_live, 'status' => $request->status]);       
        return redirect()->back()->with('success', 'Flash sale live mode has been updated');
    }
    
   
    public function list_page(Request $request)
    {
        // Fetch flash sales considering manually reactivated ones
        $flashSales = FlashSale::whereIn('id', function ($query) {
            $query->select(DB::raw('MIN(id)'))
                  ->from('flash_sales')
                  ->where('status', 1)
                  ->groupBy('level_id');
        })->orderBy('id', 'desc')->get();
    
        foreach ($flashSales as $key => $value) {
            $booked = DB::table('flash_sale_booked')->where('sale_id', $value->id)->count();
            $level_id = $value->level_id;
           
            if ($booked >= $value->usage_limit && $value->usage_limit !=null) {
                DB::table('flash_sales')->where('id', $value->id)->update([
                    'status' => 0,
                    'is_live' => 0,
                ]);
        
                // Activate the next available flash sale
                $nextFlashSale = FlashSale::where('level_id', $level_id)
                                          ->where('id', '>', $value->id)
                                          ->orderBy('id', 'asc')
                                          ->first();
        
                if ($nextFlashSale) {
                    DB::table('flash_sales')->where('id', $nextFlashSale->id)->update([
                        'status' => 1,
                        'is_live' => 1,
                    ]);
                }
            } else {
                // Deactivate other flash sales of the same level
                DB::table('flash_sales')->where('level_id', $level_id)->where('id', '!=', $value->id)->update([
                    'status' => 0,
                    'is_live' => 0,
                ]);
            }
        
            // Update based on expiry date
            $expiryDate = Carbon::createFromFormat('Y-m-d H:i:s', $value->expiry_date);
            $now = Carbon::now();
        
            if ($expiryDate->lessThanOrEqualTo($now)) {
                DB::table('flash_sales')->where('id', $value->id)->update([
                    'status' => 0,
                    'is_live' => 0,
                ]);
                
                $nextFlashSale = FlashSale::where('level_id', $level_id)
                                          ->where('id', '>', $value->id)
                                          ->orderBy('id', 'asc')
                                          ->first();
        
                if ($nextFlashSale) {
                    DB::table('flash_sales')->where('id', $nextFlashSale->id)->update([
                        'status' => 1,
                        'is_live' => 1,
                    ]);
                } 
            }
        }  
        
        $zone_id = session('zone_id');

        $flashSales = FlashSale::with(['flashSaleZones.zone'])
                        ->whereHas('flashSaleZones.zone', function ($query) use ($zone_id) {
                            $query->where('zones.zone_id', $zone_id);
                        })
                        ->when($request->keyword, function($query) use($request) {
                            return $query->whereIn('keywords', explode(',',$request->keyword));
                        })
                        ->orderBy('id', 'desc')
                        ->where('status', 1)
                        ->paginate(10);        
        
        $booked = DB::table('flash_sale_booked')->get();        
        
        return view('user.flash-sale.list', ['flashSales' => $flashSales,'booked'=>$booked]);
    }
    public function user_register($data){
        
        $validator =  Validator::make($data, [
            'name' => ['required','string', 'max:150'],
            'email' => [
                'required',
                'email', 
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'whatsapp_no' => [
                'required', 
                'numeric', 
                'digits:10',
                Rule::unique('users', 'phone_number')->whereNull('deleted_at'),
            ],
           
        ]);
      
        if($validator->fails()){           
            return 0;

        }else{
             User::create([
                'name'          => $data['name'],
                'email'         => $data['email'],
                'account_type'  => 1,
                'phone_number'  => $data['whatsapp_no'],
                'password'      => Hash::make('12345')
            ]);
            
            return 1;

        }
        
    }
    public function book_sale(Request $request){
      //save customer information to users table 
       $this->user_register($request->post());         
        if(DB::table('flash_sale_booked')->where('sale_id', $request->sale_id)->where('whatsapp_no',$request->whatsapp_no)->whereDate('updated_at','<=',date('Y-m-d H:i:s'))->count()== 0)
        {
            $order_id = rand(1000, 9999);        
            $data = [
                'email'=>$request->email,
                'name'=>$request->name,
            ];
            
            $sale_details = FlashSale::where('id',$request->sale_id)->first();
            
            $brand_details = DB::table('companies as cm')
                                ->leftJoin('flash_sales as fs','fs.company_id','=','cm.id')
                                ->leftJoin('states as s','s.id','=','cm.state_id')
                                ->leftJoin('cities as c','c.id','=','cm.city_id')
                                ->where('fs.id',$request->sale_id)
                                ->select('cm.*','s.state_name as state_id','c.city_name as city_id')
                                ->first();
                               
            $zone_id = session('zone_id');
            $zone_name = DB::table('zones')->where('zone_id',$zone_id)->first();
            
        //     $accountSid ='ACbea25a81743b8f44fa859af35413b20f';       
        //     $authToken = 'c88ae0a87fead237ab77928a8caa0e26';
        //     $twilioNumber = '+16205914477';
        //     $to ='+91-'.$request->whatsapp_no;
        //     $client = new Client($accountSid, $authToken);
        //    $str = 'Your Flash Sale Order has been \r\n Booked, '.$order_id;
        //     $client->messages->create(
        //         $to,
        //         [
        //             "body" =>'Your Flash Sale Order has been Booked ,  Order Id:'.$order_id.'  Actual Price:'.$sale_details->amount.' Offer Price:'.$sale_details->sale_amount.' Order Booked From: '.$zone_name->zone_name,
        //             "from" => $twilioNumber
        //         ]
        //     );
        //     // //    dd('ff');
        //     // // TO Company
        //     $client->messages->create(
        //         '+91-'.$brand_details->phone_number,
        //         [
        //             "body" =>'Your Flash Sale Order has been Booked ,  Order Id:'.$order_id.'  Actual Price:'.$sale_details->amount.' Offer Price:'.$sale_details->sale_amount.' Order Booked From: '.$zone_name->zone_name,
        //             "from" => $twilioNumber
        //         ]
        //     );

        //     // TO Admin
        //     $client->messages->create(
        //         '+91-9629632011',
        //         [
        //             "body" =>'Your Flash Sale Order has been Booked ,  Order Id:'.$order_id.'  Actual Price:'.$sale_details->amount.' Offer Price:'.$sale_details->sale_amount.' Order Booked From: '.$zone_name->zone_name,
        //             "from" => $twilioNumber
        //         ]
        //     );

        //     Mail::send('user.sendmail', ['sale_details' => $sale_details,'brand_details'=>$brand_details,'order_id'=>$order_id], function ($message) use ($data) {
        //         $message->to($data['email'], $data['name'])->subject('Flash Sale Details From Branding Wall !');
        //         $message->from('emarteventures@gmail.com', 'Branding Wall');
        //     });
            
            
        //     Mail::send('user.brandemail', ['sale_details' => $sale_details,'brand_details'=>$brand_details,'order_id'=>$order_id,'data'=>$data], function ($message) use ($brand_details) {
        //         $message->to($brand_details->email, $brand_details->company_name)->subject('One Sale Booked !!');
        //         $message->from('emarteventures@gmail.com', 'Branding Wall');
        //     });
            
            
        //     Mail::send('user.brandemail', ['sale_details' => $sale_details,'brand_details'=>$brand_details,'order_id'=>$order_id,'data'=>$data], function ($message) {
        //         $message->to('regetworld@gmail.com', 'Admin')->subject('One Sale Booked !!');
        //         $message->from('emarteventures@gmail.com', 'Branding Wall');
        //     });
            
           
            $check= DB::table('flash_sale_booked')->insert([
                        'sale_id'=>$request->sale_id,
                        'order_id'=>$order_id,
                        'otp' =>$sale_details->otp,
                        'name'=>$request->name,
                        'email'=>$request->email,
                        'brand_id'=>$brand_details->id,
                        'whatsapp_no'=>$request->whatsapp_no,
                        'total_amount'=>$request->total,
                        'transaction_id'=>$request->transaction_id,
                        'home_delivery'=>$request->home_delivery,
                        'additional_quantity'=>$request->additional_quantity!== null ? $request->additional_quantity : 0
                    ]);
            
            return redirect()->back()->with('success','Booked Successfully Please Check Email/Sms !!');
        }
       
        else{ //sale already booked by same customer & same Day
            return redirect()->back()->with('error','You Already Booked This Offer');
        }
        
        
    }
    
    public static function get_booked($valueId)
    {
        // Example logic to get booked data
        $flashSale = DB::table('flash_sale_booked')->where('sale_id', $valueId)->count();        
        return $flashSale;
    }
    
    public static function view_sale($id){
       
        //Update View Count
        $existingCount = DB::table('flashsale_views')->where('flashsale_id',$id)->first();
        if($existingCount){
            DB::table('flashsale_views')->where('flashsale_id',$id)->update(['views_count' => $existingCount->views_count + 1]);
        }else{
            $brandId = DB::table('flash_sales')->where('id',$id)->first();
            DB::table('flashsale_views')->insert(['views_count' => 1 ,'flashsale_id' =>$id ,'brand_id' =>$brandId->company_id]);
        }
        $flashSale = FlashSale::find($id);
        
        $level_id = $flashSale->level_id;

        $flashSales = FlashSale::whereIn('id', function ($query) use ($level_id) {
            $query->select(DB::raw('MIN(id)'))
                  ->from('flash_sales')
                  ->where('status', 1)
                  ->where('level_id', $level_id)
                  ->groupBy('level_id');
        })->orderBy('id', 'asc')->get(); 
        
        foreach ($flashSales as $key => $value) {
            $booked = DB::table('flash_sale_booked')->where('sale_id', $value->id)->count();
            $level_id = $value->level_id;
        
            if ($booked >= $value->usage_limit) {
                DB::table('flash_sales')->where('id', $value->id)->update([
                    'status' => 0,
                    'is_live' => 0,
                ]);
        
                // Activate the next available flash sale
                $nextFlashSale = FlashSale::where('level_id', $level_id)
                                          ->where('id', '>', $value->id)
                                          ->orderBy('id', 'asc')
                                          ->first();
        
                if ($nextFlashSale) {
                    DB::table('flash_sales')->where('id', $nextFlashSale->id)->update([
                        'status' => 1,
                        'is_live' => 1,
                    ]);
                }
            } else {
                // Deactivate other flash sales of the same level
                DB::table('flash_sales')->where('level_id', $level_id)->where('id', '!=', $value->id)->update([
                    'status' => 0,
                    'is_live' => 0,
                ]);
            }
        
            // Update based on expiry date
            $expiryDate = Carbon::createFromFormat('Y-m-d H:i:s', $value->expiry_date);
            $now = Carbon::now();
        
            if ($expiryDate->lessThanOrEqualTo($now)) {
                DB::table('flash_sales')->where('id', $value->id)->update([
                    'status' => 0,
                    'is_live' => 0,
                ]);
                
                $nextFlashSale = FlashSale::where('level_id', $level_id)
                                          ->where('id', '>', $value->id)
                                          ->orderBy('id', 'asc')
                                          ->first();
        
                if ($nextFlashSale) {
                    DB::table('flash_sales')->where('id', $nextFlashSale->id)->update([
                        'status' => 1,
                        'is_live' => 1,
                    ]);
                } 
            }
        }        
        
        $activeFlashSale = FlashSale::where('id', $id)->first();

        // Get the active flash sale for the specific level
        $model = FlashSale::where('level_id', $activeFlashSale->level_id)
                            ->where('status', 1)
                            ->where('is_live', 1)
                            ->first();
             
        if($model == null){
            return redirect('emart_flash_sale')->with('error','Sale Expired !!');
        }
        return view('user.flash-sale.show',['model' => $model]);
    }

    public function view_bookings($id){
        $booked = DB::table('flash_sale_booked')->where('sale_id', $id)->get();
        if(count($booked) > 0){
          
        return view('user.dashboard.supplier.bookings',['data' => $booked,'flashsale_id' => $id]);
        }
        else{
            return redirect('/dashboard/flash-sale')->with('error','No Bookings Found !!');
        }

    }
    public function verify_booking(Request $request){  
       
        $flashsale = DB::table('flash_sales')->where('otp', $request->otp)->get();    
        if(count($flashsale) > 0){
            $booked = DB::table('flash_sale_booked')->where('sale_id', $request->flashsale_id)
            ->where('whatsapp_no', $request->mobile_no)
            ->count();
            if($booked > 0){
                DB::table('flash_sale_booked')->where('sale_id', $request->flashsale_id)
                        ->where('whatsapp_no', $request->mobile_no)
                        ->update(['status' => 'booked','amount_received' =>$request->received_amount]);
                return response()->json(['status' => 200, 'message' => 'Success']);
            } else{ //OTP WRONG
                return response()->json(['status' => 400, 'message' => 'Invalid']);
            }       
        }else{ // Flashsale not found for this OTP
            return response()->json(['status' => 3, 'message' => 'Invalid OTP']);
        }
               
    }
    
}
