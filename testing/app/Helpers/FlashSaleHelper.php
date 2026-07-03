<?php

namespace App\Helpers;

class FlashSaleHelper
{
    public static function isLevelAvailable($flashsale, $level)
    {
        // If this is the first level, it's always available
        if ($level->level_order === 1) {
            return true;
        }
        
        // Check if all previous levels are sold out
        $previousLevels = $flashsale->levels
            ->where('level_order', '<', $level->level_order)
            ->where('is_active', true);
            
        foreach ($previousLevels as $prevLevel) {
            if ($prevLevel->available_slots > 0) {
                return false;
            }
        }
        
        return true;
    }
}