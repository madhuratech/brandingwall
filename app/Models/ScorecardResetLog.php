<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ScorecardResetLog extends Model
{
    use HasFactory;

    protected $fillable = ['admin_name', 'action', 'reset_date'];

    protected $dates = ['reset_date'];
}