<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasSportsCategory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teams extends Model
{
    use HasAudit, HasFactory, HasUlids, HasSportsCategory;

    protected $fillable = [
        'name',
        'representative_id',
        'sub_representative_id',
        'business_unit_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public function representative(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'representative_id');
    }

    public function subRepresentative(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'sub_representative_id');
    }

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function tournamentRegistrations(): HasMany
    {
        return $this->hasMany(TournamentRegistration::class, 'team_id');
    }

    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class, 'home_team_id')
            ->orWhere('away_team_id', $this->id);
    }

    /**
     * Relación con jugadores del equipo
     */
    public function teamPlayers(): HasMany
    {
        return $this->hasMany(TeamPlayer::class, 'team_id');
    }

    /**
     * Obtener solo jugadores CIX
     */
    public function cixPlayers()
    {
        return $this->teamPlayers()->cixPlayers()->with('playerCix');
    }

    /**
     * Obtener solo jugadores FUT
     */
    public function futPlayers()
    {
        return $this->teamPlayers()->futPlayers()->with('playerFut');
    }

    /**
     * Contar total de jugadores
     */
    public function getTotalPlayersAttribute()
    {
        return $this->teamPlayers()->count();
    }

    /**
     * Contar jugadores CIX
     */
    public function getCixPlayersCountAttribute()
    {
        return $this->teamPlayers()->cixPlayers()->count();
    }

    /**
     * Contar jugadores FUT
     */
    public function getFutPlayersCountAttribute()
    {
        return $this->teamPlayers()->futPlayers()->count();
    }
}
