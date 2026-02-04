<?php

namespace App\Traits;

use App\Models\BusinessUnit;
use App\Models\Tournament;

/**
 * Trait para aplicar scope de alcance del usuario a MatchRefereeFees
 * Filtra los arbitrajes según el nivel de acceso del usuario (complex, business_unit, none)
 *
 * @package App\Traits
 * @author Julio Flores
 * @version 1.0.0
 */
trait HasMatchRefereeFeeScope
{
    /**
     * Aplicar scope basado en el nivel de alcance del usuario autenticado
     */
    public function scopeApplyMatchRefereeFeeScope($query)
    {
        $user = auth()->user();
        $scopeLevel = $user->getScopeLevel();

        if ($scopeLevel === 'none') {
            return $query;
        }

        return match ($scopeLevel) {
            'complex' => $this->filterRefereeFeesByComplex($query, $user),
            'business_unit' => $this->filterRefereeFeesByBusinessUnit($query, $user),
            default => $query,
        };
    }

    /**
     * Filtrar arbitrajes por complejo
     * Muestra arbitrajes de torneos que pertenecen a unidades de negocio del complejo del usuario
     */
    private function filterRefereeFeesByComplex($query, $user)
    {
        if (!$user->userProfile?->complex_id) {
            return $query;
        }

        // Obtener IDs de business units del complejo
        $businessUnitIds = BusinessUnit::where('complex_id', $user->userProfile->complex_id)
            ->pluck('id');

        // Filtrar por torneos que pertenecen a esas business units
        return $query->whereHas('tournamentMatch.tournament', function ($q) use ($businessUnitIds) {
            $q->whereIn('business_unit_id', $businessUnitIds);
        });
    }

    /**
     * Filtrar arbitrajes por unidad de negocio
     * Muestra solo arbitrajes de torneos de la unidad de negocio del usuario
     */
    private function filterRefereeFeesByBusinessUnit($query, $user)
    {
        if (!$user->userProfile?->business_unit_id) {
            return $query;
        }

        // Filtrar por torneos que pertenecen a la business unit del usuario
        return $query->whereHas('tournamentMatch.tournament', function ($q) use ($user) {
            $q->where('business_unit_id', $user->userProfile->business_unit_id);
        });
    }
}
