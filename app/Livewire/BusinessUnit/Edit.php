<?php

namespace App\Livewire\BusinessUnit;

use App\Http\Requests\UpdateBusinessUnitRequest;
use App\Models\BusinessType;
use App\Models\BusinessUnit;
use App\Models\Complex;
use App\Traits\FiltersByComplex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Componente Livewire para editar una unidad de negocio.
 * Este componente maneja la lógica de edición de una unidad de negocio,
 * incluyendo la validación de datos mediante UpdateBusinessUnitRequest y la carga de archivos(imagen).
 * redirecciona a la lista de unidades de negocio tras una actualización exitosa.
 * Muestra mensajes de éxito utilizando sesiones.
 * @package App\Livewire\BusinessUnit
 * @author Julio Flores
 * @since 2025-10-13
 * @version 1.0.1
 */
/**
 * Se actualiza el componente de edición de unidades de negocio para incluir
 * el uso de transacciones de base de datos y manejo de errores, ademas de inlcuir el registro de auditoria.
 * Se agrega el policie de autorización para controlar el acceso a la edición de unidades de negocio basado en roles y permisos.
 * @since 10/28/2025
 * @author Julio Flores
 * @version 1.0.1
 */
class Edit extends Component
{
    use FiltersByComplex;
    use WithFileUploads;

    public $businessUnit;
    public $name;
    public $business_type_id;
    public $store_number;
    public $slug;
    public $phone;
    public $email;
    public $complex_id;
    public $is_active   = true;
    public $logo        = null;
    public $currentLogoUrl;
    public $userScopeLevel;


    public function mount(BusinessUnit $businessUnit)
    {
        $this->authorize('update', BusinessUnit::class);
        $this->businessUnit     = $businessUnit;
        $this->name             = $businessUnit->name;
        $this->slug             = $businessUnit->slug;
        $this->business_type_id = $businessUnit->business_type_id;
        $this->store_number     = $businessUnit->store_number;
        $this->is_active        = $businessUnit->is_active;
        $this->phone            = $businessUnit->phone;
        $this->email            = $businessUnit->email;
        $this->complex_id       = $businessUnit->complex_id;
        $this->logo             =  null;
        $this->currentLogoUrl   = $businessUnit->logo_url;
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none') {
            $this->complex_id = self::getUserComplexId();
        }
    }

    public function removeLogo()
    {
        $this->logo = null;
        $this->currentLogoUrl = null;
    }
    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function rules()
    {
        $request = new UpdateBusinessUnitRequest();
        $request->businessUnit = $this->businessUnit;
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateBusinessUnitRequest())->messages();
    }

    public function update()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $businessUnit = $this->businessUnit;
                $before = $businessUnit->toArray();

                $logo_url = $this->businessUnit->logo_url;
                if ($this->logo) {
                    if ($businessUnit->logo_url && Storage::disk('public')->exists($businessUnit->logo_url)) {
                        Storage::disk('public')->delete($businessUnit->logo_url);
                    }
                    $logo_url = $this->logo->store('logos', 'public');
                }
                $businessUnit->update([
                    ...$this->only('name', 'complex_id', 'business_type_id', 'store_number', 'phone', 'email'),
                    'is_active'         => $this->is_active,
                    'logo_url'          => $logo_url,
                    'slug'              => $this->slug = Str::slug($this->name),
                    'updated_by'        => Auth::id(),
                ]);

                $after = $businessUnit->fresh()->toArray();
                $businessUnit->audit('business_units.update', $before, $after, true);

                session()->flash('success', 'La unidad de negocio se ha actualizado correctamente.');
                return redirect(route('business-unit.index'));
            });
        }
        catch (\Throwable $e) {
            $this->businessUnit->audit(
                'business_units.update',
                null,
                null,
                false,
                $e->getMessage()
            );
            session()->flash('error', 'Ocurrió un error al actualizar la unidad de negocio.');
            throw $e;
        }
    }

    public function render()
    {
        $complexes = Complex::applyScope()
            ->where('is_active', true)
            ->get();

        return view('livewire.business-unit.edit', [
            'businessTypes' => BusinessType::where('is_active', true)->get(),
            'complexes'     => $complexes,
        ])->layout('layouts.app') ;
    }
}
