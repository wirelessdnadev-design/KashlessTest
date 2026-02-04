<?php

namespace App\Livewire\Teams;

use App\Models\Teams;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Componente Livewire para gestionar la visualización y paginación de equipos.
 * Permite configurar el número de elementos por página mediante la propiedad $perPage.
 * relacionados con el rol del usuario autenticado asi como solo equipos de su Unidad de Negocio y Complejo.
 * Además, ordena los equipos por su estado de actividad y fecha de creación.
 * Utiliza la vista 'livewire.teams.index' para renderizar la lista de canchas.
 * @package App\Livewire\Teams
 * @author Julio Flores
 * @version 1.0.0
 * @date 12/12/2025
 */
class Index extends Component
{
    use WithPagination;
    protected  $perPage = 10;
    public $confirmationDeactivate = false;
    public $teamToDeactivate;

    public function mount()
    {
        $this->authorize('view', Teams::class);
    }

    public function render()
    {
        $teams = Teams::with('businessUnit')
            ->forUserComplexRelated()
            ->orderBy('is_active','desc')
            ->orderBy('created_at','desc')
            ->paginate($this->perPage);
        return view('livewire.teams.index',['teams'=>$teams])->layout('layouts.app');
    }
}
