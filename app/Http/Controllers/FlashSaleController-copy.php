<?php
namespace App\Http\Controllers;
use App\Services\FlashSaleService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\BannerService;
use App\Models\{
    FlashSale,
    FlashSaleLevel,
    Company,
    Zone,
    Banner,
    FlashSaleBooking
};
use DB;
use Storage;
use App\Models\User;
use Illuminate\Validation\{
    Rules,
    Rule
};
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
class FlashSaleController extends Controller
{
    protected $flashSaleService;
    
    public function __construct(FlashSaleService $flashSaleService)
    {
        $this->flashSaleService = $flashSaleService;
    }
    
    // List all active flash sales
    public function index()
    {
        $flashSales = FlashSale::with(['levels' => function($query) {
            $query->where('is_active', 1)->orderBy('level_order');
        }])
        
        ->where('start_date', '<=', now())
        ->where('end_date', '>=', now())
        ->latest()
        ->paginate(9);

        $banner = app(BannerService::class)->getDisplayBanner(request()->path());
       
        return view('user.flashsales.index', compact('flashSales','banner'));
    }

     // List all active flash sales
    
    // Show flash sale details
    public function show($id)
    {
        
        $flashsale = FlashSale::with(['levels' => function($query) {
            $query->where('is_active', true)->orderBy('level_order');
        }])->findOrFail($id); // Find flash sale or throw 404

        // Add this helper function to the view data
        $thisLevelAvailable = function ($flashsale, $level) {
            if ($level->level_order === 1) return true;
            
            $previousLevels = $flashsale->levels
                ->where('level_order', '<', $level->level_order)
                ->where('is_active', true);
                
            foreach ($previousLevels as $prevLevel) {
                if ($prevLevel->available_slots > 0) return false;
            }
            return true;
        };

        $end_timestamp = $flashsale->end_date ? $flashsale->end_date->timestamp : null;

        return view('user.flashsales.show', compact('flashsale', 'thisLevelAvailable', 'end_timestamp'));
    }

    public function create()
    {        
        
        $model = new Flashsale();
        $companyList = Company::dropdownuserId();       
        $areas = Zone::where('state_id',31)->select('id','zone_name')->get();
        
        return view('user.dashboard.flash-sale.form',compact('companyList','areas','model'));
    }

     public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'offer_price'   => 'required|numeric|min:0',
            'actual_price'  => 'required|numeric|min:0|gt:offer_price',
            'discount'      => 'required|numeric|min:0|max:100',
            'discount_type' => 'required|in:percentage,fixed',
            'scheduler_type' => 'required|in:daily,weekly,monthly',
            'start_date'    => 'required|date|after_or_equal:today',
            'end_date'      => 'required|date|after:start_date',
            'is_active'     => 'boolean',
            'levels'        => 'required|array|min:1',
            'description'   => 'nullable|required',
            'levels.*.name' => 'required|string|max:255',
            'levels.*.level_order' => 'required|integer|min:1',
            'levels.*.price' => 'required|numeric|min:0',
            'levels.*.total_slots' => 'required|integer|min:1',
            'levels.*.is_active' => 'boolean',
            'offer_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'locations' => 'nullable|array',
            'locations.*' => 'string'
        ]);

        if ($request->hasFile('offer_banner')) {
            $directory = public_path('flashsale_banners');
            $filename = uniqid() . '.' . $request->file('offer_banner')->getClientOriginalExtension();
             $request->file('offer_banner')->move($directory, $filename);
             $validated['offer_banner'] = 'public/flashsale_banners/' . $filename;
        }
        DB::transaction(function () use ($validated) {
            $otp = rand(1000, 9999); // Generates a 4-digit number
            $offer_id = $this->generateOfferId();
            $flashSale = FlashSale::create([
                'title'             => $validated['title'],
                'offer_id'          => $offer_id,
                'offer_price'       => $validated['offer_price'],
                'actual_price'      => $validated['actual_price'],
                'discount'          => $validated['discount'],
                'discount_type'     => $validated['discount_type'],
                'scheduler_type'    => $validated['scheduler_type'],
                'start_date'        => $validated['start_date'],
                'end_date'          => $validated['end_date'],
                'is_active'         => $validated['is_active'] ?? false,
                'offer_banner'      => $validated['offer_banner'],
                'otp'               => $otp,
                'user_id'           => auth()->user()->id,
                'description'       => $validated['description'],
                'locations'         => isset($validated['locations']) ? json_encode($validated['locations']) : json_encode([])
            ]);

            foreach ($validated['levels'] as $levelData) {
                $flashSale->levels()->create([
                    'name'              => $levelData['name'],
                    'level_order'       => $levelData['level_order'],
                    'price'             => $levelData['price'],
                    'total_slots'       => $levelData['total_slots'],
                    'available_slots'   => $levelData['total_slots'], // Initialize available slots
                    'is_active'         => $levelData['is_active'] ?? true,
                    
                ]);
            }
        });

        return redirect()->route('user.dashboard.flash-sale.index')->with('success', 'Flash sale created successfully!');
    }
    private function generateOfferId($length = 8) {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
        return 'OFFER-' . $randomString;
    }
    public function edit(FlashSale $flashsale)
    {
         $companyList = Company::dropdownuserId();
         $areas = Zone::where('state_id',31)->select('id','zone_name')->get();
        return view('user.dashboard.flash-sale.form', compact('flashsale','companyList','areas'));
    }
    public function update(Request $request, FlashSale $flashsale)
    {

        try {
            $validated = $request->validate([
                    
                    'title' => 'required|string|max:255',
                    'offer_price' => 'required|numeric|min:0',
                    'actual_price' => 'required|numeric|min:0|gt:offer_price',
                    'discount' => 'required|numeric|min:0|max:100',
                    'discount_type' => 'required|in:percentage,fixed',
                    'scheduler_type' => 'required|in:daily,weekly,monthly',
                    'start_date' => 'required|date',
                    'end_date' => 'required|date|after:start_date',
                    'is_active' => 'boolean',
                    'description'   => 'nullable|required',
                    'levels' => 'required|array|min:1',
                    'levels.*.name' => 'required|string|max:255',
                    'levels.*.level_order' => 'required|integer|min:1',
                    'levels.*.price' => 'required|numeric|min:0',
                    'levels.*.total_slots' => 'required|integer|min:1',
                    'levels.*.is_active' => 'boolean',
                    'offer_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                    'locations' => 'nullable|array',
                    'locations.*' => 'nullable|string'
                ]);
                   
            DB::beginTransaction();               
                            
                // Handle new banner upload
                if ($request->hasFile('offer_banner')) {
                   $oldPath = public_path($flashsale->offer_banner);
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                    $directory = public_path('flashsale_banners');
                    $filename = uniqid() . '.' . $request->file('offer_banner')->getClientOriginalExtension();    
                    // Move file to public directory
                    $request->file('offer_banner')->move($directory, $filename);
                    $validated['offer_banner'] ='public/flashsale_banners/' . $filename;
                }
                else {
                    $validated['offer_banner'] = $flashsale->offer_banner;
                }
            // Update flash sale
            $flashsale->update([
                'title' => $validated['title'],
                'offer_price' => $validated['offer_price'],
                'actual_price' => $validated['actual_price'],
                'discount' => $validated['discount'],
                'discount_type' => $validated['discount_type'],
                'scheduler_type' => $validated['scheduler_type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $validated['is_active'] ?? false,
                'offer_banner'=>$validated['offer_banner'],
                'user_id'=>auth()->user()->id,
                'description'=>$validated['description'],
                'locations'  =>isset($validated['locations']) ? json_encode($validated['locations']) : json_encode([])
            ]);

            // Handle levels
            $existingLevelIds = $flashsale->levels->pluck('id')->toArray();
            $updatedLevelIds = [];

            foreach ($validated['levels'] as $levelData) {
                $levelData['is_active'] = $levelData['is_active'] ?? true;
                
                if (isset($levelData['id']) && in_array($levelData['id'], $existingLevelIds)) {
                    // Update existing level
                    $level = $flashsale->levels()->findOrFail($levelData['id']);
                    $level->update([
                        'name' => $levelData['name'],
                        'level_order' => $levelData['level_order'],
                        'price' => $levelData['price'],
                        'total_slots' => $levelData['total_slots'],
                        'is_active' => $levelData['is_active'],
                    ]);
                    $updatedLevelIds[] = $level->id;
                } else {
                    // Create new level
                    $level = $flashsale->levels()->create([
                        'name' => $levelData['name'],
                        'level_order' => $levelData['level_order'],
                        'price' => $levelData['price'],
                        'total_slots' => $levelData['total_slots'],
                        'available_slots' => $levelData['total_slots'],
                        'is_active' => $levelData['is_active'],
                    ]);
                    $updatedLevelIds[] = $level->id;
                }
            }

            // Delete removed levels
            $levelsToDelete = array_diff($existingLevelIds, $updatedLevelIds);
            if (!empty($levelsToDelete)) {
                $flashsale->levels()->whereIn('id', $levelsToDelete)->delete();
            }

            DB::commit();

            return redirect()->route('user.dashboard.flash-sale.index')
                ->with('success', 'Flash sale updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
           dd($e->validator);
            return redirect()->back()
                ->withErrors($e->getMessage())
                ->withInput();
                
        } catch (\Exception $e) {
            DB::rollBack();
             dd($e->getMessage());
            return redirect()->back()
                ->with('error', 'An error occurred: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function storeLevel(Request $request, FlashSale $flashsale)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level_order' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'total_slots' => 'required|integer|min:1',
        ]);

        $validated['available_slots'] = $validated['total_slots'];
        $validated['is_active'] = true;

        $flashsale->levels()->create($validated);

        return back()->with('success', 'Level added successfully!');
    }
    // Handle booking
    public function book(Request $request, FlashSale $flashsale)
    {
      
        $request->validate([
            'level_id' => 'required|exists:flash_sale_levels,id,flash_sale_id,'.$flashsale->id,
            'quantity' => 'required|integer|min:1',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            //'password' => 'sometimes|required|string|min:8|confirmed'
        ]);
        
        try {
             $user = auth()->user();
            
            // Handle guest booking
            if (!$user) {
                $this->user_register($request->post());
                
            }
          
            $booking = $this->flashSaleService->bookSlot(
              
                $flashsale,
                $request->level_id,
                $request->quantity,(object)$request->post()
            );
        
            if($booking){
                $zone_id = session('zone_id');
                $zone_name = DB::table('zones')->where('zone_id',$zone_id)->first();
             
                $msgData = [$flashsale->otp,$flashsale->title,$flashsale->offer_id,$flashsale->actual_price,$flashsale->offer_price,$zone_name->zone_name,'saibabcolony'];
           
                //$this->sendMsg($msgData,$request->phone);//send to user 
            
                //$this->sendMsg($msgData,$user->phone_number);//send to brand owner
                
                //$this->sendMsg($msgData,9629632011);//send to admin
            
                return redirect()->route('user.flashsales.show', $flashsale)
                ->with('success', 'Booking successful! Reference: ' . $booking->booking_reference);
            }
           else{
          
            return redirect()->back()
                ->withInput()
                ->with('error', 'You have already booked this offer today. Only one booking per day allowed');
           }
                
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
     public function user_register($data){
        
        $validator =  Validator::make($data, [
            'name' => ['required','string', 'max:150'],
            'email' => [
                'required',
                'email', 
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'phone' => [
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
                'name'          => $data->name,
                'email'         => $data->email,
                'account_type'  => 1,
                'phone_number'  => $data->phone,
                'password'      => Hash::make('12345')
            ]);
            
            return 1;

        }
        
    }
    public function sendMsg($msgData,$phone){

        $curl = curl_init();
        $postData = [
            "messaging_product" => "whatsapp",
            "recipient_type" => "individual",
            "to" => $phone,
            "type" => "template",
            "template" => [
                "name" => "flashsale_new",
                "language" => [
                    "code" => "en"
                ],
                "components" => [
                    [
                        "type" => "body",
                        "parameters" => [                           
                            [
                                "type" => "text",
                                "text" => $msgData[0]
                            ], 
                            [
                                "type" => "text",
                                "text" => $msgData[1]
                            ],
                            [
                                "type" => "text",
                                "text" => $msgData[2]
                            ],
                            [
                                "type" => "text",
                                "text" => $msgData[3]
                            ],
                            [
                                "type" => "text",
                                "text" => $msgData[4]
                            ],
                            [
                                "type" => "text",
                                "text" => $msgData[5]
                            ],
                            [
                                "type" => "text",
                                "text" => str_replace(["\r", "\n"], ' ', $msgData[6])
                            ]
                        ]
                    ]
                ]
            ]
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.wacto.app/api/v1.0/messages/send-template/919042012011',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer PXJAiU56dE615fHYpBoJSQ',
                'Content-Type: application/json'
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return $response;

    }
   
    public function view_bookings($id){
        $data = FlashSaleBooking::where('flash_sale_id',$id)->get();
         return view('user.dashboard.flash-sale.bookings', compact('data'));
    }

    public function cloneFlashSale($id)
    {
        try {
            // Find the original flash sale with its levels
            $originalFlashSale = FlashSale::with('levels')->findOrFail($id);
            
            // Check if user has permission to clone this flash sale
               if ($originalFlashSale->user_id != auth()->user()->id && 
                    $originalFlashSale->user_id !== (string)auth()->user()->id &&
                    (int)$originalFlashSale->user_id !== auth()->user()->id) {
                    return redirect()->back()->with('error', 'You do not have permission to clone this flash sale.');
                }

            DB::transaction(function () use ($originalFlashSale) {
                // Generate new OTP for cloned flash sale
                $newOtp = rand(1000, 9999);
                
                // Clone the banner file if it exists
                $newBannerPath = null;
                if ($originalFlashSale->offer_banner) {
               
                // Handle different possible path formats
                $originalBannerPath = $originalFlashSale->offer_banner;
                
                // If path starts with 'public/', remove it to get the actual file path
                if (strpos($originalBannerPath, 'public/') === 0) {
                    $originalBannerPath = str_replace('public/', '', $originalBannerPath);
                }
                
                // Construct full path to original file
                $fullOriginalPath = public_path($originalBannerPath);
                
                
                if (file_exists($fullOriginalPath)) {
                    // Ensure directory exists
                    $directory = public_path('flashsale_banners');
                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    
                    // Generate new filename
                    $extension = pathinfo($fullOriginalPath, PATHINFO_EXTENSION);
                    $newFilename = 'clone_' . uniqid() . '.' . $extension;
                    $newBannerFullPath = $directory . '/' . $newFilename;
                   
                    // Copy the file
                    if (copy($fullOriginalPath, $newBannerFullPath)) {
                        // Store relative path for database (without 'public/' prefix)
                        $newBannerPath = 'flashsale_banners/' . $newFilename;
                        \Log::info('Banner copied successfully. New path: ' . $newBannerPath);
                    } else {
                        \Log::error('Failed to copy banner file');
                    }
                } else {
                    \Log::warning('Original banner file does not exist: ' . $fullOriginalPath);
                }
            }
                
                // Create the cloned flash sale
                $clonedFlashSale = FlashSale::create([
                    'title'             => 'Copy of ' . $originalFlashSale->title,
                    'offer_price'       => $originalFlashSale->offer_price,
                    'actual_price'      => $originalFlashSale->actual_price,
                    'discount'          => $originalFlashSale->discount,
                    'discount_type'     => $originalFlashSale->discount_type,
                    'scheduler_type'    => $originalFlashSale->scheduler_type,
                    'start_date'        => now()->addDay()->format('Y-m-d'), // Set to tomorrow
                    'end_date'          => now()->addDays(7)->format('Y-m-d'), // Set to next week
                    'is_active'         => true, // Clone as inactive by default
                    'offer_banner'      => $newBannerPath,
                    'otp'               => $newOtp,
                    'user_id'           => auth()->user()->id,
                    'description'       => $originalFlashSale->description,
                    'locations'         => $originalFlashSale->locations
                ]);

                // Clone all levels
                foreach ($originalFlashSale->levels as $level) {
                    $clonedFlashSale->levels()->create([
                        'name'              => $level->name,
                        'level_order'       => $level->level_order,
                        'price'             => $level->price,
                        'total_slots'       => $level->total_slots,
                        'available_slots'   => $level->total_slots, // Reset available slots
                        'is_active'         => $level->is_active,
                    ]);
                }
            });

            return redirect()->route('user.dashboard.flash-sale.index')
                ->with('success', 'Flash sale cloned successfully! Please update the dates and activate when ready.');
                
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error cloning flash sale: ' . $e->getMessage());
        }
    }
     public function verify_booking(Request $request){  
       
        $flashsale = FlashSale::where('otp', $request->otp)->get();    
        if(count($flashsale) > 0){
            $booked = DB::table('flash_sale_bookings')->where('flash_sale_id', $request->flashsale_id)
            ->where('flash_sale_level_id', $request->flash_sale_level_id)
            ->where('phone', $request->mobile_no)
            ->count();
            if($booked > 0){
                DB::table('flash_sale_bookings')->where('flash_sale_id', $request->flashsale_id)
                    ->where('flash_sale_level_id', $request->flash_sale_level_id)
                    ->where('phone', $request->mobile_no)
                    ->update(['status' => 'confirmed']);
                return response()->json(['status' => 200, 'message' => 'Success']);
            } else{ //OTP WRONG
                return response()->json(['status' => 400, 'message' => 'Invalid']);
            }       
        }else{ // Flashsale not found for this OTP
            return response()->json(['status' => 3, 'message' => 'Invalid OTP']);
        }
               
    }
}