<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Traits\UuidGenerator;
use App\Notifications\User\{
    ResetPasswordNotification,
    VerifyEmailNotification
};

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, UuidGenerator;

    protected $uuid = 'user_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'account_type',
        'name',
        'email',
        'phone_number',
        'password',
        'is_agreed',
        'dob',
        'profile_img',
        'profession',
        'cover_img',
        'country_id',
        'state_id',
        'city_id',
        'address_line_1',
        'address_line_2',
        'pincode',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
    ];

    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date(DISPLAY_DATETIME_FORMAT, strtotime($value)) : null,
        );
    }

    protected function emailVerifiedAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date(DISPLAY_DATETIME_FORMAT, strtotime($value)) : null,
        );
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token, $this->email));
    }

    public function country()
    {
        return $this->hasOne(Country::class, 'id', 'country_id');
    }

    public function state()
    {
        return $this->hasOne(State::class, 'id', 'state_id');
    }


    public function article()
    {
        return $this->hasMany(Article::class,'user_id', 'id');
    }

    public function city()
    {
        return $this->hasOne(City::class, 'id', 'city_id');
    }

    public function company()
    {
        return $this->hasOne(Company::class);
    }

    public function getProfileImgUrlAttribute()
    {
        if (!$this->profile_img) return asset('assets/user/media/user-placeholder.png');
        $path = str_starts_with($this->profile_img, 'public/')
            ? substr($this->profile_img, 7)
            : $this->profile_img;
        return asset($path);
    }

    public function getCoverImgUrlAttribute()
    {
        if (!$this->cover_img) return asset('assets/user/media/cover-placeholder.png');
        $path = str_starts_with($this->cover_img, 'public/')
            ? substr($this->cover_img, 7)
            : $this->cover_img;
        return asset($path);
    }
}
