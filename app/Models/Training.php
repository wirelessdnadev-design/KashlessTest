<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasAudit;

/**
 * Modelo Training para gestionar entrenamientos
 * @package App\Models
 * @author Ian Labrada
 * @version 1.0.0
 */
class Training extends Model
{
    use HasFactory, HasUlids, HasAudit;

    protected $fillable = [
        'group_id',
        'training_date',
        'start_time',
        'end_time',
        'playing_field_id',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'training_date' => 'date',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function playingField(): BelongsTo
    {
        return $this->belongsTo(PlayingField::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
