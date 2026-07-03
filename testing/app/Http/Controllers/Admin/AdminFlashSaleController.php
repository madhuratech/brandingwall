<?php
namespace App\Http\Controllers\Admin;
use DB;
use Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\{
    FlashSale,
    FlashSaleLevel,
    Company
};


class AdminFlashSaleController extends Controller
{
    // Display all flash sales
    public function index()
    {
        $flashSales = FlashSale::with(['levels', 'company'])->latest()->paginate(10);
        return view('admin.flashsales.index', compact('flashSales'));
    }

    // Show create form
    public function create()
    {
        $companyList = Company::dropdown();
       
        return view('admin.flashsales.create',compact('companyList'));
    }

    // Store new flash sale
   public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'offer_price' => 'required|numeric|min:0',
            'actual_price' => 'required|numeric|min:0|gt:offer_price',
            'discount' => 'required|numeric|min:0|max:100',
            'discount_type' => 'required|in:percentage,fixed',
            'scheduler_type' => 'required|in:daily,weekly,monthly',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
            'levels' => 'required|array|min:1',
            'levels.*.name' => 'required|string|max:255',
            'levels.*.level_order' => 'required|integer|min:1',
            'levels.*.price' => 'required|numeric|min:0',
            'levels.*.total_slots' => 'required|integer|min:1',
            'levels.*.is_active' => 'boolean',
            'offer_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('offer_banner')) {
            $directory = public_path('flashsale_banners');
            $filename = uniqid() . '.' . $request->file('offer_banner')->getClientOriginalExtension();
             $request->file('offer_banner')->move($directory, $filename);
             $validated['offer_banner'] = 'public/flashsale_banners/' . $filename;
        }
        DB::transaction(function () use ($validated) {
            $flashSale = FlashSale::create([
                'title' => $validated['title'],
                'location' => $validated['location'],
                'offer_price' => $validated['offer_price'],
                'actual_price' => $validated['actual_price'],
                'discount' => $validated['discount'],
                'discount_type' => $validated['discount_type'],
                'scheduler_type' => $validated['scheduler_type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $validated['is_active'] ?? false,
                'offer_banner'=>$validated['offer_banner'],
                'company_id'=>$validated['company_id']
            ]);

            foreach ($validated['levels'] as $levelData) {
                $flashSale->levels()->create([
                    'name' => $levelData['name'],
                    'level_order' => $levelData['level_order'],
                    'price' => $levelData['price'],
                    'total_slots' => $levelData['total_slots'],
                    'available_slots' => $levelData['total_slots'], // Initialize available slots
                    'is_active' => $levelData['is_active'] ?? true,
                    
                ]);
            }
        });

        return redirect()->route('admin.flashsales.index')->with('success', 'Flash sale created successfully!');
    }

    // Show edit form
    public function edit(FlashSale $flashsale)
    {
         $companyList = Company::dropdown();
        return view('admin.flashsales.edit', compact('flashsale','companyList'));
    }

    // Update flash sale
  public function update(Request $request, FlashSale $flashsale)
    {
       
        try {
            $validated = $request->validate([
                    'company_id' => 'required|string|max:255',
                    'title' => 'required|string|max:255',
                    'location' => 'required|string|max:255',
                    'offer_price' => 'required|numeric|min:0',
                    'actual_price' => 'required|numeric|min:0|gt:offer_price',
                    'discount' => 'required|numeric|min:0|max:100',
                    'discount_type' => 'required|in:percentage,fixed',
                    'scheduler_type' => 'required|in:daily,weekly,monthly',
                    'start_date' => 'required|date',
                    'end_date' => 'required|date|after:start_date',
                    'is_active' => 'boolean',
                    'levels' => 'required|array|min:1',
                    'levels.*.name' => 'required|string|max:255',
                    'levels.*.level_order' => 'required|integer|min:1',
                    'levels.*.price' => 'required|numeric|min:0',
                    'levels.*.total_slots' => 'required|integer|min:1',
                    'levels.*.is_active' => 'boolean',
                    'offer_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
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
                'location' => $validated['location'],
                'offer_price' => $validated['offer_price'],
                'actual_price' => $validated['actual_price'],
                'discount' => $validated['discount'],
                'discount_type' => $validated['discount_type'],
                'scheduler_type' => $validated['scheduler_type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $validated['is_active'] ?? false,
                'offer_banner'=>$validated['offer_banner'],
                'company_id'=>$validated['company_id']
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

            return redirect()->route('admin.flashsales.index')
                ->with('success', 'Flash sale updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
           
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'An error occurred: ' . $e->getMessage())
                ->withInput();
        }
    }
    // Delete flash sale
    public function destroy(FlashSale $flashsale)
    {
        $flashsale->delete();
        return redirect()->route('admin.flashsales.index')->with('success', 'Flash sale deleted successfully!');
    }

    // Add level to flash sale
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

    // Delete level
    public function destroyLevel(FlashSaleLevel $level)
    {
        $level->delete();
        return back()->with('success', 'Level deleted successfully!');
    }
}