<?php

namespace App\Livewire\Tournaments;

use Livewire\Component;
use App\Models\Tournament;
use App\Models\Customer;
use App\Models\SportsCategory;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateTournamentRequest;

/**
 * Componente Livewire para editar torneos.
 * @package App\Livewire\Tournaments
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-16
 */
class Edit extends Component
{
    public $tournamentId;
    public $name;
    public $customer_id;
    public $category_id;
    public $business_unit_id;
    public $type;
    public $start_date;
    public $end_date;
    public $status;

    public $customers = [];
    public $categories = [];
    public $businessUnits = [];

    public $availableTypes = [
        'INTERNO' => 'Interno',
        'EXTERNO' => 'Externo'
    ];

    public $availableStatuses = [
        'PENDIENTE'  => 'Pendiente',
        'ACTIVO'     => 'Activo',
        'FINALIZADO' => 'Finalizado',
        'CANCELADO'  => 'Cancelado'
    ];

    public string $customerSearch = '';
    public bool $showCustomerDropdown = false;
    public $filteredCustomers = [];

    public function mount($tournament)
    {
        $tournamentModel = Tournament::findOrFail($tournament);
        $this->authorize('update', $tournamentModel);

        $this->tournamentId = $tournamentModel->id;
        $this->name = $tournamentModel->name;
        $this->customer_id = $tournamentModel->customer_id;
        $this->category_id = $tournamentModel->category_id;
        $this->business_unit_id = $tournamentModel->business_unit_id;
        $this->type = $tournamentModel->type;
        $this->start_date = $tournamentModel->start_date?->format('Y-m-d');
        $this->end_date = $tournamentModel->end_date?->format('Y-m-d');
        $this->status = $tournamentModel->status;

        if ($this->customer_id) {
            $customer = Customer::find($this->customer_id);
            if ($customer) {
                $this->customerSearch = $customer->full_name;
            }
        }

        $this->customers = Customer::where(function($q) {
            $q->where('id', $this->customer_id);
        })
            ->orderBy('full_name')
            ->get();

        $this->categories = SportsCategory::forUserComplexRelated()
            ->where('is_active', true)
            ->orWhere('id', $this->business_unit_id)
            ->orderBy('name')
            ->get();

        $this->businessUnits = BusinessUnit::where(function($q) {
            $q->forUserComplex()
                ->where('is_active', true)
                ->orWhere('id', $this->business_unit_id);
        })
            ->orderBy('name')
            ->get();
    }

    public function updatedType()
    {
        if ($this->type === 'INTERNO') {
            $this->customer_id = null;
            $this->customerSearch = '';
        }
    }

    public function updatedCustomerSearch()
    {
        if (strlen($this->customerSearch) >= 2) {
            $this->filteredCustomers = Customer::where(function($q) {
                $q->where('full_name', 'like', "%{$this->customerSearch}%")
                    ->orWhere('phone', 'like', "%{$this->customerSearch}%")
                    ->orWhere('email', 'like', "%{$this->customerSearch}%");
            })
                ->orderBy('full_name')
                ->limit(20)
                ->get();
            $this->showCustomerDropdown = true;
        } else {
            $this->filteredCustomers = Customer::orderBy('full_name')->limit(10)->get();
            $this->showCustomerDropdown = false;
        }
    }

    public function selectCustomer($customerId)
    {
        $customer = Customer::find($customerId);
        if ($customer) {
            $this->customer_id = $customerId;
            $this->customerSearch = $customer->full_name;
            $this->showCustomerDropdown = false;
        }
    }

    public function clearCustomer()
    {
        $this->customer_id = null;
        $this->customerSearch = '';
        $this->showCustomerDropdown = false;
    }

    public function rules()
    {
        $request = new UpdateTournamentRequest();
        $request->merge([
            'type' => $this->type,
            'customer_id' => $this->customer_id,
        ]);
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateTournamentRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $tournament = Tournament::findOrFail($this->tournamentId);
                $before = $tournament->toArray();

                $tournament->update([
                    ...$this->only([
                        'name',
                        'customer_id',
                        'category_id',
                        'business_unit_id',
                        'type',
                        'start_date',
                        'end_date',
                        'status'
                    ]),
                    'updated_by' => auth()->id(),
                ]);

                $after = $tournament->fresh()->toArray();
                $tournament->audit('tournaments.update', $before, $after, true);
                session()->flash('success', 'Torneo actualizado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($tournament))
                $tournament->audit('tournaments.update', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al actualizar el torneo.');
        }

        return redirect()->route('tournaments.index');
    }

    public function render()
    {
        return view('livewire.tournaments.edit')->layout('layouts.app');
    }
}
