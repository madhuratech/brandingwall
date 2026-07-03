<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FlashSaleBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'flash_sale_id', 'flash_sale_level_id',
        'quantity', 'total_amount', 'booking_reference', 
        'status', 'booking_date'
    ];

    protected $dates = ['booking_date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function flashSale()
    {
        return $this->belongsTo(FlashSale::class);
    }

    public function level()
    {
        return $this->belongsTo(FlashSaleLevel::class, 'flash_sale_level_id');
    }
}