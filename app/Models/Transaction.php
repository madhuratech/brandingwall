<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes, UuidGenerator;

    protected $uuid = 'transaction_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'package_id',
        'amount_paid',
        'package_name',
        'validity_days',
        'post_count',
        'reference_id',
        'from_id',
        'transaction_file',
        'transaction_datetime',
        'paid_datetime',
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
    protected function transactionDatetime(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date(DISPLAY_DATETIME_FORMAT, strtotime($value)) : null,
        );
    }

    public function getTransactionFileUrlAttribute()
    {
        return \App\Services\ImageUploadService::resolveUrl($this->transaction_file, 'assets/user/media/user-placeholder.png');
    }
}
