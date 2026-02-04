<?php

namespace App\Livewire\BusinessUnit;

use App\Models\BusinessUnit;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Componente Livewire para listar unidades de negocio con paginación.
 * Muestra las unidades de negocio ordenadas por fecha de creación en orden descendente.
 * Permite configurar el número de elementos por página mediante la propiedad $perPage.
 * Utiliza la vista 'livewire.business-unit.index' para renderizar la lista.
 * @package App\Livewire\BusinessUnit
 * @author Julio Flores
 * @version 1.0.0
 */

/**
 * Se agregó la autorización en la funcion mount para verificar permisos de visualización.
 * En caso de no tener permisos, se redirige al usuario al dashboard con un mensaje informativo.
 * Se agrega la funcionalidad para desactivar una unidad de negocio con confirmación, siempre y cuando
 * la unidad no cuente con usuarios activos.
 * 10/28/2025
 * @author Julio Flores
 * @version 1.0.1
 */
class Index extends Component
{
    use WithPagination;
    public $perPage = 10;

    public function mount()
    {
        try {
            $this->authorize('view', BusinessUnit::class);
        } catch (AuthorizationException $e) {
            session()->flash('info', 'No cuentas con los permisos para acceder a este módulo.');
            return redirect()->route('dashboard');
        }
    }

    public $confirmationDeactivate = false;
    public $businessUnitToDeactivate;
    public function confirmDeactivate($businessUnitId)
    {
        $this->businessUnitToDeactivate = BusinessUnit::find($businessUnitId);
        $this->confirmationDeactivate   = true;
    }

    public function deactivate()
    {
        if(!$this->businessUnitToDeactivate){
            return;
        }
        try {
            DB::transaction(function () {
                $businessUnit = $this->businessUnitToDeactivate;
                $before = $businessUnit->toArray();
                $hasActiveUsers = $this->businessUnitToDeactivate
                    ->userProfile()
                    ->where('is_active', true)
                    ->exists();

                if ($hasActiveUsers)
                {
                    session()->flash('error', 'No se puede desactivar la unidad de negocio porque tiene usuarios asociados activos.');
                    $this->confirmationDeactivate   = false;
                    $this->businessUnitToDeactivate = null;
                    return;
                }
                $this->businessUnitToDeactivate->update(['is_active' => false]);
                $after = $businessUnit->fresh()->toArray();
                $businessUnit->audit('business_units.deactivate',$before,$after,true);
                session()->flash('success', 'Unidad de negocio desactivada exitosamente.');
            });
        } catch (\Throwable $e) {
            if($this->businessUnitToDeactivate)
            {
                $this->businessUnitToDeactivate->audit(
                    'business_unit.deactivate',
                    null,
                    null,
                    false,
                    $e->getMessage()
                );
            }
            session()->flash('error', 'Ocurrió un error al desactivar la unidad de negocio.');
        }
        $this->reset('confirmationDeactivate','businessUnitToDeactivate');
    }
    public function render()
    {
        $units = BusinessUnit::query()
            ->forUserComplex()
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.business-unit.index',[
            'businessUnits' => $units
        ])->layout('layouts.app');
    }
}
