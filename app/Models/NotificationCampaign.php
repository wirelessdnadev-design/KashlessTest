<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotificationCampaign extends Model
{
    use HasFactory, HasUlids, HasAudit;

    protected $fillable = [
        'name',
        'subject',
        'message',
        'recipient_base',
        'applied_filters',
        'send_email',
        'send_sms',
        'send_whatsapp',
        'status',
        'scheduled_at',
        'sent_at',
        'total_recipients',
        'sent_count',
        'failed_count',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'applied_filters' => 'array',
        'send_email'      => 'boolean',
        'send_sms'        => 'boolean',
        'send_whatsapp'   => 'boolean',
        'scheduled_at'    => 'datetime',
        'sent_at'         => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(NotificationCampaignRecipient::class, 'campaign_id');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'DRAFT');
    }

    public function scopeReady($query)
    {
        return $query->where('status', 'READY');
    }

    public static function recipientBases(): array
    {
        return [
            'customers' => 'Clientes',
            'kids_parents' => 'Padres con Niños',
            'teams' => 'Equipos',
        ];
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_recipients === 0) {
            return 0;
        }

        return ($this->sent_count / $this->total_recipients) * 100;
    }

    public function getCompletedCountAttribute(): int
    {
        return $this->sent_count + $this->failed_count;
    }

    public function getCompletionPercentageAttribute(): float
    {
        if ($this->total_recipients === 0) {
            return 0;
        }

        return (($this->sent_count + $this->failed_count) / $this->total_recipients) * 100;
    }

    public function getPendingCountAttribute(): int
    {
        return $this->total_recipients - ($this->sent_count + $this->failed_count);
    }

    public function getEmailStatsAttribute(): array
    {
        return [
            'sent'    => $this->recipients()->where('email_status', 'SENT')->count(),
            'failed'  => $this->recipients()->where('email_status', 'FAILED')->count(),
            'skipped' => $this->recipients()->where('email_status', 'SKIPPED')->count(),
        ];
    }

    public function getSmsStatsAttribute(): array
    {
        return [
            'sent'    => $this->recipients()->where('sms_status', 'SENT')->count(),
            'failed'  => $this->recipients()->where('sms_status', 'FAILED')->count(),
            'skipped' => $this->recipients()->where('sms_status', 'SKIPPED')->count(),
        ];
    }

    public function getWhatsappStatsAttribute(): array
    {
        return [
            'sent'    => $this->recipients()->where('whatsapp_status', 'SENT')->count(),
            'failed'  => $this->recipients()->where('whatsapp_status', 'FAILED')->count(),
            'skipped' => $this->recipients()->where('whatsapp_status', 'SKIPPED')->count(),
        ];
    }

    public static function availableFilters(string $base): array
    {
        $filters = [
            'customers' => [
                [
                    'field'     => 'created_at',
                    'label'     => 'Fecha de Registro',
                    'type'      => 'date',
                    'operators' => ['>=', '<=', '=', 'between'],
                ],
                [
                    'field'     => 'tournaments_count',
                    'label'     => 'Cantidad de Torneos',
                    'type'      => 'number',
                    'operators' => ['>=', '<=', '=', '>', '<'],
                ],
                [
                    'field'     => 'rentals_count',
                    'label'     => 'Cantidad de Rentas',
                    'type'      => 'number',
                    'operators' => ['>=', '<=', '=', '>', '<'],
                ],
                [
                    'field'     => 'last_rental_date',
                    'label'     => 'Última Renta',
                    'type'      => 'date',
                    'operators' => ['>=', '<=','='],
                ],
            ],
            'kids_parents' => [
                [
                    'field'     => 'kids_count',
                    'label'     => 'Cantidad de Niños',
                    'type'      => 'number',
                    'operators' => ['>=', '<=', '=', '>', '<'],
                ],
                [
                    'field'     => 'active_kids_count',
                    'label'     => 'Niños Activos',
                    'type'      => 'number',
                    'operators' => ['>=', '<=', '=', '>', '<'],
                ],
                [
                    'field'     => 'kids_age',
                    'label'     => 'Edad de Niños',
                    'type'      => 'number',
                    'operators' => ['>=', '<=', '=', '>', '<', 'between'],
                ],
                [
                    'field'          => 'group_id',
                    'label'          => 'Grupo Específico',
                    'type'           => 'select',
                    'operators'      => ['=', 'in'],
                    'options_source' => 'groups',
                ],
            ],
            'teams' => [
                [
                    'field'          => 'tournament_id',
                    'label'          => 'Torneo Específico',
                    'type'           => 'select',
                    'operators'      => ['=', 'in'],
                    'options_source' => 'tournaments',
                ],
                [
                    'field'     => 'matches_count',
                    'label'     => 'Cantidad de Partidos',
                    'type'      => 'number',
                    'operators' => ['>=', '<=', '=', '>', '<'],
                ],
            ],
        ];

        return $filters[$base] ?? [];
    }

    public static function operators(): array
    {
        return [
            '='       => 'Igual a',
            '>'       => 'Mayor que',
            '<'       => 'Menor que',
            '>='      => 'Mayor o igual a',
            '<='      => 'Menor o igual a',
            'between' => 'Entre',
            'in'      => 'En lista',
        ];
    }
}
