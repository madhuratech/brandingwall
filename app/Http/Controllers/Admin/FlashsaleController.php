<?php

namespace App\Http\Controllers\Admin;
use Auth;
use App\DataTables\Admin\FlashsaleDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Requests\User\FlashSaleRequest;
use App\Models\User;
use DB;
use App\Models\{
    FlashSale,
    FlashSaleZone,
    FlashSaleMedia,
    Zone,
    Supplier
};

class FlashsaleController extends Controller
{
    
    public function index(FlashsaleDataTable $dataTable)
    {
      
        return $dataTable->render('admin.flashsale.index');
    }

    public function create()
    {
        $model = new Flashsale;
        $zones = Zone::dropdown();
        $company = Supplier::dropdown();
        
        return view('admin.flashsale.create', ['zones' => $zones,'model' => $model,'company'=>$company]);
    }

    public function store(Request $request) 
    {       
       
            $level_id   = rand(1000, 9999);           
            $otp        = rand(100, 999);             
            
                $flashSale                          = new FlashSale;
                $flashSale->title                   = $request->title;
                $flashSale->level_id                = $level_id;
                $flashSale->content                 = $request->content;
                $flashSale->usage_limit             = $request->usage_limit;
                $flashSale->navigation_link         = $request->navigation_link;
                $flashSale->sale_type               = $request->sale_type;
                $flashSale->amount                  = $request->amount;
                $flashSale->sale_amount             = $request->sale_amount;
                $flashSale->discount                = $request->discount;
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
                
                if($request->file('media') !== NULL) {
                    $file = $request->file('media');
                    $filename = $file->store('flash-sale-media');
                    $flashSale->media_path = $filename;
                
                }   
                
                
                $flashSale->user_id     = $request->brand_name;
                $flashSale->company_id  = $request->brand_name;
                $flashSale->usage_limit  = $request->usage_limit;
                $flashSale->commission_amount  = $request->commission_amount;
                $flashSale->status      = 1;
                $flashSale->created_by  = 'admin';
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
            
          
          
       
            return redirect()->route(ADMIN_ROUTE_NAME_PREFIX . '.flashsale.index')->with('success', 'Flashsale has been created.');
        
        
    }

    public function show($id)
    {
        $model = User::where('user_id', $id)->first();
        $htmlContent = view('admin.flashsale.view', ['model' => $model])->render();
        return response()->json(['htmlContent' => $htmlContent, 'title' => "Flashsale Details"]);
    }
   
    public function edit($id)
    {
        $model = User::where('user_id', $id)->first();
        return view('admin.flashsale.edit', ['model' => $model]);
    }

}