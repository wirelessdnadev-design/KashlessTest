<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class KidDocument extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'kid_id',
        'birth_certificate_url',
        'curp_or_school_id_url',
        'photos_url',
        'medical_certificate_url',
        'created_by',
        'updated_by',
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

    public function getBirthCertificateFullUrlAttribute(): ?string
    {
        return $this->birth_certificate_url
            ? Storage::url($this->birth_certificate_url)
            : null;
    }

    public function getCurpOrSchoolIdFullUrlAttribute(): ?string
    {
        return $this->curp_or_school_id_url
            ? Storage::url($this->curp_or_school_id_url)
            : null;
    }

    public function getPhotosFullUrlAttribute(): ?string
    {
        return $this->photos_url
            ? Storage::url($this->photos_url)
            : null;
    }

    public function getMedicalCertificateFullUrlAttribute(): ?string
    {
        return $this->medical_certificate_url
            ? Storage::url($this->medical_certificate_url)
            : null;
    }

    public function hasAllDocuments(): bool
    {
        return !empty($this->birth_certificate_url) &&
            !empty($this->curp_or_school_id_url) &&
            !empty($this->photos_url) &&
            !empty($this->medical_certificate_url);
    }

    public function getMissingDocuments(): array
    {
        $missing = [];

        if (empty($this->birth_certificate_url)) {
            $missing[] = 'Acta de nacimiento';
        }
        if (empty($this->curp_or_school_id_url)) {
            $missing[] = 'CURP o credencial escolar';
        }
        if (empty($this->photos_url)) {
            $missing[] = 'Fotografías';
        }
        if (empty($this->medical_certificate_url)) {
            $missing[] = 'Certificado médico';
        }

        return $missing;
    }

    public function getDocumentsCount(): int
    {
        $count = 0;

        if (!empty($this->birth_certificate_url)) $count++;
        if (!empty($this->curp_or_school_id_url)) $count++;
        if (!empty($this->photos_url)) $count++;
        if (!empty($this->medical_certificate_url)) $count++;

        return $count;
    }

    public function getCompletionPercentage(): int
    {
        return ($this->getDocumentsCount() / 4) * 100;
    }

    public function deleteFiles(): void
    {
        $files = [
            $this->birth_certificate_url,
            $this->curp_or_school_id_url,
            $this->photos_url,
            $this->medical_certificate_url,
        ];

        foreach ($files as $file) {
            if ($file && Storage::exists($file)) {
                Storage::delete($file);
            }
        }
    }

    public function scopeComplete($query)
    {
        return $query->whereNotNull('birth_certificate_url')
            ->whereNotNull('curp_or_school_id_url')
            ->whereNotNull('photos_url')
            ->whereNotNull('medical_certificate_url');
    }

    public function scopeIncomplete($query)
    {
        return $query->where(function($q) {
            $q->whereNull('birth_certificate_url')
                ->orWhereNull('curp_or_school_id_url')
                ->orWhereNull('photos_url')
                ->orWhereNull('medical_certificate_url');
        });
    }

    protected static function booted(): void
    {
        static::deleting(function (KidDocument $document) {
            $document->deleteFiles();
        });
    }
}
