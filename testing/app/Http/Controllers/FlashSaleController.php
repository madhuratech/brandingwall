<?php
namespace App\Http\Controllers;

use App\Models\FlashSale;
use App\Models\FlashSaleBooking;
use App\Services\FlashSaleService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        
        return view('user.flashsales.index', compact('flashSales'));
    }
    
    // Show flash sale details
    public function show(FlashSale $flashsale)
    {
        $flashsale->load(['levels' => function($query) {
            $query->where('is_active', true)->orderBy('level_order');
        }]);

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
        $end_timestamp= $flashsale->end_date->timestamp;
        return view('user.flashsales.show', compact('flashsale', 'thisLevelAvailable','end_timestamp'));
    }
    
    // Handle booking
    public function book(Request $request, FlashSale $flashsale)
    {
       
        $request->validate([
            'level_id' => 'required|exists:flash_sale_levels,id,flash_sale_id,'.$flashsale->id,
            'quantity' => 'required|integer|min:1',
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'phone' => 'sometimes|required|string|max:20',
            //'password' => 'sometimes|required|string|min:8|confirmed'
        ]);
        
        try {
            // $user = auth()->user();
            
            // // Handle guest booking
            // if (!$user) {
            //     // Check if user exists by email
            //     $user = User::where('email', $request->email)->first();
                
            //     if (!$user && $request->create_account) {
            //         // Register new user
            //         $user = User::create([
            //             'name' => $request->name,
            //             'email' => $request->email,
            //             'phone' => $request->phone,
            //             'password' => Hash::make($request->password)
            //         ]);
                    
            //         // Log in the new user
            //         Auth::login($user);
            //     } elseif (!$user) {
            //         // Create temporary guest user record
            //         $user = User::create([
            //             'name' => $request->name,
            //             'email' => $request->email,
            //             'phone' => $request->phone,
            //             'password' => Hash::make(Str::random(16)),
            //             'is_guest' => true
            //         ]);
            //     }
            // }
            //dd($flashsale,$request->level_id,$request->quantity);
            $booking = $this->flashSaleService->bookSlot(
              
                $flashsale,
                $request->level_id,
                $request->quantity
            );
            
            return redirect()->route('user.flashsales.show', $flashsale)
                ->with('success', 'Booking successful! Reference: ' . $booking->booking_reference);
                
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}