<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    /** @use HasFactory<\Database\Factories\DiscountFactory> */
    use HasFactory;
    use HasUlids;
    protected $fillable = [
        'business_id',
        'concession_id',
        'code',
        'name',
        'slug',
        'amount',
        'percentage',
        'valid_from',
        'valid_to',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function business(){
        return $this->belongsTo(BusinessUnit::class);
    }
    public function concession(){
        return $this->belongsTo(ConcessionType::class);
    }
    public function created_by(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by');
    }
}
