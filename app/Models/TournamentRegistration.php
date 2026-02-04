<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para gestionar inscripciones de equipos a torneos
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-18
 */
class TournamentRegistration extends Model
{
    use HasFactory, HasUlids, HasAudit;

    protected $fillable = [
        'tournament_id',
        'team_id',
        'registration_date',
        'service_sale_id',
        'fixed_weekday',
        'fixed_time',
        'had_rest',
        'group_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'registration_date' => 'date',
        'fixed_time' => 'datetime:H:i',
        'had_rest' => 'boolean',
    ];

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Teams::class);
    }

    public function serviceSale(): BelongsTo
    {
        return $this->belongsTo(ServiceSale::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getIsPaidAttribute(): bool
    {
        return !is_null($this->service_sale_id);
    }

    public function getWeekdayNameAttribute(): ?string
    {
        if (is_null($this->fixed_weekday)) {
            return null;
        }

        $days = [
            1 => 'Lunes',
            2 => 'Martes',
            3 => 'Miércoles',
            4 => 'Jueves',
            5 => 'Viernes',
            6 => 'Sábado',
            7 => 'Domingo'
        ];

        return $days[$this->fixed_weekday] ?? null;
    }

    protected $appends = [
        'participant_id',
        'participant_name',
        'participant_type',
        'participant_type_label',
    ];

    public function getParticipantIdAttribute()
    {
        return $this->team_id ?? $this->group_id;
    }

    public function getParticipantNameAttribute()
    {
        return $this->team_id
            ? optional($this->team)->name
            : optional($this->group)->name;
    }

    public function getParticipantTypeAttribute()
    {
        return $this->team_id ? 'team' : 'group';
    }

    public function getParticipantTypeLabelAttribute()
    {
        return $this->team_id ? 'Equipo' : 'Grupo';
    }
}
