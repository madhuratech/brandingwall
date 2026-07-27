<?php

namespace App\Http\Controllers\Admin;

use App\Services\ImageUploadService;
use DB;
use Storage;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use App\Models\{
    FlashSale,
    FlashSaleLevel,
    Company,
    Zone
};

class AdminFlashSaleController extends Controller
{
    // Display all flash sales
    public function index(Request $request)
    {
        $query = FlashSale::with('company')->latest();
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('offer_id', 'like', "%{$search}%")
                  ->orWhere('locations', 'like', "%{$search}%")
                  ->orWhereHas('company', function($cq) use ($search) {
                      $cq->where('company_name', 'like', "%{$search}%");
                  });
                
                if (strtolower($search) === 'active') {
                    $q->orWhere('is_active', 1);
                } elseif (strtolower($search) === 'inactive') {
                    $q->orWhere('is_active', 0);
                }
            });
        }
        
        $flashSales = $query->paginate(10)->withQueryString();
        $companies = Company::orderBy('company_name')->get();

        Log::info('ADMIN_INDEX_DEBUG: FlashSales page loaded', [
            'total' => $flashSales->total(),
            'current_page' => $flashSales->currentPage(),
            'per_page' => $flashSales->perPage(),
            'ids_on_page' => $flashSales->pluck('id')->toArray(),
        ]);

        return view('admin.flashsales.index', compact('flashSales', 'companies'));
    }

    // Show create form
    public function create()
{
    // FIXED: Get companies with correct ID format
    $companyList = Company::pluck('company_name', 'id')->toArray();
    $areas = Zone::where('state_id',31)->select('id','zone_name')->get();
   
    return view('admin.flashsales.create', compact('companyList', 'areas'));
}

    // Store new flash sale
    public function store(Request $request)
    {
        if ($request->has('offer_start_time')) {
            $request->merge(['offer_start_time' => substr($request->offer_start_time, 0, 5)]);
        }
        
        if ($request->has('offer_end_time')) {
            $request->merge(['offer_end_time' => substr($request->offer_end_time, 0, 5)]);
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'scheduler_type' => 'required|in:daily,weekly,monthly',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',           
            'offer_start_time' => 'required|date_format:H:i',
            'offer_end_time'   => 'required|date_format:H:i',
            'is_active' => 'boolean',
            'description' => 'required|string',
            'instructions' => 'required|string',
            'phone_number' => 'required|string',
            'location_map' => 'required|string',
            'pickup_location' => 'required|string',
            'terms_conditions' => 'required|string',
            'levels' => 'required|array|min:1',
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
            'locations' => 'required|array|min:1',
            'locations.*' => 'string'
        ]);

        try {
            DB::beginTransaction();
            $otp = rand(1000, 9999);
            $offer_id = $this->generateOfferId();
            
            $bannerPath = null;
            if ($request->hasFile('offer_banner')) {
                $bannerPath = ImageUploadService::upload($request->file('offer_banner'), 'flashsale_banners');
            }

            $firstLevel = reset($validated['levels']);
            $firstLevelType = $firstLevel['discount_type'] ?? 'combo';
            $discountType = $firstLevelType === 'no_price' ? 'no_price' : 'combo';

            $flashSale = FlashSale::create([
                'title' => $validated['title'],
                'offer_id' => $offer_id,
                'otp' => $otp,
                'user_id' => $validated['company_id'],
                'additional_order_price' => $request->additional_order_price,
                'scheduler_type' => $validated['scheduler_type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'offer_start_time' => $validated['offer_start_time'],
                'offer_end_time' => $validated['offer_end_time'],
                'is_active' => $validated['is_active'] ?? false,
                'offer_banner' => $bannerPath,
                'description' => $validated['description'],
                'location_map' => $validated['location_map'],
                'phone_number' => $validated['phone_number'],
                'terms_conditions' => $validated['terms_conditions'],
                'pickup_location' => $validated['pickup_location'],
                'instructions' => $validated['instructions'],
                'locations' => json_encode($validated['locations'])
            ]);

            foreach ($validated['levels'] as $levelData) {
                $levelActualPrice = $levelData['actual_price'] ?? 0;
                $levelDiscountType = $levelData['discount_type'] ?? 'percentage';
                $levelDiscount = ($levelDiscountType === 'no_price' || $levelDiscountType === 'combo') ? 0 : ($levelData['discount'] ?? 0);
                $levelOfferPrice = $levelDiscountType === 'no_price' ? 0 : ($levelData['offer_price'] ?? 0);

                $flashSale->levels()->create([
                    'name' => $levelData['name'],
                    'level_order' => $levelData['level_order'],
                    'actual_price' => $levelActualPrice,
                    'discount_type' => $levelDiscountType,
                    'discount' => $levelDiscount,
                    'offer_price' => $levelOfferPrice,
                    'total_slots' => $levelData['total_slots'],
                    'available_slots' => $levelData['total_slots'],
                    'is_active' => $levelData['is_active'] ?? true,
                    'offer_text' => $levelData['offer_text'] ?? null,
                    'price_range' => $levelData['price_range'] ?? null
                ]);
            }

            DB::commit();

            return redirect()->route('admin.flashsales.index')
                ->with('success', 'Flash sale created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error creating flash sale: ' . $e->getMessage())
                ->withInput();
        }
    }

   public function edit(FlashSale $flashsale)
{
    // FIXED: Get companies with correct ID format
    $companyList = Company::pluck('company_name', 'id')->toArray();
    $areas = Zone::where('state_id',31)->select('id','zone_name')->get();
    
    return view('admin.flashsales.edit', compact('flashsale', 'companyList', 'areas'));
}

    // Update flash sale
    public function update(Request $request, FlashSale $flashsale)
    {
        if ($request->has('offer_start_time')) {
            $request->merge(['offer_start_time' => substr($request->offer_start_time, 0, 5)]);
        }
        
        if ($request->has('offer_end_time')) {
            $request->merge(['offer_end_time' => substr($request->offer_end_time, 0, 5)]);
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'scheduler_type' => 'required|in:daily,weekly,monthly',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',            
            'offer_start_time' => 'required|date_format:H:i',
            'offer_end_time'   => 'required|date_format:H:i',
            'phone_number' => 'required|string',
            'location_map' => 'required|string',
            'is_active' => 'boolean',
            'description' => 'required|string',
            'instructions' => 'required|string',
            'pickup_location' => 'required|string',
            'terms_conditions' => 'required|string',
            'levels' => 'required|array|min:1',
            'levels.*.id' => 'sometimes|exists:flash_sale_levels,id',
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
            'locations' => 'required|array|min:1',
            'locations.*' => 'string'
        ]);

        try {
            DB::beginTransaction();

            $bannerPath = $flashsale->offer_banner;
            if ($request->hasFile('offer_banner')) {
                $bannerPath = ImageUploadService::upload($request->file('offer_banner'), 'flashsale_banners', $flashsale->offer_banner);
            }

            $firstLevel = reset($validated['levels']);
            $firstLevelType = $firstLevel['discount_type'] ?? 'combo';
            $discountType = $firstLevelType === 'no_price' ? 'no_price' : 'combo';

            $flashsale->update([
                'title' => $validated['title'],
                'user_id' => $validated['company_id'],
                'scheduler_type' => $validated['scheduler_type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'offer_start_time' => $validated['offer_start_time'],
                'offer_end_time' => $validated['offer_end_time'],
                'is_active' => $validated['is_active'] ?? false,
                'offer_banner' => $bannerPath,
                'description' => $validated['description'],
                'terms_conditions' => $validated['terms_conditions'],
                'pickup_location' => $validated['pickup_location'],
                'instructions' => $validated['instructions'],
                'location_map' => $validated['location_map'],
                'phone_number' => $validated['phone_number'],
                'additional_order_price' => $request->additional_order_price,
                'locations' => json_encode($validated['locations'])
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
                        'actual_price' => $levelActualPrice,
                        'discount_type' => $levelDiscountType,
                        'discount' => $levelDiscount,
                        'offer_price' => $levelOfferPrice,
                        'total_slots' => $levelData['total_slots'],
                        'is_active' => $levelData['is_active'],
                        'offer_text' => $levelData['offer_text'] ?? null,
                        'price_range' => $levelData['price_range'] ?? null
                    ]);
                    $updatedLevelIds[] = $level->id;
                } else {
                    $level = $flashsale->levels()->create([
                        'name' => $levelData['name'],
                        'level_order' => $levelData['level_order'],
                        'actual_price' => $levelActualPrice,
                        'discount_type' => $levelDiscountType,
                        'discount' => $levelDiscount,
                        'offer_price' => $levelOfferPrice,
                        'total_slots' => $levelData['total_slots'],
                        'available_slots' => $levelData['total_slots'],
                        'is_active' => $levelData['is_active'],
                        'offer_text' => $levelData['offer_text'] ?? null,
                        'price_range' => $levelData['price_range'] ?? null
                    ]);
                    $updatedLevelIds[] = $level->id;
                }
            }

            $levelsToDelete = array_diff($existingLevelIds, $updatedLevelIds);
            if (!empty($levelsToDelete)) {
                $flashsale->levels()->whereIn('id', $levelsToDelete)->delete();
            }

            DB::commit();

            return redirect()->route('admin.flashsales.index')
                ->with('success', 'Flash sale updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error updating flash sale: ' . $e->getMessage())
                ->withInput();
        }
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

    public function destroy(FlashSale $flashsale)
    {        
        FlashSaleLevel::where('flash_sale_id', $flashsale->id)->delete();
        if ($flashsale->offer_banner) {
            ImageUploadService::delete($flashsale->offer_banner);
        }
        $flashsale->delete();
        return redirect()->route('admin.flashsales.index')->with('success', 'Flashsale deleted.');
    }

    public function bulkUpdate(Request $request)
    {
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:flash_sales,id',
                'company_id' => 'nullable|exists:companies,id',
                'end_date' => 'nullable|date|after:today'
            ]);
            
            $ids = $request->ids;
            $companyId = $request->company_id;
            $endDate = $request->end_date;
            
            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No items selected for update.'
                ], 400);
            }
            
            $updated = 0;
            $flashSales = FlashSale::whereIn('id', $ids)->get();
            
            DB::beginTransaction();
            
            try {
                foreach ($flashSales as $flashSale) {
                    if ($companyId) {
                        $flashSale->user_id = $companyId;
                    }
                    if ($endDate) {
                        $newEndDate = Carbon::parse($endDate);
                        if ($newEndDate->lte($flashSale->start_date)) {
                            throw new \Exception("End date must be after start date for FlashSale ID: {$flashSale->id}");
                        }
                        $flashSale->end_date = $newEndDate;
                    }
                    $flashSale->save();
                    $updated++;
                }
                
                DB::commit();
                
                $companyName = null;
                if ($companyId) {
                    $company = Company::find($companyId);
                    $companyName = $company ? $company->company_name : null;
                }
                
                $formattedEndDate = null;
                if ($endDate) {
                    $formattedEndDate = Carbon::parse($endDate)->format('M d, Y');
                }
                
                return response()->json([
                    'success' => true,
                    'updated_count' => $updated,
                    'company_name' => $companyName,
                    'new_end_date_formatted' => $formattedEndDate,
                    'message' => "Successfully updated {$updated} item(s)."
                ]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bulkUpdateCompany(Request $request)
    {
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:flash_sales,id',
                'company_id' => 'required|exists:companies,id'
            ]);
            
            $ids = $request->ids;
            $companyId = $request->company_id;
            
            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No items selected for update.'
                ], 400);
            }
            
            $updated = 0;
            $flashSales = FlashSale::whereIn('id', $ids)->get();
            
            DB::beginTransaction();
            
            try {
                foreach ($flashSales as $flashSale) {
                    $flashSale->user_id = $companyId;
                    $flashSale->save();
                    $updated++;
                }
                
                DB::commit();
                
                $company = Company::find($companyId);
                $companyName = $company ? $company->company_name : 'N/A';
                
                return response()->json([
                    'success' => true,
                    'updated_count' => $updated,
                    'company_name' => $companyName,
                    'message' => "Successfully updated company for {$updated} item(s)."
                ]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update company: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bulkExtendEndDate(Request $request)
    {
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:flash_sales,id',
                'days' => 'required|integer|min:1|max:365'
            ]);
            
            $ids = $request->ids;
            $daysToAdd = $request->days;
            
            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No items selected for update.'
                ], 400);
            }
            
            $updated = 0;
            $results = [];
            $flashSales = FlashSale::whereIn('id', $ids)->get();
            
            DB::beginTransaction();
            
            try {
                foreach ($flashSales as $flashSale) {
                    $newEndDate = Carbon::parse($flashSale->end_date)->addDays($daysToAdd);
                    $flashSale->end_date = $newEndDate;
                    $flashSale->save();
                    $updated++;
                    
                    $results[] = [
                        'id' => $flashSale->id,
                        'new_end_date' => $newEndDate->format('Y-m-d'),
                        'formatted_end_date' => $newEndDate->format('M d, Y')
                    ];
                }
                
                DB::commit();
                
                return response()->json([
                    'success' => true,
                    'updated_count' => $updated,
                    'results' => $results,
                    'message' => "Successfully extended end date by {$daysToAdd} days for {$updated} item(s)."
                ]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to extend end dates: ' . $e->getMessage()
            ], 500);
        }
    }
}