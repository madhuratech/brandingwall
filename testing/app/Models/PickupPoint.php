<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;

class PickupPoint extends Model
{
    use HasFactory, SoftDeletes, UuidGenerator;

    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'pickup_points';
    protected $fillable = [
        'picup_area',
        'pickup_address'
    ];    

   
}
