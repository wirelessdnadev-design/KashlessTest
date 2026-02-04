<?php

namespace App\Livewire\Director;

use Livewire\Component;
use App\Models\Complex;

/**
 * Componente Livewire para el dashboard del director,
 * que muestra una lista de complejos activos con el conteo
 * de unidades de negocio y concesiones asociadas.
 * @package App\Livewire\Director
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-27
 */

class Dashboard extends Component
{
    public function render()
    {
        $complexes = Complex::where('is_active', true)
            ->withCount(['businessUnits', 'concessions'])
            ->get();

        return view('livewire.director.dashboard', [
            'complexes' => $complexes
        ])->layout('layouts.app');
    }
}
