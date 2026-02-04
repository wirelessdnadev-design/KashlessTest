<?php

namespace App\Livewire\Complexes;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Complex;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para el listado de complejos.
 *
 * Permite mostrar, buscar y paginar los complejos existentes.
 * También maneja la funcionalidad de desactivación de un complejo
 * mediante un modal de confirmación.
 *
 * Variables principales:
 * - $search: texto para filtrar los complejos.
 * - $confirmingDeactivate: controla la visibilidad del modal de confirmación.
 * - $complexToDeactivate: almacena temporalmente el complejo a desactivar.
 *
 * Funciones principales:
 * - render(): retorna la vista con los complejos paginados y filtrados.
 * - updatingSearch(): resetea la paginación al cambiar la búsqueda.
 * - confirmDeactivate($complexId): prepara el modal para desactivar un complejo.
 * - deactivate(): desactiva el complejo seleccionado.
 */

/**
 * 10/21/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el policy de deactivate en la funcion mount
 *  y se acambio de message a success en el session flash
 */

/**
 * 10/27/2025
 * author Ian Labrada
 * version 1.0.2
 * se agrego db transation en la funcion deactivate para asegurar la integridad de los datos
 *  y se agrego la auditoria en caso de exito o error al desactivar
 */

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    public function mount()
    {
        $this->authorize('view', Complex::class);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();
        $userScope = $user->getScopeLevel();
        $userComplex = $user->userProfile->complex_id;

        $complexes = Complex::query()
            ->when($userScope === 'complex', function ($query) use ($userComplex) {
                $query->where('id', $userComplex);
            })
            ->when($this->search, function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                    ->orWhere('address', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            })
            ->paginate(10);

        return view('livewire.complexes.index', [
            'complexes' => $complexes
        ])->layout('layouts.app');
    }
    public $confirmingDeactivate = false;
    public $complexToDeactivate;

    public function confirmDeactivate(Complex $complexId)
    {
        $this->complexToDeactivate  = $complexId;
        $this->confirmingDeactivate = true;
    }

    public function deactivate()
    {
        if (!$this->complexToDeactivate)
            return;

        try {
            DB::transaction(function () {
                $complex = $this->complexToDeactivate;
                $before = $complex->toArray();
                $hasActiveBusinessUnits = $this->complexToDeactivate
                    ->businessUnits()
                    ->where('is_active', true)
                    ->exists();

                $hasActiveConcessions = $this->complexToDeactivate
                    ->concessions()
                    ->where('is_active', true)
                    ->exists();

                if ($hasActiveBusinessUnits || $hasActiveConcessions) {
                    session()->flash('error', 'No se puede desactivar el complejo porque tiene unidades de negocio o concesiones activas.');
                    $this->confirmingDeactivate = false;
                    $this->complexToDeactivate = null;
                    return;
                }

                $this->complexToDeactivate->update(['is_active' => false]);

                $after = $complex->fresh()->toArray();
                $complex->audit('complexes.deactivate', $before, $after, true);

                session()->flash('success', 'Complejo desactivado correctamente!');
            });
        } catch (\Throwable $e) {
            if ($this->complexToDeactivate)
                $this->complexToDeactivate->audit('complexes.deactivate', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al desactivar el complejo.');
        }

        $this->confirmingDeactivate = false;
        $this->complexToDeactivate = null;
    }
}

