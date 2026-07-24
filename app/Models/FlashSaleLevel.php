<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FlashSaleLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'flash_sale_id', 'name', 'level_order', 
        'actual_price','offer_price','discount','discount_type', 'total_slots', 'available_slots', 'is_active',
        'offer_text', 'price_range'
    ];

    public function flashSale()
    {
        return $this->belongsTo(FlashSale::class);
    }

    public function bookings()
    {
        return $this->hasMany(FlashSaleBooking::class);
    }
}