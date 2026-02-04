<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasSportsCategory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para gestionar torneos deportivos
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-16
 */
class Tournament extends Model
{
    use HasFactory, HasUlids, HasAudit, HasSportsCategory;

    protected $fillable = [
        'name',
        'customer_id',
        'category_id',
        'business_unit_id',
        'service_sale_id',
        'type',
        'start_date',
        'end_date',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(SportsCategory::class, 'category_id');
    }

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function serviceSale(): BelongsTo
    {
        return $this->belongsTo(ServiceSale::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'ACTIVO');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'ACTIVO';
    }

    public function getIsFinishedAttribute(): bool
    {
        return $this->status === 'FINALIZADO';
    }

    public function getIsPaidAttribute(): bool
    {
        return !is_null($this->service_sale_id);
    }
}
