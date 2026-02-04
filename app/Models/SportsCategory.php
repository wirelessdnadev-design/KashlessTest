<?php

namespace App\Models;

use App\Traits\FiltersByComplex;
use App\Traits\HasAudit;
use App\Traits\HasScope;
use App\Traits\HasServiceScope;
use App\Traits\HasSportsCategory;
use App\Traits\HasTicket;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SportsCategory extends Model
{
    use HasFactory, HasUlids,HasAudit,HasScope,FiltersByComplex,HasSportsCategory;

    protected $fillable = [
        'name',
        'year',
        'is_active',
        'created_by',
        'updated_by',
        'business_unit_id',
    ];

    protected $casts = [
        'year' => 'integer',
        'is_active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class, 'category_id');
    }
}
