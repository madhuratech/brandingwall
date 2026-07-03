<?php
namespace App\Console\Commands;

use App\Models\FlashSale;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
class ResetFlashSaleSlots extends Command
{
    protected $signature = 'flashsale:reset-slots';
    protected $description = 'Reset flash sale slots based on their scheduler type';

    public function handle()
    {
        $today = Carbon::today();
        
        $flashSales = FlashSale::with('levels')
            ->where('is_active', true)
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->get();
            //  \Log::error('count:'.count($flashSales));
        foreach ($flashSales as $flashSale) {
            $shouldReset = false;
            
            switch ($flashSale->scheduler_type) {
                case 'daily':
                    $shouldReset = true;
                    break;
                    
                case 'weekly':
                    $shouldReset = $today->isSameDay($flashSale->start_date) || 
                                  $today->dayOfWeek == $flashSale->start_date->dayOfWeek;
                    break;
                    
                case 'monthly':
                    $shouldReset = $today->isSameDay($flashSale->start_date) || 
                                  $today->day == $flashSale->start_date->day;
                    break;
            }
            
            if ($shouldReset) {
                $this->resetSlots($flashSale);
                $this->info("Reset slots for flash sale: {$flashSale->title}");
            }
        }
    }
    
    protected function resetSlots(FlashSale $flashSale)
    {
        foreach ($flashSale->levels as $level) {
            $level->update(['available_slots' => $level->total_slots]);
        }
    }
}