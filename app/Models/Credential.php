<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Credential extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'kid_id',
        'customer_id',
        'amount',
        'year',
        'status',
        'expires_at',
        'paid_at',
        'service_sale_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'year' => 'integer',
        'expires_at' => 'date',
        'paid_at' => 'date',
    ];

    public function kid(): BelongsTo
    {
        return $this->belongsTo(Kid::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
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

    public function scopePending($query)
    {
        return $query->where('status', 'PENDIENTE');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'PAGADO');
    }

    public function scopeForYear($query, int $year)
    {
        return $query->where('year', $year);
    }

    public function scopeForKids($query)
    {
        return $query->whereNotNull('kid_id');
    }

    public function scopeForCustomers($query)
    {
        return $query->whereNotNull('customer_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDIENTE';
    }

    public function isPaid(): bool
    {
        return $this->status === 'PAGADO';
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at < now() && $this->status === 'PENDIENTE';
    }
}
