<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceSale extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceSaleFactory> */
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'code',
        'number_sale',
        'business_unit_id',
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

    protected $casts = [
        'occurred_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function business_unit(){
        return $this->belongsTo(BusinessUnit::class);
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
    public function items()
    {
        return $this->hasMany(ServiceSaleItem::class, 'sale_id');
    }
}
