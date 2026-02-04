<?php

namespace App\Livewire\BusinessType;

use App\Http\Requests\StoreBusinessTypeRequest;
use App\Models\BusinessType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Illuminate\Support\Str;

/**
 * Componente Livewire para crear un nuevo tipo de negocio.
 * Permite a los usuarios ingresar detalles del tipo de negocio y guardarlos en la base de datos.
 * Utiliza StoreBusinessTypeRequest para la validación de datos.
 * Redirecciona a la lista de tipos de negocio tras una creación exitosa.
 * Maneja mensajes de éxito mediante sesiones.
 * @package App\Livewire\BusinessType
 * @author Julio Flores
 * @version 1.0.0
 */

/**
 * 10/28/2025
 * @author Julio Flores
 * @version 1.0.1
 * Se actualiza el componente de creación de tipos de negocio para incluir el uso de transacciones de base de datos
 * y manejo de errores, ademas de inlcuir el registro de auditoria.
 * Se agregan el policie de autorización para controlar el acceso a la creación de tipos de negocio
 */
class Create extends Component
{
    public $name;
    public $is_active = true;

    public function mount()
    {
        $this->authorize('create', BusinessType::class);
    }

    public function rules ()
    {
        return (new StoreBusinessTypeRequest())->rules ();
    }

    public function messages()
    {
        return (new StoreBusinessTypeRequest())->messages();
    }

    public function save()
    {
        $validated = $this->validate ();

        try {
            DB::transaction(function () use ($validated) {
                $businessType = BusinessType::create([
                    ...$this->only('name', 'is_active'),
                        'code'       => Str::upper(Str::random(32)),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                ]);

            $before = null;
            $after = $businessType->toArray();
            $businessType->audit('business_types.create', $before, $after, true);

            });

            session()->flash('success', 'Tipo Unidad de negocio creado correctamente.');
            return redirect()->route('business-type.index');

        } catch (\Throwable $e) {
            if (isset($businessType)) {
                $businessType->audit('business_types.create', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al crear el tipo de negocio');
            return;
        }
    }

    public function render()
    {
        return view('livewire.business-type.create',[])->layout('layouts.app');
    }
}
