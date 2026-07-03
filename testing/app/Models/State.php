<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;

class State extends Model
{
    use HasFactory, SoftDeletes, UuidGenerator;

    protected $uuid = 'state_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'country_id',
        'state_name',
        'code_alpha_2',
        'capital',
        'dealer_id'
    ];

    protected $hidden = [
        'country_id','updated_at','deleted_at'
    ];

    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date(DISPLAY_DATETIME_FORMAT, strtotime($value)) : null,
        );
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public static function dropdown($countryId = null)
    {
        return self::where('status', ITEM_STATUS_ACTIVE)
        ->when($countryId, function($query) use($countryId) {
            return $query->where('country_id', $countryId);
        })->orderBy('state_name')->pluck('state_name', 'id');
    }
}
