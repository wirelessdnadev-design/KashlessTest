<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait HasTicket
{
    public function scopeForUserComplexRelated($query)
    {
        $user = auth()->user();
        $userProfile = $user?->userProfile;
        $scopeLevel = $user?->getScopeLevel();

        if ($scopeLevel === 'none')
            return $query;

        return match ($scopeLevel) {
            'complex' => $query->where(function ($q) use ($userProfile) {
                $q->whereHas('businessUnit', fn($q1) => $q1->where('complex_id', $userProfile->complex_id))
                    ->orWhereHas('concession', fn($q2) => $q2->where('complex_id', $userProfile->complex_id));
            }),

            'business_unit' => $userProfile->business_unit_id
                ? $query->whereHas('businessUnit', fn($q) => $q->where('id', $userProfile->business_unit_id))
                : $query->whereNull('id'),

            'concession' => $userProfile->concession_id
                ? $query->whereHas('concession', fn($q) => $q->where('id', $userProfile->concession_id))
                : $query->whereNull('id'),

            default => $query,
        };
    }
}
