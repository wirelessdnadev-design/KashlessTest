<?php

namespace App\Traits;

use App\Models\Product;

/**
 * Trait HasProductScope
 * @Author: Ian Labrada
 * @Version: 1.0.0
 * @Date: 2025-11-04
 * Scope para filtrar consultas de productos basadas en el nivel de alcance del usuario autenticado.
 * Los niveles de alcance pueden ser: none, complex, concession.
 */
trait HasProductScope
{
    public function scopeApplyProductScope($query)
    {
        $user = auth()->user();
        $scopeLevel = $user?->getScopeLevel() ?? 'none';

        return match ($scopeLevel) {
            'complex' => $this->filterProductsByComplex($query, $user),
            'concession' => $this->filterProductsByConcession($query, $user),
            default => $query,
        };
    }

    private function filterProductsByComplex($query, $user)
    {
        $complexId = $user->userProfile?->complex_id;

        if (!$complexId) {
            return $query;
        }

        return $query->whereHas('concession', function ($q) use ($complexId) {
            $q->where('complex_id', $complexId);
        });
    }

    private function filterProductsByConcession($query, $user)
    {
        $concessionId = $user->userProfile?->concession_id;

        if (!$concessionId) {
            return $query;
        }

        return $query->where('concession_id', $concessionId);
    }
}
