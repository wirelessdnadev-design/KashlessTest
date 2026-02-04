<?php

namespace App\Livewire\ConcessionsType;

use App\Http\Requests\UpdateConcessionTypeRequest;
use App\Models\ConcessionType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Componente Livewire 'edit' para modificar un tipo de concesión.
 * Permite modificar el nombre de concesión y estado activo/inactivo.
 * @package App\Livewire\ConcessionsType
 * @author Eduardo Galindo
 * @version 1.0.0
 */

/**
 * Se actualiza el componente de edición de tipos de concesión para incluir
 * el uso de transacciones de base de datos y manejo de errores, además de incluir el registro de auditoría.
 * Se agregan las políticas de autorización para controlar el acceso a la edición de tipos de concesión.
 * @author Julio Flores
 * @version 1.0.1
 * @since 10/29/2025
 */

class Edit extends Component
{
    public ConcessionType $concessionType;
    public $concessionTypeId;
    public $name;
    public $is_active = true;

    protected function rules()
    {
        $request = new UpdateConcessionTypeRequest();
        $request->concessionTypeId = $this->concessionTypeId;
        return $request->rules();
    }

    protected function messages()
    {
        return (new UpdateConcessionTypeRequest())->messages();
    }

    public function mount(ConcessionType $concessionType)
    {
        $this->authorize('update', ConcessionType::class);
        $this->concessionTypeId = $concessionType->id;
        $this->concessionType = $concessionType;
        $this->fill([
            'name' => $concessionType->name,
            'is_active' => $concessionType->is_active,
        ]);
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $before = $this->concessionType->toArray();

                $this->concessionType->update([
                    ...$this->only('name', 'is_active'),
                    'updated_by' => Auth::id(),
                ]);

                $after = $this->concessionType->fresh()->toArray();
                $this->concessionType->audit('concession_types.update', $before, $after, true);
            });

            session()->flash('success', 'Tipo de concesión actualizado exitosamente.');
            return redirect()->route('concessions-type.index');

        } catch (\Throwable $e) {
            $this->concessionType->audit(
                'concession_types.update',
                null,
                null,
                false,
                $e->getMessage()
            );

            session()->flash('error', 'Ocurrió un error al actualizar el tipo de concesión.');
        }
        throw $e;
    }

    public function render()
    {
        return view('livewire.concessions-type.edit')
            ->layout('layouts.app');
    }
}
