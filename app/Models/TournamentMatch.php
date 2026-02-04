<?php

namespace App\Models;

use App\Traits\ValidatesFieldAvailability;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo TournamentMatch para gestionar partidos de torneos
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 */
class TournamentMatch extends Model
{
    use HasFactory, HasUlids, HasAudit, ValidatesFieldAvailability;

    protected $fillable = [
        'tournament_id',
        'home_team_id',
        'away_team_id',
        'home_group_id',
        'away_group_id',
        'playing_field_id',
        'matchday',
        'group',
        'phase',
        'match_date',
        'start_time',
        'end_time',
        'scheduled_at',
        'home_score',
        'away_score',
        'home_penalties',
        'away_penalties',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'match_date' => 'date',
        'scheduled_at' => 'datetime',
        'matchday' => 'integer',
        'home_score' => 'integer',
        'away_score' => 'integer',
        'home_penalties' => 'integer',
        'away_penalties' => 'integer',
    ];

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function teamMatchReferee(): HasMany
    {
        return $this->HasMany(TeamMatchRefereeFee::class);
    }

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Teams::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Teams::class, 'away_team_id');
    }

    public function playingField(): BelongsTo
    {
        return $this->belongsTo(PlayingField::class);
    }
    public function homeGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'home_group_id');
    }

    public function awayGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'away_group_id');
    }

    public function getHomeNameAttribute(): string
    {
        return $this->home_team_id
            ? $this->homeTeam->name
            : $this->homeGroup->name;
    }

    public function getAwayNameAttribute(): string
    {
        return $this->away_team_id
            ? $this->awayTeam->name
            : $this->awayGroup->name;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function fines(): HasMany
    {
        return $this->hasMany(TeamFine::class);
    }

    public function getFormattedStartTimeAttribute()
    {
        return $this->start_time ? substr($this->start_time, 0, 5) : null;
    }

    public function getFormattedEndTimeAttribute()
    {
        return $this->end_time ? substr($this->end_time, 0, 5) : null;
    }

    public function getResultAttribute()
    {
        if ($this->status !== 'FINALIZADO') {
            return 'Por jugar';
        }

        $result = "{$this->home_score} - {$this->away_score}";

        if ($this->home_penalties !== null && $this->away_penalties !== null) {
            $result .= " ({$this->home_penalties} - {$this->away_penalties} pen.)";
        }

        return $result;
    }

    public function getWinnerAttribute()
    {
        if ($this->status !== 'FINALIZADO') {
            return null;
        }

        if ($this->home_penalties !== null && $this->away_penalties !== null) {
            if ($this->home_penalties > $this->away_penalties) {
                return 'home';
            } elseif ($this->away_penalties > $this->home_penalties) {
                return 'away';
            }
            return 'draw';
        }

        if ($this->home_score > $this->away_score) {
            return 'home';
        } elseif ($this->away_score > $this->home_score) {
            return 'away';
        }

        return 'draw';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'ACTIVO');
    }

    public function scopeFinished($query)
    {
        return $query->where('status', 'FINALIZADO');
    }

    public function scopeByPhase($query, $phase)
    {
        return $query->where('phase', $phase);
    }

    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('match_date', '>=', now()->toDateString())
            ->where('status', 'ACTIVO')
            ->orderBy('match_date')
            ->orderBy('start_time');
    }

    public function canBeEdited(): bool
    {
        return $this->status === 'ACTIVO';
    }

    public function isFinished(): bool
    {
        return $this->status === 'FINALIZADO';
    }
}
