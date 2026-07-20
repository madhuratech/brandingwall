<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evoucher extends Model
{
    
    //protected $uuid = 'flash_sale_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
       'evoucher_value',
        'company_id',
        'instruction_for_use',
        'title',
        'description',
        'keywords',
        'expiry_date',
        'status',
        'start_date',
        'end_date',
        'pickup_location'
    ];    

    protected $hidden = [
        'id','updated_at','deleted_at'
    ];


    public function user() 
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function company() 
    {
        return $this->hasOne(Company::class, 'id', 'company_id');
    }

    // public function media() 
    // {
    //     return $this->hasMany(FlashSaleMedia::class, 'flash_sale_id', 'id');
    // }
    
    public function flashSaleZones()
    {
        return $this->hasMany(EvoucherZone::class, 'id');
    }
    
    public function zones()
    {
        return $this->hasManyThrough(
            Zone::class,
            EvoucherZone::class,
            'evoucher_id', // Foreign key on FlashSaleZone table...
            'id',            // Foreign key on Zone table...
            'id',            // Local key on FlashSale table...
            'zone_id'        // Local key on FlashSaleZone table...
        );
    }

    public function getImageUrlAttribute()
    {
        return \App\Services\ImageUploadService::resolveUrl($this->image, 'assets/user/media/user-placeholder.png');
    }
}
