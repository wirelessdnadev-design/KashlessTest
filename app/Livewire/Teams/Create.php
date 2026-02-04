<?php

namespace App\Livewire\Teams;

use App\Http\Requests\StoreTeamsRequest;
use App\Models\Teams;
use Livewire\Component;
use App\Models\Customer;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Componente Livewire para crear un nuevo equipo.
 * Maneja la validación de datos, la creación del equipo y la selección de
 * representante y sub-representante.
 * Verifica los permisos del usuario para crear un equipo y aplica filtros según
 * el complejo o unidad de negocio del usuario
 * además de registrar la auditoría correspondiente.
 *
 * @package App\Livewire\Teams
 * @author Julio Flores
 * @version 1.0.0
 * @date 16/12/2025
 */
class Create extends Component
{
    public $name;
    public $representative_id;
    public $sub_representative_id;
    public $business_unit_id;
    public $businessUnits = [];
    public $is_active = true;


    public $searchRepresentative = '';
    public $searchSubRepresentative = '';
    public $showRepresentativeResults = false;
    public $showSubRepresentativeResults = false;


    public $selectedRepresentative = null;
    public $selectedSubRepresentative = null;

    public function rules()
    {
        return (new StoreTeamsRequest())->rules();
    }

    public function messages()
    {
        return (new StoreTeamsRequest())->messages();
    }

    public function mount()
    {
        $this->authorize('create', Teams::class);
        $this->businessUnits = BusinessUnit::forUserComplex()->where('is_active', true)->get();
    }

    public function updatedSearchRepresentative()
    {
        $this->showRepresentativeResults = !empty($this->searchRepresentative);
    }

    public function updatedSearchSubRepresentative()
    {
        $this->showSubRepresentativeResults = !empty($this->searchSubRepresentative);
    }

    public function selectRepresentative($customerId)
    {
        $customer = Customer::find($customerId);

        if ($customer) {
            $this->representative_id = $customer->id;
            $this->selectedRepresentative = $customer;
            $this->searchRepresentative = $customer->full_name;
            $this->showRepresentativeResults = false;

            // Si el sub-representante es el mismo, limpiar
            if ($this->sub_representative_id === $customerId) {
                $this->clearSubRepresentative();
            }
        }
    }

    public function selectSubRepresentative($customerId)
    {

        if ($this->representative_id === $customerId) {
            session()->flash('error', 'El sub-representante no puede ser el mismo que el representante.');
            return;
        }

        $customer = Customer::find($customerId);

        if ($customer) {
            $this->sub_representative_id = $customer->id;
            $this->selectedSubRepresentative = $customer;
            $this->searchSubRepresentative = $customer->full_name;
            $this->showSubRepresentativeResults = false;
        }
    }

    public function clearRepresentative()
    {
        $this->representative_id = null;
        $this->selectedRepresentative = null;
        $this->searchRepresentative = '';
        $this->showRepresentativeResults = false;
    }

    public function clearSubRepresentative()
    {
        $this->sub_representative_id = null;
        $this->selectedSubRepresentative = null;
        $this->searchSubRepresentative = '';
        $this->showSubRepresentativeResults = false;
    }

    public function getRepresentativeSearchResults()
    {
        if (empty($this->searchRepresentative) || strlen($this->searchRepresentative) < 2) {
            return collect([]);
        }

        return Customer::where('full_name', 'like', "%{$this->searchRepresentative}%")
            ->orWhere('email', 'like', "%{$this->searchRepresentative}%")
            ->orWhere('phone', 'like', "%{$this->searchRepresentative}%")
            ->orderBy('full_name')
            ->limit(10)
            ->get();
    }

    public function getSubRepresentativeSearchResults()
    {
        if (empty($this->searchSubRepresentative) || strlen($this->searchSubRepresentative) < 2) {
            return collect([]);
        }

        return Customer::where('full_name', 'like', "%{$this->searchSubRepresentative}%")
            ->orWhere('email', 'like', "%{$this->searchSubRepresentative}%")
            ->orWhere('phone', 'like', "%{$this->searchSubRepresentative}%")
            ->where('id', '!=', $this->representative_id)
            ->orderBy('full_name')
            ->limit(10)
            ->get();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $team = Teams::create([
                    'name' => $this->name,
                    'representative_id' => $this->representative_id,
                    'sub_representative_id' => $this->sub_representative_id ?: null,
                    'business_unit_id' => $this->business_unit_id,
                    'is_active' => $this->is_active,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $after = $team->toArray();
                $team->audit('teams.create', null, $after, true);
            });

            session()->flash('success', 'Equipo creado exitosamente.');
            return redirect()->route('teams.index');

        } catch (\Throwable $e) {
            if (isset($team))
                $team->audit('teams.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Error al crear el equipo');
        }
        return redirect()->route('teams.index');
    }

    public function render()
    {
        $representativeSearchResults = $this->getRepresentativeSearchResults();
        $subRepresentativeSearchResults = $this->getSubRepresentativeSearchResults();

        return view('livewire.teams.create', [
            'businessUnits' => $this->businessUnits,
            'representativeSearchResults' => $representativeSearchResults,
            'subRepresentativeSearchResults' => $subRepresentativeSearchResults,
        ])->layout('layouts.app');
    }
}
