<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductInventory extends Model
{
    /** @use HasFactory<\Database\Factories\ProductInventoryFactory> */
    use HasFactory;
    use HasUlids;

    protected $fillable = ['code','product_id','concession_id','quantity_available','created_by','updated_by', 'is_active' ];

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function concession(){
        return $this->belongsTo(Concession::class);
    }

    public function created_by(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by');
    }



}
