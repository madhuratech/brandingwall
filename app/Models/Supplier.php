<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'company_name',
        'title',
        'comapny_logo',
        'email',
        'phone_number',
        'address_line_1',
        'pincode',       
        'status',
    ];

    public static function dropdown($countryId = null)
    {
        return self::where('status', ITEM_STATUS_ACTIVE)
        ->when($countryId, function($query) use($countryId) {
            return $query->where('user_id', $countryId);
        })->orderBy('company_name')->pluck('company_name','user_id as id');
    }

    public function getLogoUrlAttribute()
    {
        return \App\Services\ImageUploadService::resolveUrl($this->comapny_logo, 'assets/user/media/user-placeholder.png');
    }
}
