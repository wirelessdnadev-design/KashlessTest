<?php

namespace App\Livewire\PlayingFields;

use App\Http\Requests\StorePlayingFieldRequest;
use App\Models\BusinessUnit;
use App\Models\Complex;
use App\Models\PlayingField;
use App\Traits\FiltersByComplex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Componente Livewire para crear una nueva cancha de juego.
 * Maneja la validación de datos, la creación de la cancha y la asociación con unidades de negocio a través
 * de la tabla pivote.
 * Verifica los permisos del usuario para crear una cancha y aplica filtros según el complejo del usuario
 * además de registrar la auditoría correspondiente.
 * Utiliza la vista 'livewire.playing-fields.create' para renderizar el formulario de creación.
 * @package App\Livewire\PlayingFields
 * @author Julio Flores
 * @version 1.0.0
 * @date 10/12/2025
 */
class Create extends Component
{
    use FiltersByComplex;

    public $name;
    public $slug;
    public $selectedBusinessUnits = [];
    public $businessUnits;
    public $complexes;
    public $is_active = true;
    public $userScopeLevel;
    public $complex_id;

    public function rules ()
    {
        return (new StorePlayingFieldRequest())->rules ();
    }

    public function messages ()
    {
        return (new StorePlayingFieldRequest())->messages ();
    }

    public function mount()
    {
        $this->authorize('create', PlayingField::class);
        $this->userScopeLevel = auth()->user()?->getScopeLevel() ?? 'none';
        if ($this->userScopeLevel !== 'none')
        {
            $this->complex_id = self::getUserComplexId();
        }
        $this->businessUnits = BusinessUnit::forUserComplex()
            ->where('is_active', true)
            ->get();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $cancha = PlayingField::create([
                    'name' => $this->name,
                    'slug' => Str::slug($this->name),
                    'complex_id' => $this->complex_id,
                    'is_active' => $this->is_active,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
                $after = $cancha->toArray();
                $cancha->audit('playing_fields.create', null, $after, true);

                $cancha->businessUnits()->sync($this->selectedBusinessUnits);

            });

            session()->flash('success', 'Cancha creada exitosamente.');
            return redirect()->route('playing-fields.index');

        } catch (\Throwable $e) {
            if(isset($cancha))
                $cancha->audit('playing_fields.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Error al crear la cancha');
        }
        return redirect()->route('playing-fields.index');
    }

    public function render()
    {
        $this->complexes = Complex::applyScope()
            ->where('is_active', true)
            ->get();
        return view('livewire.playing-fields.create', [$this->businessUnits, $this->complexes])->layout('layouts.app');
    }
}
