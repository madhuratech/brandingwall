<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FlashSaleResetLog extends Model
{
    use HasFactory;

    protected $fillable = ['flash_sale_id', 'reset_date'];

    protected $dates = ['reset_date'];

    public function flashSale()
    {
        return $this->belongsTo(FlashSale::class);
    }
}