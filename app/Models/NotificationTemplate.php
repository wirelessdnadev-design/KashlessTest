<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para plantillas de notificaciones
 * Permite configurar notificaciones por eventos con múltiples canales
 *
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-30
 */
class NotificationTemplate extends Model
{
    use HasFactory, HasUlids, HasAudit;

    protected $fillable = [
        'name',
        'event_type',
        'subject',
        'message',
        'send_email',
        'send_sms',
        'send_whatsapp',
        'is_active',
        'description',
        'available_variables',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'send_email'          => 'boolean',
        'send_sms'            => 'boolean',
        'send_whatsapp'       => 'boolean',
        'is_active'           => 'boolean',
        'available_variables' => 'array',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByEvent($query, string $eventType)
    {
        return $query->where('event_type', $eventType);
    }

    public function replaceVariables(array $data): array
    {
        $subject = $this->subject;
        $message = $this->message;

        foreach ($data as $key => $value) {
            $subject = str_replace('{' . $key . '}', $value, $subject);
            $message = str_replace('{' . $key . '}', $value, $message);
        }

        return [
            'subject' => $subject,
            'message' => $message,
        ];
    }

    public function getChannelsAttribute(): array
    {
        $channels = [];
        if ($this->send_email) $channels[] = 'email';
        if ($this->send_sms) $channels[] = 'sms';
        if ($this->send_whatsapp) $channels[] = 'whatsapp';
        return $channels;
    }

    public static function availableEvents(): array
    {
        return [
            'field_rental_created' => [
                'name' => 'Nueva Renta de Cancha',
                'variables' => ['nombre_cliente', 'cancha', 'fecha','folio', 'hora_inicio', 'hora_fin', 'duracion_minutos'],
            ],
        ];
    }
}
