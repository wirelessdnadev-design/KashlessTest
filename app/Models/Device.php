<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    /** @use HasFactory<\Database\Factories\DeviceFactory> */
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'device_id',
        'label',
        'last_seen_at',
        'is_active',
        'created_by',
        'updated_by'
    ];

    public function created_by(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updated_by(){
        return $this->belongsTo(User::class, 'updated_by');
    }
}
