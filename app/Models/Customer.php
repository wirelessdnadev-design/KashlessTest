<?php

namespace App\Models;

use App\Traits\FiltersByComplex;
use App\Traits\HasAudit;
use App\Traits\HasScope;
use App\Traits\HasSportsCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasUlids, HasAudit, HasScope, HasSportsCategory, FiltersByComplex;

    protected $fillable = [
        'code',
        'full_name',
        'email',
        'phone',
        'address',
        'business_unit_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'id' => 'string',
        'business_unit_id' => 'string',
    ];

    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function kids()
    {
        return $this->hasMany(Kid::class, 'customer_id');
    }

    public function tournaments(): hasMany
    {
        return $this->hasMany(Tournament::class, 'customer_id');
    }

    public function fieldRentals(): hasMany
    {
        return $this->hasMany(FieldRental::class, 'customer_id');
    }
}

