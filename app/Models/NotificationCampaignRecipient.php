<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para destinatarios de campañas de notificaciones
 *
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-02-02
 */
class NotificationCampaignRecipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'recipient_type',
        'recipient_id',
        'email',
        'phone',
        'name',
        'metadata',
        'status',
        'error_message',
        'whatsapp_status',
        'sms_status',
        'email_status',
        'sms_sent_at',
        'whatsapp_sent_at',
        'email_sent_at',
        'email_error',
        'sms_error',
        'whatsapp_error',
        'sent_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'sent_at'  => 'datetime',
        'sms_sent_at' => 'datetime',
        'whatsapp_sent_at' => 'datetime',
        'email_sent_at' => 'datetime',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(NotificationCampaign::class, 'campaign_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'PENDING');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'SENT');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'FAILED');
    }

    public function hasEmail(): bool
    {
        return !empty($this->email);
    }

    public function hasPhone(): bool
    {
        return !empty($this->phone);
    }

    public function getRecipientTypeNameAttribute(): string
    {
        $types = [
            'customer'   => 'Cliente',
            'team'       => 'Equipo',
            'kid_parent' => 'Padre de Niño',
        ];

        return $types[$this->recipient_type] ?? $this->recipient_type;
    }

    public function getStatusColorAttribute(): string
    {
        $colors = [
            'PENDING' => 'gray',
            'SENT'    => 'green',
            'FAILED'  => 'red',
        ];

        return $colors[$this->status] ?? 'gray';
    }

    public function getStatusIconAttribute(): string
    {
        $icons = [
            'PENDING' => 'schedule',
            'SENT'    => 'check_circle',
            'FAILED'  => 'error',
        ];

        return $icons[$this->status] ?? 'help';
    }
}
