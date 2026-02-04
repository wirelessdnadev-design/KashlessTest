<?php

namespace App\Livewire\BusinessType;

use App\Models\BusinessType;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Componente Livewire para listar los tipos de unidades de negocio.
 * muestra una tabla con paginación de los tipos de unidades de negocio registrados
 * en el sistema en orden descendente por fecha.
 * @package App\Livewire\BusinessType
 * @author Julio Flores
 * @version 1.0.0
 */

/**
 * 10/28/2025
 * @author Julio Flores
 * @version 1.0.1
 * Se actualiza la funcionalidad de listado de tipos de unidades de negocio para incluir
 * la capacidad de desactivar tipos de unidades de negocio mediante el policie de autorización deactivate.
 * Se agrega manejo de errores y transacciones de base de datos para asegurar la integridad de los datos.
 * Se incluye el registro de auditoria para las operaciones de desactivación.
 */
class Index extends Component
{
    use WithPagination;
    protected $perPage = 10;

    public function listar()
    {
        return BusinessType::query()
            //Fix, order by is_active first
            ->orderBy('is_active', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);
    }

    public function mount()
    {
        try {
            $this->authorize('view', BusinessType::class);
        } catch (AuthorizationException $e) {
            session()->flash('error', 'No tienes permisos para acceder a este módulo.');
            return redirect()->route('dashboard');
        }
    }

    public $confirmationDeactivate = false;
    public $businessTypeToDeactivate;
    public function confirmDeactivate($businessTypeId)
    {
        $this->businessTypeToDeactivate = BusinessType::find($businessTypeId);
        $this->confirmationDeactivate   = true;
    }
    public function deactivate()
    {
        if(!$this->businessTypeToDeactivate){
            return;
        }
        try {
            DB::transaction(function () {
                $businessType = $this->businessTypeToDeactivate;
                $before = ($businessType)->toArray();
                if ($this->businessTypeToDeactivate->business_Units()->exists())
                {
                    session()->flash('error', 'No se puede desactivar el tipo por que tiene Unidades de Negocio asociadas.');
                    $this->confirmationDeactivate   = false;
                    $this->businessTypeToDeactivate = null;
                    return;
                }
                $this->businessTypeToDeactivate->update(['is_active' => false]);
                $after = $businessType->fresh()->toArray();
                $businessType->audit('business_types.deactivate', $before, $after, true);
                session()->flash('success', 'Tipo de unidad de negocio desactivado correctamente.');
            });
        }
        catch (\Throwable $e){
            if($this->businessTypeToDeactivate)
            {
                $this->businessTypeToDeactivate->audit(
                    'business_types.deactivate',
                    null,
                    null,
                    false,
                    $e->getMessage()
                );
            }
            session()->flash('error', 'Ocurrió un error al desactivar el tipo de unidad de negocio');

        }
        $this->reset(['confirmationDeactivate','businessTypeToDeactivate']);
    }

    public function render()
    {
        return view('livewire.business-type.index',[
            'businessTypes' => $this->listar(),
        ])->layout('layouts.app');
    }

}
