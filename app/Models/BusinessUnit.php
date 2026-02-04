<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasScope;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FiltersByComplex;

class BusinessUnit extends Model
{
    /** @use HasFactory<\Database\Factories\BusinessUnitFactory> */
    use HasFactory, HasUlids;
    use HasScope;
    use FiltersByComplex;
    use HasAudit;

    protected $fillable=[
        'id',
        'complex_id',
        'business_type_id',
        'code',
        'name',
        'slug',
        'logo_url',
        'store_number',
        'phone',
        'email',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function complex(){
        return $this->belongsTo(Complex::class);
    }
    public function businessType(){
        return $this->belongsTo(BusinessType::class);
    }
    public function created_by(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function discounts(){
        return $this->hasMany(Discount::class);
    }

    public function userProfile()
     {
       return $this->hasMany(UserProfile::class);
     }
}
