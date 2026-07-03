<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    protected $fillable = [
        'group_id',
        'company_id'
    ];

    // ─── Relations ────────────────────────────────────────────
    public function group()
    {
        return $this->belongsTo(Groups::class, 'group_id'); // Explicitly specifying foreign key
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
