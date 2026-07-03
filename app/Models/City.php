<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class City extends Model
{
    use HasFactory, SoftDeletes, UuidGenerator;

    protected $uuid = 'city_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'country_id',
        'state_id',
        'city_name',
        'coordinate',
        'dealer_id',
        'status',
    ];

    protected $hidden = [
        'country_id','state_id','updated_at','deleted_at'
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


    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public static function dropdown($countryId = null, $stateId = null)
    {
        return self::where('status', ITEM_STATUS_ACTIVE)
        ->when($stateId, function($query) use($stateId) {
            return $query->where('state_id', $stateId);
        })
        ->when($countryId, function($query) use($countryId) {
            return $query->where('country_id', $countryId);
        })
        ->orderBy('city_name')->pluck('city_name', 'id');
    }
}
