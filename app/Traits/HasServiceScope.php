<?php

namespace App\Traits;

use App\Models\BusinessUnit;
/**
 * Trait HasServiceScope
 * @Author: Ian Labrada
 * @Version: 1.0.0
 * @Date: 2025-10-30
 * Scope para filtrar consultas de servicios basadas en el nivel de alcance del usuario autenticado.
 * Los niveles de alcance pueden ser: none, complex, business_unit.
 */

trait HasServiceScope
{
    public function scopeApplyServiceScope($query)
    {
        $user = auth()->user();
        $scopeLevel = $user->getScopeLevel();

        if ($scopeLevel === 'none') {
            return $query;
        }

        return match ($scopeLevel) {
            'complex' => $this->filterServicesByComplex($query, $user),
            'business_unit' => $this->filterServicesByBusinessUnit($query, $user),
            default => $query,
        };
    }

    private function filterServicesByComplex($query, $user)
    {
        if (!$user->userProfile?->complex_id) {
            return $query;
        }

        $businessTypeIds = BusinessUnit::where('complex_id', $user->userProfile->complex_id)
            ->pluck('business_type_id')
            ->unique();

        return $query->whereHas('category', fn($q) =>
        $q->whereIn('business_type_id', $businessTypeIds)
        );
    }

    private function filterServicesByBusinessUnit($query, $user)
    {
        if (!$user->userProfile?->business_unit_id) {
            return $query;
        }

        $businessTypeId = BusinessUnit::where('id', $user->userProfile->business_unit_id)
            ->value('business_type_id');

        return $query->whereHas('category', fn($q) =>
        $q->where('business_type_id', $businessTypeId)
        );
    }
}
