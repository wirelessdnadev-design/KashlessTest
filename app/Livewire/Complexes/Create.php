<?php

namespace App\Livewire\Complexes;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Complex;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreComplexRequest;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para la creación de un nuevo complejo.
 *
 * Permite capturar los datos de un complejo, validar la información
 * y guardar un nuevo registro en la base de datos.
 * También maneja la carga de archivos para el logo del complejo.
 *
 * Variables principales:
 * - $name, $code, $slug, $phone, $address, $email, $tax: campos del complejo.
 * - $is_active: indica si el complejo está activo por defecto.
 * - $logo: almacena temporalmente el archivo de imagen subido.
 *
 * Funciones principales:
 * - rules(): retorna las reglas de validación del formulario.
 * - updatedName($value): actualiza automáticamente el slug al cambiar el nombre.
 * - save(): valida los datos, guarda el complejo y la imagen en storage y redirige.
 * - render(): retorna la vista de creación del complejo.
 */

/**
 * 10/21/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el policy de create en la funcion mount
 *  y se acambio de message a success en el session flash
 */

/**
 * 10/23/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego messages() para los mensajes de validacion personalizados
 */


class Create extends Component
{
    use WithFileUploads;

    public $name;
    public $code;
    public $slug;
    public $phone;
    public $address;
    public $email;
    public $tax;
    public $is_active = true;
    public $logo;

    public function mount(){
        $this->authorize('create', Complex::class);
    }

    public function rules()
    {
        return (new StoreComplexRequest())->rules();
    }

    public function messages()
    {
        return (new StoreComplexRequest())->messages();
    }
    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $logo_url = $this->logo ? $this->logo->store('logos', 'public') : null;

                $complex = Complex::create([
                    ...$this->only(['name', 'phone', 'address', 'email', 'tax']),
                    'code'       => Str::upper(Str::random(32)),
                    'slug'       => $this->slug,
                    'is_active'  => $this->is_active,
                    'logo_url'   => $logo_url,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
                $complex->audit('complexes.create', null, $complex->toArray(), true);

                session()->flash('success', 'Complejo creado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($complex))
                $complex->audit('complexes.create', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al crear el complejo.');
        }

        return redirect()->route('complexes.index');
    }

    public function removeLogo()
    {
        $this->reset('logo');
    }

    public function render()
    {
        return view('livewire.complexes.create', [
        ])->layout('layouts.app');
    }
}
