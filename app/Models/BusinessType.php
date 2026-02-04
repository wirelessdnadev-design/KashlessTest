<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessType extends Model
{
    /** @use HasFactory<\Database\Factories\BusinessTypeFactory> */
    use HasFactory, HasUlids, HasAudit;
    protected $casts = [
        'is_active' => 'boolean',
    ];
    protected $fillable=[
        'code',
        'name',
        'is_active',
        'created_by',
        'updated_by'
    ];
    public function business_Units(){
        return $this->hasMany(BusinessUnit::class);
    }
    public function created_by(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by');
    }
}
