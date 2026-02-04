<?php

namespace App\Livewire\BusinessUnit;

use App\Http\Requests\StoreBusinessUnitRequest;
use App\Models\BusinessType;
use App\Models\BusinessUnit;
use App\Models\Complex;
use App\Traits\FiltersByComplex;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Componente Livewire para crear una nueva unidad de negocio.
 * Utiliza validaciones definidas en StoreBusinessUnitRequest.
 * Incluye funcionalidad para subir archivos (logo).
 * Redirige a la lista de unidades de negocio tras la creación exitosa de una unidad de negocio.
 * Incluye mensajes de sesión para notificar al usuario sobre el éxito de la operación.
 * @package App\Livewire\BusinessUnit
 * @author Julio Flores
 * @version 1.0.0
 */

/**
 * Se actualiza el componente de creación de unidades de negocio para incluir el uso de transacciones de base de datos
 * y manejo de errores, ademas de inlcuir el registro de auditoria.
 * Se agregan el policie de autorización para controlar el acceso a la creación de unidades de negocio.
 * 10/28/2025
 * @author Julio Flores
 * @version 1.0.1
 */
class Create extends Component
{
    use FiltersByComplex;
    use WithFileUploads;

    public $businessTypes;
    public $complexes;
    public $name;
    public $slug;
    public $complex_id;
    public $business_type_id;
    public $store_number;
    public $phone;
    public $email;
    public $is_active = true;
    public $logo;
    public $userScopeLevel;

    public function rules()
    {
        return (new StoreBusinessUnitRequest())->rules();
    }

    public function messages()
    {
        return (new StoreBusinessUnitRequest())->messages();
    }

    public function mount(){
        $this->authorize('create', BusinessUnit::class);
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none') {
            $this->complex_id = self::getUserComplexId();
        }
    }

    public function save()
    {
        $this->validate();
        try {

            DB::transaction(function () {
                $logo_url = $this->logo ? $this->logo->store('logos', 'public') : null;
                $businessUnit = BusinessUnit::create([
                    ...$this->only('name', 'complex_id', 'business_type_id', 'store_number', 'phone', 'email'),
                    'is_active'         => $this->is_active,
                    'logo_url'          => $logo_url,
                    'slug'              => $this->slug = Str::slug($this->name),
                    'code'              => Str::upper(Str::random(32)),
                    'created_by'        => auth()->id(),
                    'updated_by'        => auth()->id(),
                ]);

                $after = $businessUnit->toArray();
                $businessUnit->audit('business_units.create', null, $after, true);
            });

            session()->flash('success', 'Unidad de negocio creada exitosamente.');
            return redirect()->route('business-unit.index');

        } catch (\Throwable $e) {
            if (isset($businessUnit)) {
                $businessUnit->audit('business_units.create', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al crear la unidad de negocio.');
            throw $e;
        }
    }

    public function removeLogo()
    {
        $this->reset('logo');
    }

    public function render()
    {
        $this->businessTypes = BusinessType::where('is_active', true)->get();
        $this->complexes     = Complex::applyScope()
            ->where('is_active', true)
            ->get();
        return view('livewire.business-unit.create',[
            $this->businessTypes,
            $this->complexes
        ])->layout('layouts.app');
    }
}
