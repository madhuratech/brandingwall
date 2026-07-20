<?php

namespace App\Http\Controllers;

use App\Services\ImageUploadService;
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
  
class EVoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {      
       
        $flashSales = Evoucher::when(auth()->guard('web')->check(), function($query) {
            return $query->where('company_id', Auth::guard('web')->user()->company->id);
        })
       
        ->orderBy('id', 'desc')
        ->paginate(10);
      
        return view('user.dashboard.evoucher.index', ['flashSales' => $flashSales]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = new Evoucher;
        $zones = Zone::dropdown();
        return view('user.dashboard.evoucher.form', ['zones' => $zones, 'model' => $model]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $model = $this->save($request);
        return redirect()->route('user.dashboard.evoucher.index')->with('success', 'Flash sale has been created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $model = Evoucher::where('id', $id)->first();
        $zoneIds = EvoucherZone::where('evoucher_id', $model->getKey())->pluck('zone_id')->toArray();
        $targetedLocation = Zone::select(DB::raw("CONCAT(zone_name, ' - ', cities.city_name) AS zone_name"))->join('cities', 'zones.city_id', '=', 'cities.id')->whereIn('zones.id', $zoneIds)->get();
       
        return view('user.dashboard.evoucher.show', ['targetedLocation' => $targetedLocation, 'model' => $model]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {       
        $zones = Zone::dropdown();
        $model = Evoucher::where('id', $id)->first();
        $model->target_location = EvoucherZone::where('evoucher_id', $id)->pluck('zone_id')->toArray();
        
        return view('user.dashboard.evoucher.form', ['zones' => $zones, 'model' => $model]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
       
        $model = $this->save($request, $id);
        return redirect()->route('user.dashboard.evoucher.index')->with('success', 'Evougher has been updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $evoucher = Evoucher::where('flash_sale_id', $id)->first();
        if ($evoucher) {
            if ($evoucher->image) {
                ImageUploadService::delete($evoucher->image);
            }
            $evoucher->delete();
        }
        return redirect()->route('user.dashboard.evoucher.index')->with('success', 'Evougher has been deleted');
    }

  
    public function save($request, $id = null)
    {       
       
        if ($id == null) 
        {
            $level_id   = rand(1000, 9999);           
            $otp        = rand(100, 999);             
            
                $flashSale                          = new Evoucher;
                $flashSale->title                   = $request->title;
                $flashSale->description             = $request->description;
                $flashSale->evoucher_value          = $request->evoucher_value; 
                $flashSale->keywords                = $request->keywords;
                $flashSale->end_date                = $request->end_date;
                $flashSale->start_date              = $request->start_date;
                $flashSale->instruction_for_use     = $request->instruction_for_use;
                $flashSale->terms_note              = $request->terms_note;
                $flashSale->pickup_location         = $request->pickup_location;
                $flashSale->otp                     = $otp;
               
                if($request->file('media') !== NULL) {
                    $flashSale->image = ImageUploadService::upload($request->file('media'), 'evoucher-media');
                }     
                      
                $flashSale->company_id  = Auth::guard('web')->user()->company->id;
                $flashSale->status      = 1;
                $flashSale->save();
                
                $flashSaleId = $flashSale->id;
            
                $existingZones = EvoucherZone::where('evoucher_id', $flashSaleId)->pluck('zone_id')->toArray();
                foreach ($request->target_location as $key_k => $value) {
                    $aZone = EvoucherZone::where('evoucher_id', $flashSaleId)->where('zone_id', $value)->first();
                    if ($aZone) {
                        $flashSaleZone = EvoucherZone::where('evoucher_id', $flashSaleId)->where('zone_id', $value)->update(['status' => ITEM_STATUS_ACTIVE]);
                    } else {
                        $flashSaleZone = new EvoucherZone();
                        $flashSaleZone = $flashSaleZone->fill([
                            'evoucher_id' => $flashSaleId,
                            'zone_id' => $value
                        ]);
                        $flashSaleZone->save();
                    }
                }
                $deleteZones = array_diff($existingZones, $request->target_location);
                EvoucherZone::where('evoucher_id', $flashSaleId)->whereIn('zone_id', $deleteZones)->update(['status' => ITEM_STATUS_INACTIVE]);
            
            
            return $flashSale;
            
         }
        // Update
        if ($id) {
           
            $flashSale = Evoucher::where('id', $id)->first();
           
            $flashSale->title                   = $request->title;
                $flashSale->description             = $request->description;
                $flashSale->evoucher_value          = $request->evoucher_value; 
                $flashSale->keywords                = $request->keywords;
                $flashSale->end_date                = $request->end_date;
                $flashSale->start_date              = $request->start_date;
                $flashSale->instruction_for_use     = $request->instruction_for_use;
                $flashSale->terms_note              = $request->terms_note;
                $flashSale->pickup_location         = $request->pickup_location;
                $flashSale->status = 1;
            if($request->media !== NULL) {
                $flashSale->image = ImageUploadService::upload($request->file('media'), 'evoucher-media', $flashSale->image ?? null);
             }    
            $flashSale->save();
           
            /** Save Zones */
            
            $existingZones = EvoucherZone::where('evoucher_id', $id)->pluck('zone_id')->toArray();
            
            foreach ($request->target_location as $key => $value) {
                $aZone = EvoucherZone::where('evoucher_id', $id)->where('zone_id', $value)->first();
                if ($aZone) {
                    $flashSaleZone = EvoucherZone::where('evoucher_id', $id)->where('zone_id', $value)->update(['status' => ITEM_STATUS_ACTIVE]);
                } else {
                    $flashSaleZone = new EvoucherZone();
                    $flashSaleZone = $flashSaleZone->fill([
                        'evoucher_id' => $id,
                        'zone_id' => $value
                    ]);
                    $flashSaleZone->save();
                }
            }
            $deleteZones = array_diff($existingZones, $request->target_location);
            EvoucherZone::where('evoucher_id', $id)->whereIn('zone_id', $deleteZones)->update(['status' => ITEM_STATUS_ACTIVE]);
          
            
            return $flashSale;
        
        }
       
    }


    public function status(Request $request)
    {
        $flashSale = Evoucher::where('flash_sale_id', $request->flash_sale_id)->first();
        $flashSale->status = $request->status;
        $flashSale->save();
        return redirect()->back()->with('success', 'Flash sale status has been updated');
    }
   
    
    public function list_page(Request $request)
    {
        // Fetch flash sales considering manually reactivated ones
        $flashSales = Evoucher::whereIn('id', function ($query) {
            $query->select(DB::raw('MIN(id)'))
                  ->from('flash_sales')
                  ->where('status', 1)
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
                $nextFlashSale = Evoucher::where('level_id', $level_id)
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
                
                $nextFlashSale = Evoucher::where('level_id', $level_id)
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

        $flashSales = Evoucher::with(['flashSaleZones.zone'])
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
        
        return view('user.evoucher.list', ['flashSales' => $flashSales,'booked'=>$booked]);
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
    public static function get_booked($valueId)
    {
        // Example logic to get booked data
        $flashSale = DB::table('flash_sale_booked')->where('sale_id', $valueId)->count();        
        return $flashSale;
    }
    
    public static function view_url($id){
       
    }

    public function view_bookings($id){
        $booked = DB::table('evoucher_booked')->where('evoucher_id', $id)->get();
        if(count($booked) > 0){
            return view('user.dashboard.evoucher.bookings',['data' => $booked,'evoucher_id' => $id]);
        }
        else{
            return redirect('/dashboard/evoucher')->with('error','No Bookings Found !!');
        }

    }   
    
    
    public function verify_booking(Request $request){  
       
        $flashsale = DB::table('evouchers')->where('otp', $request->otp)->get();    
        if(count($flashsale) > 0){
            $booked = DB::table('evoucher_booked')->where('evoucher_id', $request->evoucher_id)
            ->where('whatsapp_no', $request->mobile_no)
            ->count();
            if($booked > 0){
                DB::table('evoucher_booked')->where('evoucher_id', $request->evoucher_id)
                        ->where('whatsapp_no', $request->mobile_no)
                        ->update(['status' => 'completed']);

                $reward_points = DB::table('evouchers')->where('id',$request->evoucher_id)->select('evoucher_value')->first();
                
                DB::table('evoucher_wallet')->where('evoucher_id', $request->evoucher_id)
                 ->where('phone_number', $request->mobile_no)
                 ->decrement('reward_points', $reward_points->evoucher_value);
                
                return response()->json(['status' => 200, 'message' => 'Success']);
            } else{ //OTP WRONG
                return response()->json(['status' => 400, 'message' => 'Invalid']);
            }       
        }else{ // Flashsale not found for this OTP
            return response()->json(['status' => 3, 'message' => 'Invalid OTP']);
        }
               
    }


    // User Part

    public function user_evoucher(){
        
    }
    
}
