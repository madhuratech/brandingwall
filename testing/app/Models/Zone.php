<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\DB;

class Zone extends Model
{
    use HasFactory, SoftDeletes, UuidGenerator;

    protected $uuid = 'zone_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'country_id',
        'state_id',
        'city_id',
        'zone_name',
        'pincode',
        'coordinate',
        'status',
    ];

    protected $hidden = [
        'country_id','state_id','city_id','updated_at','deleted_at'
    ];    


    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date(DISPLAY_DATETIME_FORMAT, strtotime($value)) : null,
        );
    }


    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }


    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public static function dropdown($cityid = null, $stateId = null, $countryId = null)
    {
        $array = self::where('zones.status', ITEM_STATUS_ACTIVE)
        ->join('cities', 'zones.city_id', '=', 'cities.id')
        ->when($cityid, function($query) use($stateId) {
            return $query->where('zones.city_id', $stateId);
        })
        ->when($stateId, function($query) use($stateId) {
            return $query->where('zones.state_id', $stateId);
        })
        ->when($countryId, function($query) use($countryId) {
            return $query->where('zones.country_id', $countryId);
        })
        ->orderBy('zones.zone_name')
        ->select(DB::raw("CONCAT(zone_name, ' - ', cities.city_name) AS zone_name"), 'zones.id')
        ->get()->toArray();
        return array_column($array, 'zone_name', 'id');
    }
    
    public function flashSaleZones()
    {
        return $this->hasMany(FlashSaleZone::class, 'zone_id');
    }

}
