<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayingField extends Model
{
    use HasFactory;
    use HasUlids;
    use HasAudit;

    protected $fillable = ['name', 'slug', 'complex_id', 'is_active', 'created_by', 'updated_by' ];

    public function businessUnits()
    {
        return $this->belongsToMany(BusinessUnit::class, 'playing_field_business_unit')
            ->withTimestamps();
    }

    public function complex(){
        return $this->belongsTo(Complex::class);
    }

    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(){
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function userProfile(){
        return $this->hasMany(UserProfile::class);
    }
    public function scopeForUserComplexRelated($query)
    {
        $user = auth()->user();
        $userProfile = $user?->userProfile;
        $scopeLevel = $user?->getScopeLevel();

        if ($scopeLevel === 'none')
            return $query;

        $businessUnitIds = [];
        if ($scopeLevel === 'business_unit' && $userProfile) {
            if ($userProfile->business_unit_id) {
                $businessUnitIds[] = $userProfile->business_unit_id;
            }

            if (method_exists($userProfile, 'businessUnitsAdditional')) {
                $additionalUnits = $userProfile->businessUnitsAdditional;
                if ($additionalUnits && $additionalUnits->isNotEmpty()) {
                    $additionalIds = $additionalUnits->pluck('id')->toArray();
                    $businessUnitIds = array_merge($businessUnitIds, $additionalIds);
                }
            }
        }

        return match ($scopeLevel) {
            'complex' => $query->whereHas('businessUnits', function ($q) use ($userProfile) {
                $q->where('complex_id', $userProfile->complex_id);
            }),

            'business_unit' => !empty($businessUnitIds)
                ? $query->whereHas('businessUnits', function ($q) use ($businessUnitIds) {
                    $q->whereIn('business_units.id', $businessUnitIds);
                })
                : $query->whereIn('id', []),

            default => $query->whereIn('id', [])
        };
    }

    public function scopeForBusinessUnit($query, $businessUnitId)
    {
        return $query->whereHas('businessUnits', function ($q) use ($businessUnitId) {
            $q->where('business_units.id', $businessUnitId);
        });
    }
}
