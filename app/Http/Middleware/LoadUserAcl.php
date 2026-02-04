<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-15
 * Middleware para cargar los permisos del usuario autenticado.
 */

class LoadUserAcl
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            $user->loadMissing([
                'userProfile.role.permissions',
            ]);
        }

        return $next($request);
    }
}
