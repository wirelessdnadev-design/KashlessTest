<?php

namespace App\Livewire\ConcessionsType;

use App\Http\Requests\StoreConcessionTypeRequest;
use App\Models\ConcessionType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Componente Livewire 'Create' para crear un nuevo tipo de concesión.
 * Permite crear tipos de concesión con nombre y estado activo/inactivo.
 * @package App\Livewire\ConcessionsType
 * @author Eduardo Galindo
 * @version 1.0.0
 */

/**
 * Se actualiza el componente de creación de tipos de concesión para incluir el uso de
 * transacciones de base de datos y manejo de errores, además de incluir el registro de auditoría.
 * Se agregan las políticas de autorización para controlar el acceso a la creación de tipos de concesión.
 * @author Julio Flores
 * @version 1.0.1
 * @since 10/29/2025
 */
class Create extends Component
{
    public $name;
    public $is_active = true;

    public function mount()
    {
        $this->authorize('create', ConcessionType::class);
    }
    protected function rules()
    {
        return (new StoreConcessionTypeRequest())->rules();
    }

    protected function messages()
    {
        return (new StoreConcessionTypeRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $concessionType = ConcessionType::create([
                    ...$this->only('name', 'is_active'),
                    'code' => Str::upper(Str::random(32)),
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
                $after = $concessionType->toArray();
                $concessionType->audit('concession_types.create', null, $after, true);
            });
            session()->flash('success', 'Tipo de concesión creado exitosamente.');
            return redirect()->route('concessions-type.index');
        } catch (\Throwable $e) {
            if(isset($concessionType)){
                $concessionType->audit('concession_types.create', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al crear el tipo de concesión.');
        }
        throw $e;
    }

    public function render()
    {
        return view('livewire.concessions-type.create')->layout('layouts.app');
    }
}
