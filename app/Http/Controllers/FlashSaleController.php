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
use App\Services\ImageUploadService;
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
        
        $isOwner = auth()->check() && auth()->id() == $company->user_id;

        if (!$isOwner) {
            // Track brand view count
            $existingCount = DB::table('brand_views')->where('brand_id', $company->user_id)->first();
            if($existingCount){
                DB::table('brand_views')->where('brand_id', $company->user_id)->update(['profile_views_count' => $existingCount->profile_views_count + 1]);
            } else {
                DB::table('brand_views')->insert(['profile_views_count' => 1 ,'brand_id' => $company->user_id]);
            }
        }
        
        // Get active flash sales for this brand (all flash sales if owner is viewing)
        $flashSales = FlashSale::with([
            'levels' => function($query) use ($isOwner) {
                if (!$isOwner) {
                    $query->where('is_active', 1);
                }
                $query->orderBy('level_order');
            },
            'company'
        ])
        ->where('user_id', $company->id);
        
        if (!$isOwner) {
            $flashSales->where('is_active', 1)
                       ->where('start_date', '<=', now())
                       ->where('end_date', '>=', now());
        }
        
        $flashSales = $flashSales->latest()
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
    // List all active flash sales (or dashboard list if in dashboard context)
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Detect dashboard context
        if (request()->routeIs('user.dashboard.flash-sale.index') || request()->is('dashboard/*')) {
            if (!$user) {
                return redirect()->route('login');
            }
            
            $company = Company::where('user_id', $user->id)->first();
            $companyId = $company ? $company->id : $user->id;
            
            $query = FlashSale::with([
                'levels' => function($q) {
                    $q->orderBy('level_order');
                },
                'company'
            ])
            ->where('user_id', $companyId);
            
            // Keyword search
            if ($request->filled('keyword')) {
                $keyword = $request->keyword;
                $query->where(function($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                      ->orWhere('offer_id', 'like', "%{$keyword}%");
                });
            }
            
            // Status filter
            if ($request->filled('status')) {
                $query->where('is_active', $request->status);
            }
            
            $flashSales = $query->latest()->paginate(10);
            
            return view('user.dashboard.flash-sale.index', compact('flashSales'));
        }
        
        // Public list logic
        $isBrandOrSupplier = $user && in_array((int)$user->account_type, [2, 3]);
        
        $query = FlashSale::with(['levels' => function($query) use ($isBrandOrSupplier) {
            if (!$isBrandOrSupplier) {
                $query->where('is_active', 1);
            }
            $query->orderBy('level_order');
        }]);

        if ($isBrandOrSupplier) {
            $company = Company::where('user_id', $user->id)->first();
            $companyId = $company ? $company->id : $user->id;
            
            $query->where(function($q) use ($user, $companyId) {
                $q->where('user_id', $companyId)
                  ->orWhere('user_id', $user->id);
            });
        } else {
            $query->where('is_active', 1)
                  ->where('start_date', '<=', now())
                  ->where('end_date', '>=', now());
        }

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
                // Handle cases with or without spaces around the slash
                $autoLocationParts = explode('/', str_replace(' / ', '/', $autoLocation));
                $autoLocationBase = $autoLocationParts[0];
                
                $searchAutoLoc = str_replace('/', '%', $autoLocationBase);
                $query->where('locations', 'like', "%{$searchAutoLoc}%");
            }
        }

        // Location filter
        if (request()->has('location') && !empty(request('location'))) {
            $location = request('location');
            
            // Replace slashes with % wildcard to handle JSON-escaped slashes (\/) in the DB
            $searchLoc = str_replace('/', '%', $location);
            $query->where('locations', 'like', "%{$searchLoc}%");
            
            // Store selected location in session so BannerService can use it
            $zone = Zone::where('zone_name', 'like', "%{$searchLoc}%")->first();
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
        // Clear zone_id for fresh location check if not coming from zone update or validation errors
        if (!session('from_zone_update') && !session()->has('errors')) {
            session()->forget('zone_id');
        }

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
            'levels.*.actual_price' => 'nullable|numeric|min:0',
            'levels.*.discount_type' => 'required|in:percentage,fixed,combo,no_price',
            'levels.*.discount' => 'nullable|numeric|min:0',
            'levels.*.offer_price' => 'nullable|numeric|min:0',
            'levels.*.total_slots' => 'required|integer|min:1',
            'levels.*.is_active' => 'boolean',
            'levels.*.offer_text' => 'required_if:levels.*.discount_type,combo,no_price|nullable|string|max:255',
            'levels.*.price_range' => 'required_if:levels.*.discount_type,no_price|nullable|string|max:255',
            'offer_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'locations' => 'nullable|array',
            'locations.*' => 'string'
        ]);

        if ($request->hasFile('offer_banner')) {
            $validated['offer_banner'] = ImageUploadService::upload($request->file('offer_banner'), 'flashsale_banners');
        }
        
        DB::transaction(function () use ($validated, $request) {
            $otp = rand(1000, 9999);
            $offer_id = $this->generateOfferId();
            $firstLevel = reset($validated['levels']);
            $firstLevelType = $firstLevel['discount_type'] ?? 'combo';
            $discountType = $firstLevelType === 'no_price' ? 'no_price' : 'combo';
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
                $levelActualPrice = $levelData['actual_price'] ?? 0;
                $levelDiscountType = $levelData['discount_type'] ?? 'percentage';
                $levelDiscount = ($levelDiscountType === 'no_price' || $levelDiscountType === 'combo') ? 0 : ($levelData['discount'] ?? 0);
                $levelOfferPrice = $levelDiscountType === 'no_price' ? 0 : ($levelData['offer_price'] ?? 0);

                $flashSale->levels()->create([
                    'name'              => $levelData['name'],
                    'level_order'       => $levelData['level_order'],
                    'total_slots'       => $levelData['total_slots'],
                    'available_slots'   => $levelData['total_slots'],
                    'is_active'         => $levelData['is_active'] ?? true,
                    'offer_price'       => $levelOfferPrice,
                    'actual_price'      => $levelActualPrice,
                    'discount'          => $levelDiscount,
                    'discount_type'     => $levelDiscountType,
                    'offer_text'        => $levelData['offer_text'] ?? null,
                    'price_range'       => $levelData['price_range'] ?? null,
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
        $user = auth()->user();
        $company = Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;
        
        if ($flashsale->user_id != $companyId) {
            abort(403, 'Unauthorized action.');
        }

        $companyList = Company::dropdownuserId();
        $areas = Zone::where('state_id',31)->select('id','zone_name')->get();
        return view('user.dashboard.flash-sale.form', compact('flashsale','companyList','areas'));
    }
    
    public function update(Request $request, FlashSale $flashsale)
    {
        $user = auth()->user();
        $company = Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;
        
        if ($flashsale->user_id != $companyId) {
            abort(403, 'Unauthorized action.');
        }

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
                'levels.*.id' => 'nullable',
                'levels.*.name' => 'required|string|max:255',
                'levels.*.level_order' => 'required|integer|min:1',
                'levels.*.actual_price' => 'nullable|numeric|min:0',
                'levels.*.discount_type' => 'required|in:percentage,fixed,combo,no_price',
                'levels.*.discount' => 'nullable|numeric|min:0',
                'levels.*.offer_price' => 'nullable|numeric|min:0',
                'levels.*.total_slots' => 'required|integer|min:1',
                'levels.*.is_active' => 'boolean',
                'levels.*.offer_text' => 'required_if:levels.*.discount_type,combo,no_price|nullable|string|max:255',
                'levels.*.price_range' => 'required_if:levels.*.discount_type,no_price|nullable|string|max:255',
                'offer_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'locations' => 'nullable|array',
                'locations.*' => 'nullable|string'
            ]);
               
            DB::beginTransaction();               
                
            if ($request->hasFile('offer_banner')) {
                $validated['offer_banner'] = ImageUploadService::upload($request->file('offer_banner'), 'flashsale_banners', $flashsale->offer_banner);
            } else {
                $validated['offer_banner'] = $flashsale->offer_banner;
            }
            
            $firstLevel = reset($validated['levels']);
            $firstLevelType = $firstLevel['discount_type'] ?? 'combo';
            $discountType = $firstLevelType === 'no_price' ? 'no_price' : 'combo';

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

                $levelActualPrice = $levelData['actual_price'] ?? 0;
                $levelDiscountType = $levelData['discount_type'] ?? 'percentage';
                $levelDiscount = ($levelDiscountType === 'no_price' || $levelDiscountType === 'combo') ? 0 : ($levelData['discount'] ?? 0);
                $levelOfferPrice = $levelDiscountType === 'no_price' ? 0 : ($levelData['offer_price'] ?? 0);
                
                if (isset($levelData['id']) && in_array($levelData['id'], $existingLevelIds)) {
                    $level = $flashsale->levels()->findOrFail($levelData['id']);
                    $level->update([
                        'name' => $levelData['name'],
                        'level_order' => $levelData['level_order'],
                        'total_slots' => $levelData['total_slots'],
                        'actual_price' => $levelActualPrice,
                        'discount_type' => $levelDiscountType,
                        'discount' => $levelDiscount,
                        'offer_price' => $levelOfferPrice,
                        'is_active' => $levelData['is_active'],
                        'offer_text' => $levelData['offer_text'] ?? null,
                    ]);
                    $updatedLevelIds[] = $level->id;
                } else {
                    $level = $flashsale->levels()->create([
                        'name' => $levelData['name'],
                        'level_order' => $levelData['level_order'],
                        'total_slots' => $levelData['total_slots'],
                        'available_slots' => $levelData['total_slots'],
                        'is_active' => $levelData['is_active'],
                        'actual_price' => $levelActualPrice,
                        'discount_type' => $levelDiscountType,
                        'discount' => $levelDiscount,
                        'offer_price' => $levelOfferPrice,
                        'offer_text' => $levelData['offer_text'] ?? null,
                        'price_range' => $levelData['price_range'] ?? null,
                    ]);
                    $updatedLevelIds[] = $level->id;
                }
            }

            $levelsToDelete = array_diff($existingLevelIds, $updatedLevelIds);
            if (!empty($levelsToDelete)) {
                $flashsale->levels()->whereIn('id', $levelsToDelete)->delete();
            }

            DB::commit();

            $redirectBack = request()->input('_redirect_back');
            if ($redirectBack === 'brandflashsale') {
                return redirect(url('dashboard/brandflashsale'))
                    ->with('success', 'Flash sale updated successfully!');
            }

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
        \Illuminate\Support\Facades\Log::info('Booking Started', [
            'flash_sale_id' => $flashsale->id,
            'level_id' => $request->level_id,
            'phone' => $request->phone
        ]);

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
            
            if ($booking) {
                \Illuminate\Support\Facades\Log::info('Booking Saved Successfully', ['booking_id' => $booking->id]);

                // Dispatch background job for WhatsApp notifications synchronously to guarantee delivery
                try {
                    \App\Jobs\SendBookingNotifications::dispatchSync($booking->id);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Error executing SendBookingNotifications: ' . $e->getMessage(), [
                        'booking_id' => $booking->id
                    ]);
                }

                // Keep status as pending (as it is created) - no auto-confirm

                $level = $booking->level;
                $discountType = $level ? strtolower($level->discount_type ?? '') : '';
                
                $priceUsedString = '';
                $offerTypeName = 'Unknown';
                
                if ($discountType === 'percentage') {
                    $offerTypeName = 'Percentage';
                    $priceUsedString = 'Offer Price Used: ₹' . ($level->offer_price ?? 0);
                } else if ($discountType === 'fixed') {
                    $offerTypeName = 'Fixed';
                    $priceUsedString = 'Offer Price Used: ₹' . ($level->offer_price ?? 0);
                } else if ($discountType === 'combo') {
                    $offerTypeName = 'Combo';
                    $priceUsedString = 'Actual Price Used: ₹' . ($level->actual_price ?? 0);
                } else if ($discountType === 'no_price') {
                    $offerTypeName = 'No Price Offer';
                    $priceUsedString = 'Lowest Price Used: ₹' . $booking->points;
                }

                $currentScore = (int) DB::table('flash_sale_bookings')
                    ->where('company_user_id', $booking->company_user_id)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->where('id', '!=', $booking->id)
                    ->sum('points');
                    
                $newScore = $currentScore + $booking->points;

                \Illuminate\Support\Facades\Log::info('Booking ID: ' . $booking->id);
                \Illuminate\Support\Facades\Log::info('Booking Status: Success');
                \Illuminate\Support\Facades\Log::info('Brand ID: ' . $booking->company_user_id);
                \Illuminate\Support\Facades\Log::info('Offer Type: ' . $offerTypeName);
                if ($level) {
                    \Illuminate\Support\Facades\Log::info('Booked Level: ' . ($level->name ?? ''));
                }
                if (!empty($priceUsedString)) {
                    \Illuminate\Support\Facades\Log::info($priceUsedString);
                }
                \Illuminate\Support\Facades\Log::info('Current Score: ' . $currentScore);
                \Illuminate\Support\Facades\Log::info('New Score: ' . $newScore);
                \Illuminate\Support\Facades\Log::info('Database Update: Success');
                \Illuminate\Support\Facades\Log::info('API Response: Success');
                \Illuminate\Support\Facades\Log::info('Frontend Score Loaded: ' . $newScore);

                \Illuminate\Support\Facades\Log::info('Booking Process Completed', ['booking_id' => $booking->id]);
                
                return redirect()->route('user.flashsales.show', $flashsale)
                    ->with('success', 'Booking successful! Reference: ' . $booking->booking_reference);
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'You have already booked this offer today. Only one booking per day allowed');
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Exception in booking process: ' . $e->getMessage());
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
                'flash_sale_id'      => $b->flash_sale_id,
                'flash_sale_level_id' => $b->flash_sale_level_id,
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

            // Backend deduplication check: check if a clone of this same offer by this owner was created in the last 2 seconds
            $ownerId = $company ? $company->id : $user->id;
            $recentClone = FlashSale::where('user_id', $ownerId)
                ->where('title', 'like', 'Copy of ' . $originalFlashSale->title . '%')
                ->where('created_at', '>=', now()->subSeconds(2))
                ->first();
                
            if ($recentClone) {
                $fromParam = request()->query('from');
                if ($fromParam === 'brandflashsale') {
                    return redirect(url('dashboard/brandflashsale'))
                        ->with('success', 'Flash sale cloned successfully!');
                }
                return redirect()->route('user.dashboard.flash-sale.index')
                    ->with('success', 'Flash sale cloned successfully!');
            }

            $clonedFlashSale = DB::transaction(function () use ($originalFlashSale) {
                $newOtp = rand(1000, 9999);
                $offer_id = $this->generateOfferId();
                
                $newBannerPath = null;
                if ($originalFlashSale->offer_banner) {
                    $newBannerPath = ImageUploadService::clone($originalFlashSale->offer_banner, 'flashsale_banners');
                }
                
                $originalTitle = $originalFlashSale->title;
                if (!str_starts_with($originalTitle, 'Copy of ')) {
                    $newTitle = 'Copy of ' . $originalTitle;
                } else {
                    $newTitle = $originalTitle;
                }
                
                $flashSale = $originalFlashSale->replicate(['offer_id', 'otp', 'offer_banner']);
                $flashSale->title = $newTitle;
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
                        'offer_text'        => $level->offer_text,
                        'price_range'       => $level->price_range,
                    ]);
                }

                return $flashSale;
            });

            $redirectBack = request()->input('from', request()->query('from'));
            if ($redirectBack === 'brandflashsale') {
                return redirect(url('dashboard/brandflashsale'))
                    ->with('success', 'Flash sale cloned successfully!');
            }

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
            $booking = FlashSaleBooking::with('level', 'flashSale')
                ->where('flash_sale_id', $request->flashsale_id)
                ->where('flash_sale_level_id', $request->flash_sale_level_id)
                ->where('phone', $request->mobile_no)
                ->first();

            if($booking){
                if ($booking->status !== 'confirmed') {
                    $level = $booking->level;
                    $discountType = $level ? strtolower($level->discount_type ?? '') : '';
                    
                    $priceUsedString = '';
                    $offerTypeName = 'Unknown';
                    
                    if ($discountType === 'percentage') {
                        $offerTypeName = 'Percentage';
                        $priceUsedString = 'Offer Price Used: ₹' . ($level->offer_price ?? 0);
                    } else if ($discountType === 'fixed') {
                        $offerTypeName = 'Fixed';
                        $priceUsedString = 'Offer Price Used: ₹' . ($level->offer_price ?? 0);
                    } else if ($discountType === 'combo') {
                        $offerTypeName = 'Combo';
                        $priceUsedString = 'Actual Price Used: ₹' . ($level->actual_price ?? 0);
                    } else if ($discountType === 'no_price') {
                        $offerTypeName = 'No Price Offer';
                        $priceUsedString = 'Lowest Price Used: ₹' . $booking->points;
                    }

                    // Update status
                    $booking->status = 'confirmed';
                    $booking->save();

                    \Illuminate\Support\Facades\Log::info('Booking ID: ' . $booking->id);
                    \Illuminate\Support\Facades\Log::info('Offer Type: ' . $offerTypeName);
                    if ($level) {
                        \Illuminate\Support\Facades\Log::info('Booked Level: ' . ($level->name ?? ''));
                    }
                    if (!empty($priceUsedString)) {
                        \Illuminate\Support\Facades\Log::info($priceUsedString);
                    }
                    \Illuminate\Support\Facades\Log::info('Score Added: ' . $booking->points);
                    \Illuminate\Support\Facades\Log::info('Brand ID: ' . $booking->company_user_id);
                    \Illuminate\Support\Facades\Log::info('Brand Score Updated Successfully');
                }
                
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
        $user = auth()->user();
        $company = Company::where('user_id', $user->id)->first();
        $companyId = $company ? $company->id : $user->id;
        
        if ($flashsale->user_id != $companyId) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();
            // Delete levels
            $flashsale->levels()->delete();
            
            // Delete banner image file from disk
            if ($flashsale->offer_banner) {
                ImageUploadService::delete($flashsale->offer_banner);
            }
            
            // Delete flash sale
            $flashsale->delete();
            DB::commit();
            
            $redirectBack = request()->input('_redirect_back');
            if ($redirectBack === 'brandflashsale') {
                return redirect(url('dashboard/brandflashsale'))
                    ->with('success', 'Flash sale deleted successfully.');
            }

            return redirect()->back()->with('success', 'Flash sale deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting flash sale: ' . $e->getMessage());
        }
    }
}