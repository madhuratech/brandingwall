<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;

class ArticleMedia extends Model
{
    use HasFactory, SoftDeletes, UuidGenerator;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'article_medias';

    protected $uuid = 'article_media_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'article_id',
        'media_type',
        'media_path',
        'status',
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

    public function getMediaUrlAttribute()
    {
        return \App\Services\ImageUploadService::resolveUrl($this->media_path, 'assets/user/media/user-placeholder.png');
    }
}
