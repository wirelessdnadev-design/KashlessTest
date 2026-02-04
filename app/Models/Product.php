<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasProductScope;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    use HasUlids;
    use HasProductScope;
    use HasAudit;

    protected $fillable = ['code','sku','upc','name','slug','description','image_url', 'cost','sale_price', 'category_id','concession_id', 'is_active','updated_by','created_by' ];

    public function category(){
        return $this->belongsTo(ProductCategory::class);
    }

    public function concession(){
        return $this->belongsTo(Concession::class);
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by');
    }
}

