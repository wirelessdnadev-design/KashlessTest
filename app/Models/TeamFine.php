<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasMatchRefereeFeeScope;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para gestionar las multas impuestas a los equipos en los partidos de un torneo
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-13
 */

class TeamFine extends Model
{
    use HasFactory, HasUlids, HasAudit,HasMatchRefereeFeeScope;

    protected $fillable = [
        'tournament_match_id',
        'team_id',
        'amount',
        'status',
        'service_sale_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function tournamentMatch(): BelongsTo
    {
        return $this->belongsTo(TournamentMatch::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Teams::class);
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

    public function isPending(): bool
    {
        return $this->status === 'PENDIENTE';
    }

    public function isPaid(): bool
    {
        return $this->status === 'PAGADO';
    }
}
