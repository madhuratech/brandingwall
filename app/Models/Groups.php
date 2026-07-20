<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Groups extends Model
{
    
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'address_line_1',
        'area',
        'pincode',
        'category',
        'status',
        'group_logo'
    ];
    public function members()
    {
        return $this->hasMany(Member::class, 'group_id'); // Explicit foreign key
    }
   public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function getLogoUrlAttribute()
    {
        return \App\Services\ImageUploadService::resolveUrl($this->group_logo, 'assets/user/media/user-placeholder.png');
    }
}
