<?php

namespace App\Livewire\PlayingFields;

use App\Http\Requests\UpdatePlayingFieldRequest;
use App\Models\BusinessUnit;
use App\Models\Complex;
use App\Models\PlayingField;
use App\Traits\FiltersByComplex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Componente Livewire para editar una cancha de juego existente.
 * Maneja la validación de datos, la actualización de la cancha y la asociación con unidades de negocio a través
 * de la tabla pivote.
 * Verifica los permisos del usuario para actualizar una cancha y aplica filtros según el complejo del usuario
 * además de registrar la auditoría correspondiente.
 * Utiliza la vista 'livewire.playing-fields.edit' para renderizar el formulario de edición.
 * @package App\Livewire\PlayingFields
 * @author Julio Flores
 * @version 1.0.0
 * @date 10/12/2025
 */
class Edit extends Component
{
    use FiltersByComplex;
    public PlayingField $playingField;
    public $name;
    public $slug;
    public $selectedBusinessUnits = [];
    public $businessUnits;
    public $complexes;
    public $is_active = true;
    public $userScopeLevel;
    public $complex_id;

    public function mount(PlayingField $field)
    {
        $this->authorize('update', PlayingField::class);
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none')
        {
            $this->complex_id = self::getUserComplexId();
        }
        $this->businessUnits = BusinessUnit::forUserComplex()
            ->where('is_active', true)
            ->get();

        $this->playingField = $field;
        $this->name = $field->name;
        $this->complex_id = $field->complex->id;
        $this->is_active = $field->is_active;
        $this->selectedBusinessUnits = $field->businessUnits()->pluck('id')->toArray();
    }

    public function rules()
    {
        return (new UpdatePlayingFieldRequest())->rules ();
    }

    public function messages()
    {
        return (new UpdatePlayingFieldRequest())->messages ();
    }

    public function save()
    {
        $this->validate();
        try {
            DB::transaction(function () {
                $before = $this->playingField->toArray();

                $this->playingField->update([
                    ...$this->only(['name', 'complex_id', 'is_active']),
                    'slug' => Str::slug($this->name),
                    'updated_by' => Auth::id(),
                ]);
                $after = $this->playingField->fresh()->toArray();
                $this->playingField->audit('playing_fields.update', $before, $after, true);

                $this->playingField->businessUnits()->sync($this->selectedBusinessUnits);

                session()->flash('success', 'La Cancha se ha actualizado correctamente.');
                return redirect(route('playing-fields.index'));
            });
        } catch (\Throwable $e) {
            if (isset($this->playingField))
                $this->playingField->audit('playing_fields.update', null, null, false, $e->getMessage());
            session()->flash('error', 'Error al actualizar la cancha' . $e->getMessage());
        }
        return redirect()->route('playing-fields.index');
    }

    public function render()
    {
        $this->complexes = Complex::applyScope()
            ->where('is_active', true)
            ->get();
        return view('livewire.playing-fields.edit',[$this->businessUnits, $this->complexes])->layout('layouts.app');
    }
}
