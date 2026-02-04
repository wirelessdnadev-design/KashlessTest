<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamPlayer extends Model
{
    use HasAudit, HasFactory, HasUlids;

    protected $fillable = [
        'team_id',
        'player_cix_id',
        'player_fut_id',
        'created_by',
        'updated_by',
    ];

    /**
     * Relación con Team
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Teams::class, 'team_id');
    }

    /**
     * Relación con Kid (jugador CIX)
     */
    public function playerCix(): BelongsTo
    {
        return $this->belongsTo(Kid::class, 'player_cix_id');
    }

    /**
     * Relación con Customer (jugador FUT)
     */
    public function playerFut(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'player_fut_id');
    }

    /**
     * Relación con usuario que creó
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relación con usuario que actualizó
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Obtener el jugador (Kid o Customer)
     */
    public function getPlayerAttribute()
    {
        return $this->player_cix_id ? $this->playerCix : $this->playerFut;
    }

    /**
     * Obtener el nombre del jugador
     */
    public function getPlayerNameAttribute()
    {
        if ($this->player_cix_id && $this->playerCix) {
            return $this->playerCix->full_name;
        }

        if ($this->player_fut_id && $this->playerFut) {
            return $this->playerFut->full_name;
        }

        return 'N/A';
    }

    /**
     * Obtener el tipo de jugador
     */
    public function getPlayerTypeAttribute()
    {
        if ($this->player_cix_id) {
            return 'CIX';
        }

        if ($this->player_fut_id) {
            return 'FUT';
        }

        return null;
    }

    /**
     * Scope para jugadores CIX
     */
    public function scopeCixPlayers($query)
    {
        return $query->whereNotNull('player_cix_id');
    }

    /**
     * Scope para jugadores FUT
     */
    public function scopeFutPlayers($query)
    {
        return $query->whereNotNull('player_fut_id');
    }
}
