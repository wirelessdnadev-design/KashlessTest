<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasSportsCategory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Group extends Model
{
    use HasFactory, HasUlids,HasAudit;

    protected $fillable = [
        'name',
        'category_id',
        'coach_id',
        'max_capacity',
        'training_days',
        'start_time',
        'end_time',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'training_days' => 'array',
        'start_time'    => 'datetime:H:i',
        'end_time'      => 'datetime:H:i',
        'max_capacity'  => 'integer',
        'is_active'     => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(SportsCategory::class, 'category_id');
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
