<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory, SoftDeletes, UuidGenerator;

    protected $uuid = 'article_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'article_title',
        'url_slug',
        'content',
        'article_type',
        'navigation_link',
        'tags',
        'keywords',
        'article_format',
        'created_date',
        'status',
        'is_live'
    ];    

    protected $hidden = [
        'id','updated_at','deleted_at'
    ];
    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date(DISPLAY_DATETIME_FORMAT, strtotime($value)) : null,
        );
    }

    protected function createdDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date(DISPLAY_DATETIME_FORMAT, strtotime($value)) : null,
        );
    }

    public function setArticleTitleAttribute($value)
    {
        $this->attributes['article_title'] = $value;

        $slugValue = Str::slug($value);
        if (static::where('url_slug',$slugValue)->exists()) {

            $slugValue = $this->incrementSlug($slugValue);
        }
        $this->attributes['url_slug'] = $slugValue;
    }

    public function incrementSlug($slug) {
        $original = $slug;
        $count = 2;
        while (static::where('url_slug', $slug)->exists()) {
    
            $slug = "{$original}-" . $count++;
        }
        return $slug;    
    }

    public function user() 
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function company() 
    {
        return $this->hasOne(Company::class, 'id', 'company_id');
    }

    public function media() 
    {
        return $this->hasMany(ArticleMedia::class, 'article_id', 'id');
    }
}
