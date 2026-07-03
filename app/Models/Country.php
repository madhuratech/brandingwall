<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model
{
    use HasFactory, SoftDeletes, UuidGenerator;

    protected $uuid = 'country_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'country_name',
        'code_alpha_2',
        'code_alpha_3',
        'phone_code',
        'capital',
        'currency',
        'currency_symbol',
        'continent',
        'continent_code',
        'dealer_id'
    ];    

    protected $hidden = [
        'id','updated_at','deleted_at'
    ];

    public function states()
    {
        return $this->hasMany(State::class);
    }

    public function dealer()
    {
        return $this->hasOne(Dealer::class);
    }

    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date(DISPLAY_DATETIME_FORMAT, strtotime($value)) : null,
        );
    }

    public static function dropdown()
    {
        return self::where('status', ITEM_STATUS_ACTIVE)->orderBy('country_name')->pluck('country_name', 'id');
    }
}
