<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentMonthly extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'students_monthlies';

    protected $fillable = [
        'kid_id',
        'group_id',
        'amount',
        'period',
        'status',
        'expires_at',
        'paid_at',
        'service_sale_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expires_at' => 'date',
        'paid_at' => 'datetime',
    ];

    public function kid(): BelongsTo
    {
        return $this->belongsTo(Kid::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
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

    public function scopeExpired($query)
    {
        return $query->where('status', 'VENCIDA');
    }

    public function scopeForPeriod($query, string $period)
    {
        return $query->where('period', $period);
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDIENTE';
    }

    public function isPaid(): bool
    {
        return $this->status === 'PAGADO';
    }

    public function isExpiredAndPending(): bool
    {
        return $this->expires_at < now() && $this->status === 'PENDIENTE';
    }

    public function isExpired(): bool
    {
        return $this->status === 'VENCIDA';
    }

    public function markAsExpired(): void
    {
        if ($this->expires_at < now() && $this->status === 'PENDIENTE') {
            $this->update(['status' => 'VENCIDA']);
        }
    }
}
