<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSale extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSaleFactory> */
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'code',
        'number_sale',
        'consession_id',
        'seller_id',
        'device_id',
        'quantity_sold',
        'price',
        'subtotal',
        'tax',
        'total',
        'tip',
        'discount_id',
        'discount_type',
        'discount_amount',
        'discount_percent',
        'tax_rate_snapshot',
        'occurred_at'
    ];

    public function concession(){
        return $this->belongsTo(Concession::class);
    }
    public function seller(){
        return $this->belongsTo(User::class);
    }
    public function device(){
        return $this->belongsTo(Device::class);
    }
    public function discount(){
        return $this->belongsTo(Discount::class);
    }
}
