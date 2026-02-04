<?php

namespace App\Livewire\Tournaments;

use Livewire\Component;
use App\Models\Tournament;
use App\Models\Customer;
use App\Models\SportsCategory;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreTournamentRequest;

/**
 * Componente Livewire para crear torneos.
 * @package App\Livewire\Tournaments
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-16
 */
class Create extends Component
{
    protected $limitCustomers = 10;

    public $name;
    public $customer_id;
    public $category_id;
    public $business_unit_id;
    public $type = 'INTERNO';
    public $start_date;
    public $end_date;
    public $status = 'PENDIENTE';

    public $customers = [];
    public $categories = [];
    public $businessUnits = [];

    public $availableTypes = [
        'INTERNO' => 'Interno',
        'EXTERNO' => 'Externo'
    ];

    public $availableStatuses = [
        'PENDIENTE' => 'Pendiente',
        'ACTIVO' => 'Activo',
        'FINALIZADO' => 'Finalizado',
        'CANCELADO' => 'Cancelado'
    ];

    public string $customerSearch = '';
    public bool $showCustomerDropdown = false;
    public $filteredCustomers = [];

    public function mount()
    {
        $this->authorize('create', Tournament::class);

        $this->customers = Customer::orderBy('full_name')
            ->limit($this->limitCustomers)
            ->get();

        $this->categories = SportsCategory::forUserComplexRelated()
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $this->businessUnits = BusinessUnit::forUserComplex()
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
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
                ->limit($this->limitCustomers)
                ->get();
            $this->showCustomerDropdown = true;
        } else {
            $this->filteredCustomers = Customer::orderBy('full_name')->limit($this->limitCustomers)->get();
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
        $request = new StoreTournamentRequest();
        $request->merge([
            'type' => $this->type,
            'customer_id' => $this->customer_id,
        ]);
        return $request->rules();
    }

    public function messages()
    {
        return (new StoreTournamentRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $tournament = Tournament::create([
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
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $tournament->audit('tournaments.create', null, $tournament->toArray(), true);
                session()->flash('success', 'Torneo creado correctamente!');
            });
        } catch (\Throwable $e) {
            if(isset($tournament))
                $tournament->audit('tournaments.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear el torneo.');
        }

        return redirect()->route('tournaments.index');
    }

    public function render()
    {
        return view('livewire.tournaments.create')->layout('layouts.app');
    }
}
