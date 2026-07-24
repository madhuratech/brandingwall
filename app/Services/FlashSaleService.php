<?php
namespace App\Services;
use Str;
use App\Models\FlashSale;
use App\Models\FlashSaleLevel;
use App\Models\FlashSaleBooking;
use App\Models\User;
use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FlashSaleService
{
    public function bookSlot(FlashSale $flashSale, int $levelId, array $bookingData, $user)
    {      
        return DB::transaction(function () use ($flashSale, $levelId, $bookingData, $user) {
            // Verify flash sale is active
            $this->validateFlashSale($flashSale);
            
            // Get the level
            $level = FlashSaleLevel::where('flash_sale_id', $flashSale->id)
                ->where('id', $levelId)
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();
                
            // Check if this level is available for booking
            $this->validateLevelAvailability($flashSale, $level);
            
            // Calculate total quantity (main + additional)
            $totalQuantity = $bookingData['quantity'] + ($bookingData['additional_quantity'] ?? 0);
            
            // Check available slots
            if ($level->available_slots < $totalQuantity) {
                throw new \Exception('Not enough slots available in this level');
            }
            
            // Check for existing booking by same user for same flash sale and level today
            $validation = $this->validateDuplicateBooking($flashSale, $levelId, $user);
           
            $points = 0;
            if($validation){
                // Calculate total amount
                $unitPrice = $level->discount_type === 'no_price' ? 0 : $level->offer_price;
                $additionalPrice = $level->discount_type === 'no_price' ? 0 : ($flashSale->additional_order_price ?? 0);
                $totalAmount = ($unitPrice * $bookingData['quantity']) + 
                               ($additionalPrice * ($bookingData['additional_quantity'] ?? 0));
               
                $points = 0;
                $discountType = strtolower($level->discount_type ?? '');
                if ($discountType === 'percentage' || $discountType === 'fixed') {
                    $points = (int) ($level->offer_price ?? 0);
                } else if ($discountType === 'combo') {
                    $points = (int) ($level->actual_price ?? 0);
                } else if ($discountType === 'no_price') {
                    $priceRange = $level->price_range ?? '';
                    $cleaned = str_replace([',', '₹', '$', '£', '€'], '', $priceRange);
                    preg_match_all('/\d+/', $cleaned, $matches);
                    if (!empty($matches[0])) {
                        $numbers = array_map('intval', $matches[0]);
                        $points = min($numbers);
                    } else {
                        $points = 0;
                    }
                }               
                // Lookup real brand user_id
                $ownerId = $flashSale->user_id;
                $company = Company::find($ownerId);
                $realUserId = $company ? $company->user_id : $ownerId;

                // Create booking
                $booking = FlashSaleBooking::create([
                    'flash_sale_id' => $flashSale->id,
                    'flash_sale_level_id' => $levelId,
                    'quantity' => $bookingData['quantity'],
                    'additional_quantity' => $bookingData['additional_quantity'] ?? 0,
                    'total_amount' => $totalAmount,
                    'booking_reference' => $this->generateBookingReference(),
                    'status' => 'pending',
                    'booking_date' => Carbon::now(),
                    'customer_name' => $user->name ?? $bookingData['name'],
                    'email' => $user->email ?? $bookingData['email'],
                    'phone' => $user->phone ?? $bookingData['phone'],
                    'points' =>$points,
                    'company_user_id'=>$realUserId
                ]);
               
                // Update available slots
                $level->decrement('available_slots', $totalQuantity);
                
                return $booking;
            } else {
                return false;
            }
        });
    }
    
    protected function validateFlashSale(FlashSale $flashSale)
    {
        $now = Carbon::now();
        $startTime = Carbon::parse($flashSale->offer_start_time);
        $endTime = Carbon::parse($flashSale->offer_end_time);
        
        if (!$flashSale->is_active || 
            $now < $flashSale->start_date || 
            $now > $flashSale->end_date ||
            !$now->between($startTime, $endTime)) {
            throw new \Exception('Flash sale is not active at this time');
        }
    }
    
    protected function validateLevelAvailability(FlashSale $flashSale, FlashSaleLevel $level)
    {
        // If this is the first level, it's always available
        if ($level->level_order === 1) {
            return true;
        }
        
        // Check if all previous levels are sold out
        $previousLevelsAvailable = FlashSaleLevel::where('flash_sale_id', $flashSale->id)
            ->where('is_active', true)
            ->where('level_order', '<', $level->level_order)
            ->where('available_slots', '>', 0)
            ->exists();
            
        if ($previousLevelsAvailable) {
            throw new \Exception('Previous levels must be completed before booking this level');
        }
        
        return true;
    }
    
    protected function validateDuplicateBooking(FlashSale $flashSale, int $levelId, $user)
    {
        $existingBooking = FlashSaleBooking::where('phone', $user->phone ?? $user['phone'])
            ->where('flash_sale_id', $flashSale->id)
            ->where('flash_sale_level_id', $levelId)
            ->whereDate('booking_date', Carbon::today())
            ->exists();
            
        if ($existingBooking) {
            return false;
        }
        
        return true;
    }
    
    protected function generateBookingReference()
    {
        return 'FLS-' . Carbon::now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }
}