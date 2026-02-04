<?php

namespace App\Livewire\Teams;

use App\Http\Requests\UpdateTeamsRequest;
use App\Models\Teams;
use Livewire\Component;
use App\Models\Customer;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Componente Livewire para editar un equipo existente.
 * Maneja la validación de datos, para la actualización de los datos del equipo.
 * Verifica los permisos del usuario para editar un equipo y filtra las unidades de negocio según
 * el complejo o unidad de negocio del usuario
 * además de registrar la auditoría correspondiente.
 *
 * @package App\Livewire\Teams
 * @author Julio Flores
 * @version 1.0.0
 * @date 16/12/2025
 */
class Edit extends Component
{
    public Teams $team;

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
        return (new UpdateTeamsRequest($this->team->id))->rules();
    }

    public function messages()
    {
        return (new UpdateTeamsRequest($this->team->id))->messages();
    }

    public function mount(Teams $team)
    {
        $this->authorize('update', Teams::class);

        $this->team = $team;
        $this->name = $team->name;
        $this->representative_id = $team->representative_id;
        $this->sub_representative_id = $team->sub_representative_id;
        $this->business_unit_id = $team->business_unit_id;
        $this->is_active = $team->is_active;

        $this->businessUnits = BusinessUnit::forUserComplex()
            ->where('is_active', true)
            ->get();

        if ($this->representative_id) {
            $this->selectedRepresentative = Customer::find($this->representative_id);
        }

        if ($this->sub_representative_id) {
            $this->selectedSubRepresentative = Customer::find($this->sub_representative_id);
        }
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

    public function update()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $before = $this->team->toArray();

                $this->team->update([
                    'name' => $this->name,
                    'representative_id' => $this->representative_id,
                    'sub_representative_id' => $this->sub_representative_id ?: null,
                    'business_unit_id' => $this->business_unit_id,
                    'is_active' => $this->is_active,
                    'updated_by' => Auth::id(),
                ]);

                $after = $this->team->fresh()->toArray();
                $this->team->audit('teams.update', $before, $after, true);
            });

            session()->flash('success', 'Equipo actualizado exitosamente.');
            return redirect()->route('teams.index');

        } catch (\Throwable $e) {
            if (isset($this->team)) {
                $this->team->audit('teams.update', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Error al actualizar el equipo');
        }
        return redirect()->route('teams.index');
    }

    public function render()
    {
        $representativeSearchResults = $this->getRepresentativeSearchResults();
        $subRepresentativeSearchResults = $this->getSubRepresentativeSearchResults();

        return view('livewire.teams.edit', [
            'businessUnits' => $this->businessUnits,
            'representativeSearchResults' => $representativeSearchResults,
            'subRepresentativeSearchResults' => $subRepresentativeSearchResults,
        ])->layout('layouts.app');
    }
}
