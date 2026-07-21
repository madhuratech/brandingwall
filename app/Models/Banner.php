<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title', 'link', 'image', 'type', 'status','locations','display_count','user_id','redirect_url'
    ];

    protected $casts = ['status' => 'boolean'];

    /* Helpers for full URL if stored path is relative */
    public function recordDisplay()
    {
        if (auth()->check() && auth()->id() == $this->user_id) {
            return $this;
        }
        $this->increment('display_count');
        return $this;
    }

    public function getImageUrlAttribute()
    {
        return \App\Services\ImageUploadService::resolveUrl($this->image, 'assets/user/media/user-placeholder.png');
    }
}
