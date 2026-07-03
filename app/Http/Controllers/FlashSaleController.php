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
use File;
use Storage;
use App\Models\User;
use Illuminate\Validation\{
    Rules,
    Rule
};
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class FlashSaleController extends Controller
{
    protected $flashSaleService;
    
    public function __construct(FlashSaleService $flashSaleService)
    {
        $this->flashSaleService = $flashSaleService;
    }
    
    public function brandflashsale(Request $request, $brand_id)
    {
        // Track brand view count
        $existingCount = DB::table('brand_views')->where('brand_id', $brand_id)->first();
        if($existingCount){
            DB::table('brand_views')->where('brand_id', $brand_id)->update(['profile_views_count' => $existingCount->profile_views_count + 1]);
        } else {
            DB::table('brand_views')->insert(['profile_views_count' => 1 ,'brand_id' => $brand_id]);
        }
        
        // Get company - try both ways to find it
        $company = Company::where('user_id', $brand_id)->first();
        if (!$company) {
            $company = Company::find($brand_id);
        }
        
        // If no company found, return empty view
        if (!$company) {
            return view('user.brand.brandflashsale', [
                'company' => null,
                'flashSales' => collect(),
                'banner' => null
            ]);
        }
        
        // Get active flash sales for this brand
        $flashSales = FlashSale::with([
            'levels' => function($query) {
                $query->where('is_active', 1)->orderBy('level_order');
            },
            'company'
        ])
        ->where('user_id', $company->id)
        ->where('is_active', 1)
        ->where('start_date', '<=', now())
        ->where('end_date', '>=', now())
        ->latest()
        ->paginate(10);
        
        $banner = app(BannerService::class)->getDisplayBanner(request()->path());
        
        return view('user.brand.brandflashsale', [
            'company' => $company,
            'flashSales' => $flashSales,
            'banner' => $banner
        ]);
    }
    public function userBrandFlashsale()
{
    $user = auth()->user();
    
    if (!$user) {
        return redirect()->route('login');
    }
    
    // Find the company linked to this user
    $company = Company::where('user_id', $user->id)->first();
    
    if ($company) {
        // Self-heal: Update any flash sales incorrectly saved with the user's direct ID instead of company ID
        FlashSale::where('user_id', $user->id)->update(['user_id' => $company->id]);
    }
    
    if (!$company) {
        return view('user.brand.brandflashsale', [
            'company' => null,
            'flashSales' => collect(),
            'banner' => null,
            'message' => 'No company associated with your account'
        ]);
    }
    
    // Get ALL flash sales for this company (NO filters for dashboard)
    $flashSales = FlashSale::with([
        'levels' => function($query) {
            $query->orderBy('level_order');
        },
        'company'
    ])
    ->where('user_id', $company->id)
    ->latest()
    ->paginate(10);
    
    // Add status indicator for each flash sale
    foreach ($flashSales as $sale) {
        $now = now();
        if (!$sale->is_active) {
            $sale->status = 'Inactive';
            $sale->status_class = 'danger';
        } elseif ($sale->start_date > $now) {
            $sale->status = 'Scheduled';
            $sale->status_class = 'warning';
        } elseif ($sale->end_date < $now) {
            $sale->status = 'Expired';
            $sale->status_class = 'secondary';
        } else {
            $sale->status = 'Active';
            $sale->status_class = 'success';
        }
    }
    
    $banner = app(BannerService::class)->getDisplayBanner(request()->path());
    
    return view('user.brand.brandflashsale', [
        'company' => $company,
        'flashSales' => $flashSales,
        'banner' => $banner
    ]);
}
    // List all active flash sales
    public function index()
    {
        $query = FlashSale::with(['levels' => function($query) {
            $query->where('is_active', 1)->orderBy('level_order');
        }])
        ->where('is_active', 1)
        ->where('start_date', '<=', now())
        ->where('end_date', '>=', now());

        // Search functionality
        if (request()->has('search') && !empty(request('search'))) {
            $searchTerm = request('search');
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        // Auto-populate location from session zone_id (e.g., from popup selection)
        $autoLocation = null;
        if (!request()->has('location') && session('zone_id')) {
            $zone = Zone::where('zone_id', session('zone_id'))->first();
            if ($zone) {
                $autoLocation = explode(' - ', $zone->zone_name)[0];
                $autoLocation = explode(' / ', $autoLocation)[0];
                $query->where('locations', 'like', "%{$autoLocation}%");
            }
        }

        // Location filter
        if (request()->has('location') && !empty(request('location'))) {
            $location = request('location');
            $query->where('locations', 'like', "%{$location}%");
            // Store selected location in session so BannerService can use it
            $zone = Zone::where('zone_name', 'like', "%{$location}%")->first();
            if ($zone) {
                session(['zone_id' => $zone->zone_id]);
            }
        } elseif (request()->has('location') && request('location') === '') {
            // Clear location from session when user clears the filter
            session()->forget('zone_id');
        }

        $flashSales = $query->latest()->paginate(12);

        $banner = app(BannerService::class)->getDisplayBanner(request()->path());

        // If AJAX request, return only the grid partial
        if (request()->ajax()) {
            return view('user.flashsales.partials.sales-grid', compact('flashSales'))->render();
        }

        $zones = Zone::where('status', 1)->orderBy('zone_name')->get();

        return view('user.flashsales.index', compact('flashSales', 'banner', 'zones', 'autoLocation'));
    }
    
    // Show flash sale details
    public function show($id)
    {
        $flashsale = FlashSale::with(['levels' => function($query) {
            $query->where('is_active', true)
                ->orderBy('level_order')
                ->withCount(['bookings as booked_slots' => function($q) {
                    $q->where('status', 'confirmed');
                }]);
        }])
        ->with('company')
        ->findOrFail($id);

        $existingCount = DB::table('flashsale_views')->where('flashsale_id',$id)->first();
        if($existingCount){
            DB::table('flashsale_views')->where('flashsale_id',$id)->update(['views_count' => $existingCount->views_count + 1]);
        } else {
            DB::table('flashsale_views')->insert(['views_count' => 1 ,'flashsale_id' => $id,'brand_id'=>$flashsale->user_id]);
        }
        
        // Calculate totals
        $totalSlots = $flashsale->levels->sum('total_slots');
        $bookedSlots = $flashsale->levels->sum('booked_slots');
        
        // Find current available level (first level with available slots)
        $currentLevel = $flashsale->levels->first(function($level) {
            return ($level->total_slots - $level->booked_slots) > 0;
        });
        
        // Helper function to check level availability
        $thisLevelAvailable = function ($flashsale, $level) {
            if ($level->level_order === 1) return true;
            
            $previousLevels = $flashsale->levels
                ->where('level_order', '<', $level->level_order)
                ->where('is_active', true);
                
            foreach ($previousLevels as $prevLevel) {
                if (($prevLevel->total_slots - $prevLevel->booked_slots) > 0) return false;
            }
            return true;
        };

        return view('user.flashsales.show', compact(
            'flashsale',
            'thisLevelAvailable',
            'totalSlots',
            'bookedSlots',
            'currentLevel'
        ));
    }

    public function create()
    {        
        $model = new FlashSale();
        $companyList = Company::dropdownuserId();       
        $areas = Zone::where('state_id',31)->select('id','zone_name')->get();
        
        return view('user.dashboard.flash-sale.form', compact('companyList','areas','model'));
    }

    public function store(Request $request)
    {
        if ($request->has('offer_start_time')) {
            $request->merge(['offer_start_time' => substr($request->offer_start_time, 0, 5)]);
        }
        
        if ($request->has('offer_end_time')) {
            $request->merge(['offer_end_time' => substr($request->offer_end_time, 0, 5)]);
        }
        
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'scheduler_type' => 'required|in:daily,weekly,monthly',
            'start_date'    => 'required|date|after_or_equal:today',
            'end_date'      => 'required|date|after:start_date',
            'is_active'     => 'boolean',
            'levels'        => 'required|array|min:1',
            'description'   => 'nullable|required',
            'instructions' => 'nullable|string',
            'pickup_location' => 'nullable|string',
            'terms_conditions' => 'nullable|string',
            'phone_number' => 'required|string',    
            'offer_start_time' => 'required|date_format:H:i',
            'offer_end_time'   => 'required|date_format:H:i',
            'location_map' => 'required|string',
            'levels.*.name' => 'required|string|max:255',
            'levels.*.level_order' => 'required|integer|min:1',
            'levels.*.actual_price' => 'required|numeric|min:0',
            'levels.*.discount_type' => 'required|in:percentage,fixed',
            'levels.*.discount' => 'required|numeric|min:0',
            'levels.*.offer_price' => 'required|numeric|min:0',
            'levels.*.total_slots' => 'required|integer|min:1',
            'levels.*.is_active' => 'boolean',
            'offer_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'locations' => 'nullable|array',
            'locations.*' => 'string'
        ]);

        if ($request->hasFile('offer_banner')) {
            $directory = public_path('flashsale_banners');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $filename = uniqid() . '.' . $request->file('offer_banner')->getClientOriginalExtension();
            $request->file('offer_banner')->move($directory, $filename);
            $validated['offer_banner'] = 'public/flashsale_banners/' . $filename;
        }
        
        DB::transaction(function () use ($validated, $request) {
            $otp = rand(1000, 9999);
            $offer_id = $this->generateOfferId();
            $flashSale = FlashSale::create([
                'title'             => $validated['title'],               
                'scheduler_type'    => $validated['scheduler_type'],
                'start_date'        => $validated['start_date'],
                'end_date'          => $validated['end_date'],
                'offer_start_time' => $validated['offer_start_time'],
                'offer_end_time' => $validated['offer_end_time'],
                'is_active'         => true,
                'offer_banner'      => $validated['offer_banner'] ?? null,
                'offer_id'          => $offer_id,
                'otp'               => $otp,
                'terms_conditions' => $validated['terms_conditions'],
                'pickup_location' => $validated['pickup_location'],
                'instructions' => $validated['instructions'],
                'additional_order_price' => $request->additional_order_price,
                'location_map'      => $validated['location_map'],
                'phone_number'      => $validated['phone_number'],
                'user_id'           => Company::where('user_id', auth()->user()->id)->value('id') ?? auth()->user()->id,
                'description'       => $validated['description'],
                'locations'         => isset($validated['locations']) ? json_encode($validated['locations']) : json_encode([])
            ]);

            foreach ($validated['levels'] as $levelData) {
                $flashSale->levels()->create([
                    'name'              => $levelData['name'],
                    'level_order'       => $levelData['level_order'],
                    'total_slots'       => $levelData['total_slots'],
                    'available_slots'   => $levelData['total_slots'],
                    'is_active'         => $levelData['is_active'] ?? true,                    
                    'offer_price'       => $levelData['offer_price'],
                    'actual_price'      => $levelData['actual_price'],
                    'discount'          => $levelData['discount'],
                    'discount_type'     => $levelData['discount_type'],
                ]);
            }
        });

        return redirect()->route('user.dashboard.flash-sale.index')->with('success', 'Flash sale created successfully!');
    }
    
    private function generateOfferId($length = 8) 
    {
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
            if ($request->has('offer_start_time')) {
                $request->merge(['offer_start_time' => substr($request->offer_start_time, 0, 5)]);
            }
            
            if ($request->has('offer_end_time')) {
                $request->merge(['offer_end_time' => substr($request->offer_end_time, 0, 5)]);
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'scheduler_type' => 'required|in:daily,weekly,monthly',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after:start_date',   
                'offer_start_time' => 'required|date_format:H:i',
                'offer_end_time'   => 'required|date_format:H:i',
                'is_active' => 'boolean',
                'phone_number' => 'required|string',
                'location_map' => 'required|string',
                'description'   => 'nullable|required',
                'instructions' => 'nullable|string',
                'pickup_location' => 'nullable|string',
                'terms_conditions' => 'nullable|string', 
                'levels' => 'required|array|min:1',
                'levels.*.name' => 'required|string|max:255',
                'levels.*.level_order' => 'required|integer|min:1',
                'levels.*.actual_price' => 'required|numeric|min:0',
                'levels.*.discount_type' => 'required|in:percentage,fixed',
                'levels.*.discount' => 'required|numeric|min:0',
                'levels.*.offer_price' => 'required|numeric|min:0',
                'levels.*.total_slots' => 'required|integer|min:1',
                'levels.*.is_active' => 'boolean',
                'offer_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'locations' => 'nullable|array',
                'locations.*' => 'nullable|string'
            ]);
               
            DB::beginTransaction();               
                
            if ($request->hasFile('offer_banner')) {
                $oldPath = base_path($flashsale->offer_banner);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
                $directory = public_path('flashsale_banners');
                if (!File::exists($directory)) {
                    File::makeDirectory($directory, 0755, true);
                }
                $filename = uniqid() . '.' . $request->file('offer_banner')->getClientOriginalExtension();    
                $request->file('offer_banner')->move($directory, $filename);
                $validated['offer_banner'] = 'public/flashsale_banners/' . $filename;
            } else {
                $validated['offer_banner'] = $flashsale->offer_banner;
            }
            
            $flashsale->update([
                'title' => $validated['title'],
                'additional_order_price' => $request->additional_order_price,
                'scheduler_type' => $validated['scheduler_type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'offer_start_time' => $validated['offer_start_time'],
                'offer_end_time' => $validated['offer_end_time'],
                'is_active' => true,
                'offer_banner' => $validated['offer_banner'],
                'location_map' => $validated['location_map'],
                'phone_number' => $validated['phone_number'],
                'user_id' => Company::where('user_id', auth()->user()->id)->value('id') ?? auth()->user()->id,
                'terms_conditions' => $validated['terms_conditions'],
                'pickup_location' => $validated['pickup_location'],
                'instructions' => $validated['instructions'],
                'description' => $validated['description'],
                'locations' => isset($validated['locations']) ? json_encode($validated['locations']) : json_encode([])
            ]);

            $existingLevelIds = $flashsale->levels->pluck('id')->toArray();
            $updatedLevelIds = [];

            foreach ($validated['levels'] as $levelData) {
                $levelData['is_active'] = $levelData['is_active'] ?? true;
                
                if (isset($levelData['id']) && in_array($levelData['id'], $existingLevelIds)) {
                    $level = $flashsale->levels()->findOrFail($levelData['id']);
                    $level->update([
                        'name' => $levelData['name'],
                        'level_order' => $levelData['level_order'],
                        'total_slots' => $levelData['total_slots'],
                        'actual_price' => $levelData['actual_price'],
                        'discount_type' => $levelData['discount_type'],
                        'discount' => $levelData['discount'],
                        'offer_price' => $levelData['offer_price'],
                        'is_active' => $levelData['is_active'],
                    ]);
                    $updatedLevelIds[] = $level->id;
                } else {
                    $level = $flashsale->levels()->create([
                        'name' => $levelData['name'],
                        'level_order' => $levelData['level_order'],
                        'total_slots' => $levelData['total_slots'],
                        'available_slots' => $levelData['total_slots'],
                        'is_active' => $levelData['is_active'],
                        'actual_price' => $levelData['actual_price'],
                        'discount_type' => $levelData['discount_type'],
                        'discount' => $levelData['discount'],
                        'offer_price' => $levelData['offer_price'],
                    ]);
                    $updatedLevelIds[] = $level->id;
                }
            }

            $levelsToDelete = array_diff($existingLevelIds, $updatedLevelIds);
            if (!empty($levelsToDelete)) {
                $flashsale->levels()->whereIn('id', $levelsToDelete)->delete();
            }

            DB::commit();

            return redirect()->route('user.dashboard.flash-sale.index')
                ->with('success', 'Flash sale updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error updating flash sale: ' . $e->getMessage())
                ->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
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
    
    public function book(Request $request, FlashSale $flashsale)
    {   
        $request->validate([
            'level_id' => 'required|exists:flash_sale_levels,id,flash_sale_id,'.$flashsale->id,
            'quantity' => 'required|integer|min:1',
            'additional_quantity' => 'nullable|integer|min:0',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'total_price' => 'required|numeric|min:0'
        ]);

        try {
            $user = (object)$request->only(['name', 'email', 'phone']);
           
            $bookingData = [
                'quantity' => $request->quantity,
                'additional_quantity' => $request->additional_quantity ?? 0,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone
            ];

            $booking = $this->flashSaleService->bookSlot(
                $flashsale,
                $request->level_id,
                $bookingData,
                $user
            );
           
            $bookedLevel = $flashsale->levels->firstWhere('id', $request->level_id);
    
            if (!$bookedLevel) {
                throw new \Exception("Booked level not found");
            }
            
            $v2Params = [$flashsale->title, $flashsale->offer_id, $bookedLevel->actual_price, $bookedLevel->offer_price];
            $newParams = [$flashsale->pickup_location, $flashsale->location_map, $flashsale->phone_number];
            $v2Template = env('WHATSAPP_TEMPLATE_BOOKED_V2', 'ksl_flashsale_booked_v2');
            $newTemplate = env('WHATSAPP_TEMPLATE_BOOKED_NEW', 'ksl_flashsale_booked_new');

            // --- Recipient 1: Customer ---
            Log::info('Booking WhatsApp: Sending Template 1 (Product/Offer) to Customer', [
                'template' => $v2Template, 'phone' => $request->phone, 'params' => $v2Params
            ]);
            $customerV2 = $this->sendMsg($v2Params, $request->phone, $v2Template);
            if ($customerV2) {
                Log::info('Customer: Template 1 (Product/Offer) sent', ['phone' => $request->phone, 'timestamp' => now()]);
                sleep(3);
                Log::info('Booking WhatsApp: Sending Template 2 (Shop Address) to Customer', [
                    'template' => $newTemplate, 'phone' => $request->phone, 'params' => $newParams
                ]);
                $customerNew = $this->sendMsg($newParams, $request->phone, $newTemplate);
                if ($customerNew) {
                    Log::info('Customer: Template 2 (Shop Address) sent', ['phone' => $request->phone, 'timestamp' => now()]);
                    sleep(2);
                    Log::info('Booking WhatsApp: Sending OTP to Customer', [
                        'phone' => $request->phone
                    ]);
                    $this->sendMsgOTP($flashsale->otp, $request->phone);
                    Log::info('Customer: OTP sent', ['phone' => $request->phone, 'timestamp' => now()]);
                } else {
                    Log::error('Customer: Template 2 (Shop Address) failed', ['phone' => $request->phone, 'timestamp' => now()]);
                }
            } else {
                Log::error('Customer: Template 1 (Product/Offer) failed', ['phone' => $request->phone, 'timestamp' => now()]);
            }

            // --- Recipient 2: Shop Owner ---
            $company = Company::with('user')->find($flashsale->user_id);
            $ownerPhone = $company?->user?->phone_number;
            if ($ownerPhone) {
                Log::info('Booking WhatsApp: Sending Template 1 (Product/Offer) to Shop Owner', [
                    'template' => $v2Template, 'phone' => $ownerPhone, 'params' => $v2Params
                ]);
                $ownerV2 = $this->sendMsg($v2Params, $ownerPhone, $v2Template);
                if ($ownerV2) {
                    Log::info('Shop Owner: Template 1 (Product/Offer) sent', ['phone' => $ownerPhone, 'timestamp' => now()]);
                    sleep(3);
                    Log::info('Booking WhatsApp: Sending Template 2 (Shop Address) to Shop Owner', [
                        'template' => $newTemplate, 'phone' => $ownerPhone, 'params' => $newParams
                    ]);
                    $ownerNew = $this->sendMsg($newParams, $ownerPhone, $newTemplate);
                    if ($ownerNew) {
                        Log::info('Shop Owner: Template 2 (Shop Address) sent', ['phone' => $ownerPhone, 'timestamp' => now()]);
                    } else {
                        Log::error('Shop Owner: Template 2 (Shop Address) failed', ['phone' => $ownerPhone, 'timestamp' => now()]);
                    }
                } else {
                    Log::error('Shop Owner: Template 1 (Product/Offer) failed', ['phone' => $ownerPhone, 'timestamp' => now()]);
                }
            } else {
                Log::warning('Shop Owner: No phone number found', ['company_id' => $flashsale->user_id, 'timestamp' => now()]);
            }

            // --- Recipient 3: Admin ---
            $adminPhone = env('ADMIN_PHONE_NUMBER', '9629632011');
            Log::info('Booking WhatsApp: Sending Template 1 (Product/Offer) to Admin', [
                'template' => $v2Template, 'phone' => $adminPhone, 'params' => $v2Params
            ]);
            $adminV2 = $this->sendMsg($v2Params, $adminPhone, $v2Template);
            if ($adminV2) {
                Log::info('Admin: Template 1 (Product/Offer) sent', ['phone' => $adminPhone, 'timestamp' => now()]);
                sleep(3);
                Log::info('Booking WhatsApp: Sending Template 2 (Shop Address) to Admin', [
                    'template' => $newTemplate, 'phone' => $adminPhone, 'params' => $newParams
                ]);
                $adminNew = $this->sendMsg($newParams, $adminPhone, $newTemplate);
                if ($adminNew) {
                    Log::info('Admin: Template 2 (Shop Address) sent', ['phone' => $adminPhone, 'timestamp' => now()]);
                } else {
                    Log::error('Admin: Template 2 (Shop Address) failed', ['phone' => $adminPhone, 'timestamp' => now()]);
                }
            } else {
                Log::error('Admin: Template 1 (Product/Offer) failed', ['phone' => $adminPhone, 'timestamp' => now()]);
            }
 
            if($booking){
                return redirect()->route('user.flashsales.show', $flashsale)
                    ->with('success', 'Booking successful! Reference: ' . $booking->booking_reference);
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'You have already booked this offer today. Only one booking per day allowed');
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
    
    public function sendMsgOTP($otp, $phone) 
    {
        $curl = curl_init();
        
        $postData = '{
            "messaging_product": "whatsapp",
            "recipient_type": "individual",
            "to": "' . $phone . '",
            "type": "template",
            "template": {
                "name": "flashsale_otp",
                "language": {
                    "code": "en"
                },
                "components": [
                    {
                        "type": "body",
                        "parameters": [
                            {
                                "type": "text",
                                "text": "' . $otp . '"
                            }
                        ]
                    },
                    {
                        "type": "button",
                        "parameters": [
                            {
                                "type": "text",
                                "text": "' . $otp . '"
                            }
                        ],
                        "sub_type": "url",
                        "index": "0"
                    }
                ]
            }
        }';

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.wacto.app/api/v1.0/messages/send-template/919042012011',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer PXJAiU56dE615fHYpBoJSQ'
            ),
        ));

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        if ($response === false) {
            Log::error('WhatsApp OTP cURL failed', [
                'phone' => $phone,
                'curl_error' => $curlError
            ]);
        } elseif ($httpCode !== 200) {
            Log::error('WhatsApp OTP API error', [
                'phone' => $phone,
                'http_code' => $httpCode,
                'response' => $response
            ]);
        } else {
            $responseData = json_decode($response, true);
            if (isset($responseData['error'])) {
                Log::error('WhatsApp OTP API returned error in body', [
                    'phone' => $phone,
                    'wacto_error' => $responseData['error']['message'] ?? 'Unknown',
                    'wacto_code' => $responseData['error']['code'] ?? null,
                    'full_response' => $responseData
                ]);
            } else {
                Log::info('WhatsApp OTP sent successfully', [
                    'phone' => $phone,
                    'http_code' => $httpCode,
                    'response' => $responseData
                ]);
            }
        }

        return $response;
    }
    
    public function sendMsg($msgData, $phone, $templateName = null)
    {
        $curl = curl_init();

        $templateName = $templateName ?: env('WHATSAPP_TEMPLATE_BOOKED', 'ksl_flashsale_booked');

        $parameters = [];
        foreach ($msgData as $param) {
            $parameters[] = ["type" => "text", "text" => str_replace(["\r", "\n"], ' ', $param ?? '')];
        }

        $postData = [
            "messaging_product" => "whatsapp",
            "recipient_type" => "individual",
            "to" => $phone,
            "type" => "template",
            "template" => [
                "name" => $templateName,
                "language" => [
                    "code" => "en"
                ],
                "components" => [
                    [
                        "type" => "body",
                        "parameters" => $parameters
                    ]
                ]
            ]
        ];

        Log::info('WhatsApp Request', [
            'template' => $templateName,
            'phone' => $phone,
            'param_count' => count($parameters),
            'msgData' => $msgData,
            'payload' => $postData
        ]);

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.wacto.app/api/v1.0/messages/send-template/919042012011',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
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
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        if ($response === false) {
            Log::error('WhatsApp API cURL failed', [
                'template' => $templateName,
                'phone' => $phone,
                'curl_error' => $curlError,
                'data' => $msgData
            ]);

            return false;
        } elseif ($httpCode !== 200) {
            Log::error('WhatsApp API error', [
                'template' => $templateName,
                'phone' => $phone,
                'http_code' => $httpCode,
                'response' => $response
            ]);

            return false;
        }

        $responseData = json_decode($response, true);

        if (isset($responseData['error'])) {
            Log::error('WhatsApp API returned error in body', [
                'template' => $templateName,
                'phone' => $phone,
                'wacto_error' => $responseData['error']['message'] ?? 'Unknown',
                'wacto_code' => $responseData['error']['code'] ?? null,
                'full_response' => $responseData
            ]);
            return false;
        }

        Log::info('WhatsApp sent successfully', [
            'template' => $templateName,
            'phone' => $phone,
            'http_code' => $httpCode,
            'response' => $responseData
        ]);

        return true;
    }
    
    
    
    public function user_register($data)
    {
        $validator = Validator::make($data, [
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
        } else {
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
    
    public function view_bookings($id)
    {
        $data = FlashSaleBooking::where('flash_sale_id', $id)->orderBy('id','desc')->get();
        return view('user.dashboard.flash-sale.bookings', compact('data'));
    }

    public function getBookingsData($id)
    {
        $bookings = FlashSaleBooking::with('flashSale', 'level')
            ->where('flash_sale_id', $id)
            ->orderBy('id', 'desc')
            ->get();

        $flashSale = FlashSale::find($id);

        $summary = [
            'total_bookings' => $bookings->count(),
            'total_quantity' => (int) $bookings->sum('quantity'),
            'total_revenue'  => (float) $bookings->sum('total_amount'),
            'pending'        => $bookings->where('status', 'pending')->count(),
            'confirmed'      => $bookings->where('status', 'confirmed')->count(),
            'cancelled'      => $bookings->where('status', 'cancelled')->count(),
        ];

        $formatted = $bookings->map(function ($b) {
            $unitPrice = $b->level ? $b->level->offer_price : 0;
            return [
                'id'                => $b->id,
                'booking_reference' => $b->booking_reference,
                'deal_name'         => $b->flashSale->title ?? '',
                'customer_name'     => $b->customer_name,
                'phone'             => $b->phone,
                'quantity'          => (int) $b->quantity,
                'unit_price'        => (float) $unitPrice,
                'total_amount'      => (float) $b->total_amount,
                'booking_date'      => $b->booking_date
                    ? $b->booking_date->format('d-m-Y h:i A')
                    : ($b->created_at ? $b->created_at->format('d-m-Y h:i A') : ''),
                'payment_status'    => $b->payment_status ?? '-',
                'status'            => ucfirst($b->status),
            ];
        });

        return response()->json([
            'success'   => true,
            'bookings'  => $formatted,
            'summary'   => $summary,
            'sale_name' => $flashSale?->title ?? '',
        ]);
    }

    public function getBrandBookingsData()
    {
        $user = auth()->user();
        $company = Company::where('user_id', $user->id)->first();

        if (!$company) {
            return response()->json([
                'success'  => false,
                'bookings' => [],
                'summary'  => [
                    'total_deals'          => 0,
                    'total_bookings'       => 0,
                    'total_quantity_booked' => 0,
                    'remaining_quantity'    => 0,
                    'total_revenue'        => 0,
                    'pending_bookings'     => 0,
                    'confirmed_bookings'   => 0,
                    'cancelled_bookings'   => 0,
                ],
            ]);
        }

        $flashSaleIds = FlashSale::where('user_id', $company->id)->pluck('id');

        if ($flashSaleIds->isEmpty()) {
            return response()->json([
                'success'  => true,
                'bookings' => [],
                'summary'  => [
                    'total_deals'          => 0,
                    'total_bookings'       => 0,
                    'total_quantity_booked' => 0,
                    'remaining_quantity'    => 0,
                    'total_revenue'        => 0,
                    'pending_bookings'     => 0,
                    'confirmed_bookings'   => 0,
                    'cancelled_bookings'   => 0,
                ],
            ]);
        }

        $bookings = FlashSaleBooking::with('flashSale', 'level')
            ->whereIn('flash_sale_id', $flashSaleIds)
            ->orderBy('id', 'desc')
            ->get();

        $allLevels = FlashSaleLevel::whereIn('flash_sale_id', $flashSaleIds)->get();
        $totalSlots = $allLevels->sum('total_slots');
        $availableSlots = $allLevels->sum('available_slots');

        $summary = [
            'total_deals'           => $flashSaleIds->count(),
            'total_bookings'        => $bookings->count(),
            'total_quantity_booked' => (int) $bookings->sum('quantity'),
            'remaining_quantity'    => (int) $availableSlots,
            'total_revenue'         => (float) $bookings->sum('total_amount'),
            'pending_bookings'      => $bookings->where('status', 'pending')->count(),
            'confirmed_bookings'    => $bookings->where('status', 'confirmed')->count(),
            'cancelled_bookings'    => $bookings->where('status', 'cancelled')->count(),
        ];

        $formatted = $bookings->map(function ($b) {
            return [
                'id'                 => $b->id,
                'booking_reference'  => $b->booking_reference,
                'deal_name'          => $b->flashSale->title ?? '',
                'customer_name'      => $b->customer_name,
                'phone'              => $b->phone,
                'email'              => $b->email ?? '-',
                'quantity'           => (int) $b->quantity,
                'available_quantity' => (int) ($b->level->available_slots ?? 0),
                'total_quantity'     => (int) ($b->level->total_slots ?? 0),
                'booking_amount'     => (float) $b->total_amount,
                'payment_status'     => $b->payment_status ?? '-',
                'status'             => ucfirst($b->status),
                'booking_date'       => $b->booking_date
                    ? $b->booking_date->format('d-m-Y h:i A')
                    : ($b->created_at ? $b->created_at->format('d-m-Y h:i A') : ''),
            ];
        });

        return response()->json([
            'success'  => true,
            'bookings' => $formatted,
            'summary'  => $summary,
        ]);
    }

    public function cloneFlashSale($id)
    {
        try {
            $originalFlashSale = FlashSale::with('levels')->findOrFail($id);
            
            $user = auth()->user();
            $company = Company::where('user_id', $user->id)->first();
            
            $isOwner = false;
            if ($originalFlashSale->user_id == $user->id || 
                ($company && $originalFlashSale->user_id == $company->id)) {
                $isOwner = true;
            }
            
            if (!$isOwner) {
                return redirect()->back()->with('error', 'You do not have permission to clone this flash sale.');
            }

            $clonedFlashSale = DB::transaction(function () use ($originalFlashSale) {
                $newOtp = rand(1000, 9999);
                $offer_id = $this->generateOfferId();
                
                $newBannerPath = null;
                if ($originalFlashSale->offer_banner) {
                    $oldPath = base_path($originalFlashSale->offer_banner);
                    if (File::exists($oldPath)) {
                        $extension = File::extension($oldPath);
                        $filename = uniqid() . '.' . $extension;
                        $directory = public_path('flashsale_banners');
                        if (!File::exists($directory)) {
                            File::makeDirectory($directory, 0755, true);
                        }
                        $newPath = $directory . '/' . $filename;
                        File::copy($oldPath, $newPath);
                        $newBannerPath = 'public/flashsale_banners/' . $filename;
                    } else {
                        $newBannerPath = $originalFlashSale->offer_banner;
                    }
                }
                
                $flashSale = $originalFlashSale->replicate(['offer_id', 'otp', 'offer_banner']);
                $flashSale->offer_id = $offer_id;
                $flashSale->otp = $newOtp;
                $flashSale->offer_banner = $newBannerPath;
                $flashSale->is_active = true;
                $flashSale->save();

                \Log::info('CLONE_DEBUG: FlashSale cloned', [
                    'new_id' => $flashSale->id,
                    'user_id' => $flashSale->user_id,
                    'title' => $flashSale->title,
                    'is_active' => $flashSale->is_active,
                    'original_id' => $originalFlashSale->id,
                    'created_at' => $flashSale->created_at,
                    'updated_at' => $flashSale->updated_at,
                ]);

                foreach ($originalFlashSale->levels as $level) {
                    $flashSale->levels()->create([
                        'name'              => $level->name,
                        'level_order'       => $level->level_order,
                        'total_slots'       => $level->total_slots,
                        'available_slots'   => $level->total_slots,
                        'is_active'         => $level->is_active ?? true,                    
                        'offer_price'       => $level->offer_price,
                        'actual_price'      => $level->actual_price,
                        'discount'          => $level->discount,
                        'discount_type'     => $level->discount_type,
                    ]);
                }

                return $flashSale;
            });

            return redirect()->route('user.dashboard.flash-sale.index')
                ->with('success', 'Flash sale cloned successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error cloning flash sale: ' . $e->getMessage());
        }
    }
    
    public function verify_booking(Request $request)
    {       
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
            } else {
                return response()->json(['status' => 400, 'message' => 'Invalid']);
            }       
        } else {
            return response()->json(['status' => 3, 'message' => 'Invalid OTP']);
        }
    }
    
    public function destroy(FlashSale $flashsale)
    {        
        try {
            DB::beginTransaction();
            // Delete levels
            $flashsale->levels()->delete();
            
            // Delete banner image file from disk
            if ($flashsale->offer_banner) {
                $bannerPath = base_path($flashsale->offer_banner);
                if (File::exists($bannerPath)) {
                    File::delete($bannerPath);
                }
            }
            
            // Delete flash sale
            $flashsale->delete();
            DB::commit();
            
            return redirect()->route('user.dashboard.flash-sale.index')->with('success', 'Flash sale deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting flash sale: ' . $e->getMessage());
        }
    }
}