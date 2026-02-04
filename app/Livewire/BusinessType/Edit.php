<?php

namespace App\Livewire\BusinessType;

use App\Http\Requests\StoreBusinessTypeRequest;
use App\Http\Requests\UpdateBusinessTypeRequest;
use App\Models\BusinessType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/**
 * Componente Livewire para editar un tipo de unidad de negocio.
 * el componente recibe el ID del tipo de unidad de negocio a editar y carga sus datos en el formulario.
 * Utiliza la request StoreBusinessTypeRequest para la validación de los datos.
 * Redirecciona a la lista de tipos de unidades de negocio tras una actualización exitosa.
 * Muestra mensajes de éxito utilizando sesiones.
 * @package App\Livewire\BusinessType
 * @author Julio Flores
 * @version 1.0.0
 */

/**
 * 10/28/2025
 * @author Julio Flores
 * @version 1.0.1
 * Se actualiza el componente de edición de tipos de unidades de negocio para incluir
 * el uso de transacciones de base de datos y manejo de errores, ademas de inlcuir el registro de auditoria.
 * Se agregan el policie de autorización para controlar el acceso a la edición de tipos de unidades de negocio
 */
class Edit extends Component
{
    public $businessTypeId;
    public $name;
    public $is_active = true;

    public function mount($id)
    {
        $this->authorize('update', BusinessType::class);
        $this->businessTypeId = $id;
        $businessType = BusinessType::findOrFail($id);

        $this->name = $businessType->name;
        $this->is_active =$businessType->is_active;
    }

    public function messages()
    {
        return (new UpdateBusinessTypeRequest())->messages();
    }

    public function rules()
    {
        $request = new UpdateBusinessTypeRequest();
        $request->businessTypeId = $this->businessTypeId;
        return $request->rules();    }

    public function update()
    {
        $validated = $this->validate();
        $businessType = null;
        $before = null;
        try {
            DB::transaction(function () use (&$businessType, &$before, $validated) {
                $businessType = BusinessType::findOrFail($this->businessTypeId);
                $before = $businessType->toArray();
                $businessType->update([
                    ...$this->only('name', 'is_active'),
                    'updated_by' => Auth::id(),
                ]);

                $after = $businessType->fresh()->toArray();
                $businessType->audit('business_types.update', $before, $after, true);
            });

            session()->flash('success', 'Tipo de Unidad de negocio actualizado correctamente.');
            return redirect()->route('business-type.index');

        } catch (\Throwable $e) {
            if ($businessType) {
                $businessType->audit(
                    'business_types.update',
                    $before,
                    null,
                    false,
                    $e->getMessage()
                );
            }
            session()->flash('error', 'Ocurrió un error al actualizar el Tipo de Unidad de negocio.');
            return redirect()->route('business-type.edit', ['id' => $this->businessTypeId]);
        }
    }
    public function render()
    {
        return view('livewire.business-type.edit',[])->layout('layouts.app');
    }
}
