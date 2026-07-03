<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KslRegistration extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'location', 'category'
    ];

 
    
}
