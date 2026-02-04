<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasAudit;

/**
 * Modelo FieldRental para gestionar rentas de canchas
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 */
class FieldRental extends Model
{
    use HasFactory, HasUlids, HasAudit;

    protected $fillable = [
        'customer_id',
        'business_unit_id',
        'service_id',
        'playing_field_id',
        'date',
        'start_time',
        'end_time',
        'service_sale_id',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function playingField(): BelongsTo
    {
        return $this->belongsTo(PlayingField::class);
    }

    public function serviceSale(): BelongsTo
    {
        return $this->belongsTo(ServiceSale::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    public function getPriceAttribute()
    {
        return $this->service ? $this->service->price : 0;
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getDurationMinutesAttribute()
    {
        if (!$this->start_time || !$this->end_time || !$this->date) {
            return 0;
        }

        $start = \Carbon\Carbon::parse("{$this->date} {$this->start_time}");
        $end = \Carbon\Carbon::parse("{$this->date} {$this->end_time}");

        return $start->diffInMinutes($end);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString())
            ->whereIn('status', ['PROGRAMADO', 'PENDIENTE'])
            ->orderBy('date')
            ->orderBy('start_time');
    }

    public function scopeToday($query)
    {
        return $query->where('date', now()->toDateString())
            ->orderBy('start_time');
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['PROGRAMADO', 'PENDIENTE']);
    }

    public function canBeEdited(): bool
    {
        return in_array($this->status, ['PROGRAMADO', 'PENDIENTE']);
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'PROGRAMADO';
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDIENTE';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'COMPLETADO';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'CANCELADO';
    }
}
