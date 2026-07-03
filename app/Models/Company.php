<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes, UuidGenerator;

    protected $uuid = 'company_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'company_name',
        'title',
        'business_type',
        'company_logo',
        'description',
        'keywords',
        'registration_certificate',
        'email',
        'phone_number',
        'alternate_phone_number',
        'gst_pan',
        'starts_at',
        'country_id',
        'state_id',
        'city_id',
        'address_line_1',
        'address_line_2',
        'pincode',        
        'youtube_link',
        'facebook_link',
        'twitter_link',
        'linkedin_link',
        'whatsapp_link',
        'instagram_link',
        'website',
        'steps_completed',
        'status',
    ];

    public function flashSales()
    {
        return $this->hasMany(FlashSale::class, 'user_id', 'user_id');
       
    }
    
    // If you need user relationship
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function country()
    {
        return $this->hasOne(Country::class, 'id', 'country_id');
    }

    public function state()
    {
        return $this->hasOne(State::class, 'id', 'state_id');
    }

    public function city()
    {
        return $this->hasOne(City::class, 'id', 'city_id');
    }

    public static function dropdown($countryId = null)
    {
        return self::where('status', ITEM_STATUS_ACTIVE)
        ->when($countryId, function($query) use($countryId) {
            return $query->where('company_id', $countryId);
        })->orderBy('company_name')->pluck('company_name', 'id');
    }

    public static function dropdownuserId($countryId = null)
    {
        return self::where('status', ITEM_STATUS_ACTIVE)
        ->when($countryId, function($query) use($countryId) {
            return $query->where('company_id', $countryId);
        })->orderBy('company_name')->pluck('company_name', 'user_id');
    }
  

    public function members()
    {
        return $this->hasMany(Member::class, 'company_id');
    }

    public function getLogoUrlAttribute()
    {
        if (!$this->company_logo) return asset('assets/user/media/user-placeholder.png');
        $path = str_starts_with($this->company_logo, 'public/')
            ? substr($this->company_logo, 7)
            : $this->company_logo;
        return asset($path);
    }

    public function getCoverImgUrlAttribute()
    {
        if (!$this->cover_img) return asset('assets/user/media/cover-placeholder.png');
        $path = str_starts_with($this->cover_img, 'public/')
            ? substr($this->cover_img, 7)
            : $this->cover_img;
        return asset($path);
    }
}
