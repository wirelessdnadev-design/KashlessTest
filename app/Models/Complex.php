<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Complex extends Model
{
    /** @use HasFactory<\Database\Factories\ComplexFactory> */
    use HasFactory;
    use HasUlids;
    use HasAudit;
    use HasScope;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable=[
        'code',
        'name',
        'slug',
        'address',
        'phone',
        'email',
        'logo_url',
        'tax',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function businessUnits(){
        return $this->hasMany(BusinessUnit::class);
    }
    public function concessions(){
        return $this->hasMany(Concession::class);
    }
    public function created_by(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function userProfile()
    {
        return $this->hasMany(UserProfile::class);
    }
}
