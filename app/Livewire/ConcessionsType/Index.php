<?php

namespace App\Livewire\ConcessionsType;

use App\Models\ConcessionType;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
/**
 * Componente Livewire 'Index' Lista de tipo de concesión.
 * @package App\Livewire\ConcessionsType
 * @author Eduardo Galindo
 * @version 1.0.0
 */

/**
 * Se actualiza la funcionalidad de listado de tipos de concesión para incluir
 * la capacidad de desactivar tipos de concesión mediante el policie de autorización deactivate.
 * Se agrega manejo de errores y transacciones de base de datos para asegurar la integridad de los datos.
 * Se incluye el registro de auditoria para las operaciones de desactivación.
 * @author Julio Flores
 * @version 1.0.1
 * @since 10/29/2025
 */

class Index extends Component
{
    use WithPagination;

    public function mount()
    {
        try {
            $this->authorize('view', ConcessionType::class);
        } catch (AuthorizationException $e) {
            session()->flash('error', 'No tienes permisos para acceder a este módulo.');
            return redirect()->route('dashboard');
        }
    }

    public $confirmationDeactivate = false;
    public $concessionTypeToDeactivate;

    public function confirmDeactivate($concessionTypeId)
    {
        $this->concessionTypeToDeactivate = ConcessionType::find($concessionTypeId);
        $this->confirmationDeactivate   = true;
    }

    public function deactivate()
    {
        if(!$this->concessionTypeToDeactivate){
            return;
        }
        try {
            DB::transaction(function () {
                $concessionType = $this->concessionTypeToDeactivate;
                $before = $concessionType->toArray();
                if ($this->concessionTypeToDeactivate->concessions()->exists()) {
                    session()->flash('error', 'No se puede desactivar el tipo de concesión porque está asociado a concesiones existentes.');
                    $this->confirmationDeactivate   = false;
                    $this->concessionTypeToDeactivate = null;
                    return;
                }
                $this->concessionTypeToDeactivate->update(['is_active' => false]);
                $after = $concessionType->fresh()->toArray();
                $concessionType->audit('concession_types.deactivate', $before, $after, true);
            });
            session()->flash('success', 'Tipo de concesión desactivado correctamente.');
        } catch (\Throwable $e){
            if ($this->concessionTypeToDeactivate)
            {
                $this->concessionTypeToDeactivate->audit(
                    'concession_types.deactivate',
                    null,
                    null,
                    false,
                    $e->getMessage()
                );
            }
            session()->flash('error', 'Ocurrió un error al desactivar el tipo de concesión: ');
        }
        $this->reset(['confirmationDeactivate','concessionTypeToDeactivate']);
    }

    public function render()
    {
        $query = ConcessionType::query()
            ->orderBy('created_at', 'desc');
        $concessionsType = $query->paginate(10);
        return view('livewire.concessions-type.index', [
            'concessionsType' => $concessionsType
        ])->layout('layouts.app');
    }
}
