<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para gestionar inscripciones de alumnos
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-22
 */
class StudentInscription extends Model
{
    use HasFactory, HasUlids, HasAudit;

    protected $table = 'students_inscriptions';

    protected $fillable = [
        'kid_id',
        'enrolled_at',
        'amount',
        'status',
        'service_sale_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'enrolled_at' => 'date',
        'amount'      => 'decimal:2',
    ];

    public function kid(): BelongsTo
    {
        return $this->belongsTo(Kid::class);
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

    public function scopePaid($query)
    {
        return $query->where('status', 'PAGADO');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'PENDIENTE');
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->status === 'PAGADO';
    }
}
