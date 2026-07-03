<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;

class Variants extends Model
{
    use HasFactory, SoftDeletes;

    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'options'
    ];    

   
}
