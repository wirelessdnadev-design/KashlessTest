<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait HasConcessionScope
 * @Author: Ian Labrada
 * @Version: 1.0.0
 * @Date: 2025-11-04
 * Aplica filtros automáticos a las concesiones según el alcance del usuario.
 * Niveles soportados: complex, concession.
 */
trait HasConcessionScope
{
    public function scopeForUser(Builder $query): Builder
    {
        $user = auth()->user();
        $profile = $user?->userProfile;
        $scope = $user?->getScopeLevel() ?? 'none';

        if ($scope === 'none') {
            return $query;
        } elseif ($scope === 'concession') {
            return $query->where('id', $profile->concession_id);
        } elseif ($scope === 'complex') {
            return $query->where('complex_id', $profile->complex_id);
        }
        return $query;
    }
}

