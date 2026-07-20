<?php

namespace App\Models;

use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'scheduler_type', 'additional_order_price', 'terms_conditions', 'pickup_location', 'instructions',
        'offer_start_time', 'offer_end_time', 'location_map', 'phone_number',
        'start_date', 'end_date', 'is_active', 'offer_banner', 'user_id', 'description', 'locations', 'otp', 'offer_id'
    ];
    
    public function getDiscountTypeAttribute()
    {
        return $this->levels->first()?->discount_type ?? 'combo';
    }
    
    protected $casts = [
        'locations' => 'array',
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime'
    ];
    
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
    
    public function getOfferBannerAttribute($value)
    {
        if ($value && str_starts_with($value, 'public/')) {
            return substr($value, 7);
        }
        return $value;
    }

    public function getOfferBannerUrlAttribute()
    {
        return ImageUploadService::resolveUrl($this->offer_banner, 'assets/user/media/user-placeholder.png');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'user_id', 'id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}