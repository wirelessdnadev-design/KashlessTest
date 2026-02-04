<?php

namespace App\Models;

use App\Traits\HasConcessionScope;
use App\Traits\HasAudit;
use App\Traits\HasScope;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FiltersByComplex;

class Concession extends Model
{
    /** @use HasFactory<\Database\Factories\ConcessionFactory> */
    use HasFactory, HasUlids, HasAudit, HasScope;
    use HasScope;
    use FiltersByComplex;
    use HasConcessionScope;
    protected $fillable = [
        'complex_id',
        'concession_type_id',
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
    public function concessionType(){
        return $this->belongsTo(ConcessionType::class);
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
