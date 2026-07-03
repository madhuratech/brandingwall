<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'location', 'offer_price', 'actual_price', 
        'discount', 'discount_type', 'scheduler_type', 
        'start_date', 'end_date', 'is_active','offer_banner','company_id'
    ];

    protected $dates = ['start_date', 'end_date'];

    public function levels()
    {
        return $this->hasMany(FlashSaleLevel::class)->orderBy('level_order');
    }

    public function bookings()
    {
        return $this->hasMany(FlashSaleBooking::class);
    }

    public function resetLogs()
    {
        return $this->hasMany(FlashSaleResetLog::class);
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}