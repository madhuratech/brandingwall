<?php
namespace App\Services;
use Str;
use App\Models\FlashSale;
use App\Models\FlashSaleLevel;
use App\Models\FlashSaleBooking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FlashSaleService
{
    public function bookSlot( FlashSale $flashSale, int $levelId, int $quantity)
    {
        return DB::transaction(function () use ( $flashSale, $levelId, $quantity) {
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
            
            // Check available slots
            if ($level->available_slots < $quantity) {
                throw new \Exception('Not enough slots available in this level');
            }
            
            // Create booking
            $booking = FlashSaleBooking::create([
                // 'user_id' => $user->id,
                'flash_sale_id' => $flashSale->id,
                'flash_sale_level_id' => $level->id,
                'quantity' => $quantity,
                'total_amount' => $quantity * $level->price,
                'booking_reference' => $this->generateBookingReference(),
                'status' => 'confirmed',
                'booking_date' => Carbon::now(),
                // 'guest_info' => $user->is_guest ? [
                //     'name' => $user->name,
                //     'email' => $user->email,
                //     'phone' => $user->phone
                // ] : null
            ]);
            
            // Update available slots
            $level->decrement('available_slots', $quantity);
            
            return $booking;
        });
    }
    
    protected function validateFlashSale(FlashSale $flashSale)
    {
        if (!$flashSale->is_active || 
            Carbon::now() < $flashSale->start_date || 
            Carbon::now() > $flashSale->end_date) {
            throw new \Exception('Flash sale is not active');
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
    
    protected function generateBookingReference()
    {
        return 'FLS-' . Str::upper(Str::random(8));
    }
}