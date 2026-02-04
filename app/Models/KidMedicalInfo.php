<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KidMedicalInfo extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'kids_medical_info';

    protected $fillable = [
        'kid_id',
        'bone_injury',
        'bone_injury_detail',
        'muscle_injury',
        'muscle_injury_detail',
        'has_allergy',
        'allergy_detail',
        'blood_type',
        'height_cm',
        'weight_kg',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'bone_injury' => 'boolean',
        'muscle_injury' => 'boolean',
        'has_allergy' => 'boolean',
        'height_cm' => 'integer',
        'weight_kg' => 'decimal:2',
    ];

    public function kid(): BelongsTo
    {
        return $this->belongsTo(Kid::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getHeightInMetersAttribute(): float
    {
        return round($this->height_cm / 100, 2);
    }

    public function getBmiAttribute(): float
    {
        $heightInMeters = $this->height_cm / 100;
        return round($this->weight_kg / ($heightInMeters ** 2), 2);
    }

    public function scopeWithInjuries($query)
    {
        return $query->where(function($q) {
            $q->where('bone_injury', true)
                ->orWhere('muscle_injury', true);
        });
    }

    public function scopeWithAllergies($query)
    {
        return $query->where('has_allergy', true);
    }

    public function scopeByBloodType($query, string $bloodType)
    {
        return $query->where('blood_type', $bloodType);
    }

    public function hasAnyInjury(): bool
    {
        return $this->bone_injury || $this->muscle_injury;
    }

    public function getInjuryDetails(): array
    {
        $details = [];

        if ($this->bone_injury && $this->bone_injury_detail) {
            $details[] = 'Lesión ósea: ' . $this->bone_injury_detail;
        }

        if ($this->muscle_injury && $this->muscle_injury_detail) {
            $details[] = 'Lesión muscular: ' . $this->muscle_injury_detail;
        }

        return $details;
    }
}
