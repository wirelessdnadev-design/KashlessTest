<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    use HasUlids;
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'register_id',
        'success',
        'before_json',
        'after_json',
        'error_message',
        'ip',
        'user_agent',
        'device_id',
        'created_at',
    ];
}
