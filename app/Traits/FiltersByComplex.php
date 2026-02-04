<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait FiltersByComplex
 *
 * Proporciona scopes y utilidades para filtrar modelos Eloquent por el complejo asociado al usuario autenticado.
 * Permite limitar consultas a registros relacionados con el complejo del usuario, excepto si el usuario tiene rol de IT o Director.
 * Incluye métodos para obtener el complejo actual del usuario y verificar si el usuario tiene rol privilegiado.
 *
 * @package App\Traits
 * @author Ian Labrada
 * @version 1.0.0
 */

trait FiltersByComplex
{
    public function scopeForUserComplex(Builder $query)
    {
        $user = auth()->user();
        $userProfile = $user?->userProfile;

        if (!$userProfile)
            return $query->whereNull('id');

        $scopeLevel = $user->getScopeLevel();

        return match ($scopeLevel) {
            'none'          => $query,
            'complex'       => $query->where('complex_id', $userProfile->complex_id),
            'business_unit' => $query->where('id', $userProfile->business_unit_id),
            'concession'    => $query->where('id', $userProfile->concession_id),
            default         => $query,
        };
    }

    public static function getUserComplexId(): ?string
    {
        $user = auth()->user();
        return $user?->userProfile?->complex_id;
    }

    public static function isItOrDirector(): bool
    {
        $user = auth()->user();
        $roleName = $user?->userProfile?->role?->name;
        return in_array($roleName, ['IT', 'Director']);
    }
}
