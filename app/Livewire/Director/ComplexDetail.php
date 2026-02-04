<?php

namespace App\Livewire\Director;

use Livewire\Component;
use App\Models\Complex;

/**
 * Componente Livewire para mostrar los detalles de un complejo específico,
 * incluyendo sus unidades de negocio y concesiones asociadas.
 * @package App\Livewire\Director
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-27
 */

class ComplexDetail extends Component
{
    public $complex;
    public $complexId;

    public function mount($complexId)
    {
        $this->complexId = $complexId;
        $this->complex   = Complex::with(['businessUnits', 'concessions'])
            ->findOrFail($complexId);
    }

    public function render()
    {
        return view('livewire.director.complex-detail')->layout('layouts.app');
    }
}
