<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Trait HasScope
 * author Ian Labrada
 * version 1.0.0
 * Scope para filtrar consultas basadas en el nivel de alcance del usuario autenticado.
 * Los niveles de alcance pueden ser: none, complex, business_unit, concession.
 * 28/10/2025
 */

trait HasScope
{
    public function scopeApplyScope($query)
    {
        $user = auth()->user();

        $scopeLevel = $user->getScopeLevel();

        if ($scopeLevel === 'none') {
            return $query;
        }

        return $query->whereHas('userProfile', function ($q) use ($user, $scopeLevel) {
            if ($scopeLevel === 'complex') {
                $q->where('complex_id', $user->userProfile->complex_id);
            } elseif ($scopeLevel === 'business_unit') {
                $q->where('business_unit_id', $user->userProfile->business_unit_id);
            } elseif ($scopeLevel === 'concession') {
                $q->where('concession_id', $user->userProfile->concession_id);
            }
        });
    }
}
