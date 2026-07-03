<?php 

namespace App\Traits;

use Illuminate\Support\Str;

trait UuidGenerator
{
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->{$model->uuid} = (string) Str::uuid();
        });

        self::created(function($model){
            // ... code here
        });

        static::updating(function ($model) {
            // bleh bleh
        });

        self::updated(function($model){
            // ... code here
        });

        static::deleting(function ($model) {
            // bluh bluh
        });

        self::deleted(function($model){
            // ... code here
        });                
    }
}
