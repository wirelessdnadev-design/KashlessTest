<?php

namespace App\Livewire\PlayingFields;


use App\Models\PlayingField;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Componente Livewire para gestionar la lista de canchas de juego.
 * Maneja la paginación, visualización y desactivación de canchas la cual genera su auditoria
 * para el control de cambios además de verificar los permisos para realizar dicha acción.
 * Muestra las canchas ordenadas por estado activo y fecha de creación en orden descendente.
 * Permite configurar el número de elementos por página mediante la propiedad $perPage.
 * Utiliza la vista 'livewire.playing-fields.index' para renderizar la lista de canchas.
 * @package App\Livewire\PlayingFields
 * @author Julio Flores
 * @version 1.0.0
 * @date 10/12/2025
 */
class Index extends Component
{
    use WithPagination;

    protected $perPage = 10;
    public $confirmationDeactivate = false;
    public $fieldToDeactivate;


    public function mount()
    {
        $this->authorize('view', PlayingField::class);
    }

    public function confirmDeactivate(PlayingField $playingField)
    {
        $this->fieldToDeactivate = $playingField;
        $this->confirmationDeactivate = true;
    }

    public function deactivate()
    {
        if (!$this->fieldToDeactivate)
            return;
        try{
            DB::transaction(function () {
                $field = $this->fieldToDeactivate;
                $before = $field->toArray();

                $field->update(['is_active' => false]);
                $after = $field->fresh()->toArray();

                $field->audit('playing_fields.deactivate', $before, $after, true);
            });
            session()->flash('success', 'La cancha se ha desactivado correctamente.');

        } catch (\Throwable $e) {
            if ($this->fieldToDeactivate)
                $this->fieldToDeactivate->audit('playing_fields.deactivate', null, null, false, $e->getMessage());
            session()->flash('error', 'Ha ocurrido un error al desactivar la cancha');
        }
        $this->reset(['confirmationDeactivate', 'fieldToDeactivate']);
    }

    public function render()
    {
        $user = auth()->user();
        $userScope = $user->getScopeLevel();
        $userComplex = $user->userProfile->complex_id;
        $fields = PlayingField::with('businessUnits','complex')
            ->when($userScope === 'complex', function ($query) use ($userComplex) {
                $query->where('complex_id', $userComplex);
            })
            ->orderBy('is_active','desc')
            ->orderBy('created_at','desc')
            ->paginate($this->perPage);
        return view('livewire.playing-fields.index', compact('fields'))->layout('layouts.app');
    }
}
