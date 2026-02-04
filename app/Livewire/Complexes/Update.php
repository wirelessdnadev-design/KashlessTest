<?php

namespace App\Livewire\Complexes;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Complex;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UpdateComplexRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para la edición de un complejo existente.
 *
 * Permite cargar los datos de un complejo existente, mostrar su información
 * en un formulario, actualizar los campos, manejar la carga de un nuevo logo
 * y eliminar la imagen anterior si se reemplaza.
 *
 * Variables principales:
 * - $complex: instancia del complejo a editar.
 * - $name, $slug, $phone, $address, $email, $tax: campos editables del complejo.
 * - $is_active: indica si el complejo está activo.
 * - $logo: archivo de imagen temporal cargado para reemplazar el logo.
 *
 * Funciones principales:
 * - mount(Complex $complex): inicializa el componente con los datos del complejo.
 * - rules(): retorna las reglas de validación para la actualización.
 * - updatedName($value): actualiza automáticamente el slug al cambiar el nombre.
 * - update(): valida los datos, actualiza el registro y gestiona la imagen.
 * - render(): retorna la vista de edición del complejo con los datos cargados.
 */

/**
 * 10/21/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el policy de update en la funcion mount
 *  y se acambio de message a success en el session flash
 */

/**
 * 10/23/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego messages() para los mensajes de validacion personalizados
 * se agrego el envio del id del complejo al UpdateComplexRequest para la validacion unica
 */

/**
 * 11/01/2025
 * author Ian Labrada
 * version 1.0.2
 * se agregaron los mensajes de validacion personalizados y se actualizo el metodo rules para enviar el id del complejo
 */

/**
 * 12/11/2025
 * author Ian Labrada
 * version 1.0.3
 * se agrego el originalmente activo para saber si bloquear el input estado para que no pueda desactivar desde la vista edit
 */

class Update extends Component
{
    use WithFileUploads;

    public Complex $complex;
    public $complexId;
    public $name;
    protected $slug;
    public $phone;
    public $address;
    public $email;
    public $tax;
    public $is_active;
    public $logo;
    public bool $onlyTaxEditable = false;
    public bool $originally_active;

    public function mount(Complex $complex)
    {
        $this->complex   = $complex;
        $this->authorize('update', $complex);
        $this->complexId = $complex->id;
        $this->name      = $complex->name;
        $this->slug      = $complex->slug;
        $this->phone     = $complex->phone;
        $this->address   = $complex->address;
        $this->email     = $complex->email;
        $this->tax       = $complex->tax;
        $this->is_active = $complex->is_active;
        $this->logo      = null;
        $this->originally_active = $this->is_active;
        $userScope               = auth()->user()->getScopeLevel();
        $this->onlyTaxEditable   = $userScope === 'complex';
    }

    public function toggleActive()
    {
        if (! $this->originally_active)
            $this->is_active = ! $this->is_active;
    }

    public function rules()
    {
        $request = (new UpdateComplexRequest());
        $request->complexId = $this->complexId;
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateComplexRequest())->messages();
    }

    public function update()
    {
        $this->validate();
        $this->slug = Str::slug($this->name);

        try {
            DB::transaction(function () {
                $complex = $this->complex;
                $before = $complex->toArray();

                $logo_url = $complex->logo_url;
                if ($this->logo) {
                    if ($complex->logo_url && Storage::exists($complex->logo_url))
                        Storage::delete($complex->logo_url);
                    $logo_url = $this->logo->store('logos', 'public');
                }
                $complex->update([
                    ...$this->only(['name', 'phone', 'address', 'email', 'tax', 'is_active']),
                    'slug' => $this->slug,
                    'logo_url'   => $logo_url,
                    'updated_by' => Auth::id(),
                ]);

                $after = $complex->fresh()->toArray();
                $complex->audit('complexes.update', $before, $after, true);

                session()->flash('success', 'Complejo actualizado correctamente!');
            });
        } catch (\Throwable $e) {
            $this->complex->audit('complexes.update', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al actualizar el complejo.');
        }

        return $this->redirect(route('complexes.index'));
    }

    public function removeLogo()
    {
        $this->reset('logo');
    }

    public function render()
    {
        return view('livewire.complexes.update', [
            'complex' => $this->complex
        ])->layout('layouts.app');
    }
}
