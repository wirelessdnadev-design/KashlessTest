<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceSaleItem extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceSaleItemFactory> */
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'sale_id',
        'service_id',
        'quantity',
        'unit_price',
        'line_subtotal',
        'line_tax',
        'line_total'
    ];

    public function sale(){
        return $this->belongsTo(ServiceSale::class);
    }
    public function service(){
        return $this->belongsTo(Service::class);
    }
}
