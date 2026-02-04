<?php

namespace App\Models;

use App\Traits\HasAudit;
use App\Traits\HasSportsCategory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kid extends Model
{
    use HasFactory, HasUlids, HasAudit, HasSportsCategory;

    protected $fillable = [
        'customer_id',
        'full_name',
        'birth_place',
        'birth_date',
        'age',
        'gender',
        'group',
        'business_unit_id',
        'relationship',
        'emergency_phone',
        'type',
        'created_by',
        'updated_by',
        'is_active',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'age' => 'integer',
        'is_active' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function groupRelation(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group');
    }

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function studentInscription()
    {
        return $this->hasOne(StudentInscription::class, 'kid_id');
    }

    public function reinscriptions()
    {
        return $this->hasMany(StudentReinscription::class, 'kid_id');
    }

    public function monthlies()
    {
        return $this->hasMany(StudentMonthly::class, 'kid_id');
    }

    public function credentials()
    {
        return $this->hasMany(Credential::class);
    }

    public function medicalInfo(): HasOne
    {
        return $this->hasOne(KidMedicalInfo::class);
    }

    public function documents(): HasOne
    {
        return $this->hasOne(KidDocument::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByGender($query, string $gender)
    {
        return $query->where('gender', $gender);
    }
}
