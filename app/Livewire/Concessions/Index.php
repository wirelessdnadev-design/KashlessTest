<?php

namespace App\Livewire\Concessions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Models\Concession;
use Livewire\WithPagination;

/**
 * Componente Livewire 'Index' muestra una tabla de concesiones.
 * @package App\Livewire\Concessions
 * @author Eduardo Galindo
 * @version 1.0.0
 */

/**
 * Se agregó la autorización en la funcion mount para verificar permisos de visualización.
 * En caso de no tener permisos, se redirige al usuario al dashboard con un mensaje informativo.
 * Se agrega la funcionalidad para desactivar una concesión con confirmación, siempre y cuando
 * la concesión no cuente con usuarios activos.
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
            $this->authorize('view', Concession::class);
        } catch (AuthorizationException $e) {
            session()->flash('info', 'No cuentas con los permisos para acceder a este módulo.');
            return redirect()->route('dashboard');
        }
    }

    public $confirmationDeactivate = false;
    public $concessionToDeactivate;

    public function confirmDeactivate($concessionId)
    {
        $this->concessionToDeactivate = Concession::find($concessionId);
        $this->confirmationDeactivate   = true;
    }

    public function deactivate()
    {
        if(!$this->concessionToDeactivate){
            return;
        }
        try {
            DB::transaction(function () {
                $concession = $this->concessionToDeactivate;
                $before = $concession->toArray();
                $hasActiveUsers = $this->concessionToDeactivate
                    ->userProfile()
                    ->where('is_active', true)
                    ->exists();

                if ($hasActiveUsers)
                {
                    session()->flash('error', 'No se puede desactivar la concesión porque tiene usuarios asociados activos.');
                    $this->confirmationDeactivate   = false;
                    $this->concessionToDeactivate = null;
                    return;
                }

                $this->concessionToDeactivate->update(['is_active' => false]);
                $after = $concession->fresh()->toArray();
                $concession->audit('concessions.deactivate',$before,$after,true);
            });

            session()->flash('success', 'Concesión desactivada exitosamente.');
        } catch (\Throwable $e) {
            if(isset($this->concessionToDeactivate))
            {
                $this->concessionToDeactivate->audit(
                    'concessions.deactivate',
                    null,
                    null,
                    false,
                    $e->getMessage()
                );
            }
            session()->flash('error', 'Ocurrió un error al desactivar la concesión.');
        }
        $this->reset('confirmationDeactivate','concessionToDeactivate');
    }

    public function render()
    {
        $query = Concession::query()
            ->forUserComplex()
            ->orderBy('created_at', 'desc');
        $concessions = $query->paginate(10);

        return view('livewire.concessions.index', [
            'concessions' => $concessions
        ])->layout('layouts.app');
    }
}
