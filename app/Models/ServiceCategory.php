<?php

namespace App\Models;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceCategoryFactory> */
    use HasFactory;
    use HasUlids;
    use HasAudit;

    protected $fillable = ['code','name','slug','image_url','business_type_id','created_by','updated_by', 'is_active' ];

    public function services(){
        return $this->hasMany(Service::class,'category_id');
    }

    public function businessType(){
        return $this->belongsTo(BusinessType::class);
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updater(){
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function scopeVisibleByUser($query, $user,$onlyActive = false)
    {
        $scopeLevel = $user->getScopeLevel();
        $userProfile = $user->userProfile;

        if ($onlyActive) {
            $query->where('is_active', true);
        }
        if ($scopeLevel === 'complex' && !empty($userProfile->complex_id)) {
            $businessTypeIds = BusinessUnit::where('complex_id', $userProfile->complex_id)
                ->pluck('business_type_id')->unique()->toArray();
            return $query->whereIn('business_type_id', $businessTypeIds);
        }
        if ($scopeLevel === 'business_unit' && !empty($userProfile->business_unit_id)) {
            $businessTypeId = BusinessUnit::where('id', $userProfile->business_unit_id)
                ->value('business_type_id');
            return $query->where('business_type_id', $businessTypeId);
        }
        return $query;
    }
}
