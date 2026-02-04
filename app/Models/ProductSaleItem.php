<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSaleItem extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSaleItemFactory> */
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'unit_price',
        'line_subtotal',
        'line_tax',
        'line_total',
    ];
    public function sale(){
        return $this->belongsTo(ProductSale::class);
    }
    public function product(){
        return $this->belongsTo(Product::class);
    }
}
