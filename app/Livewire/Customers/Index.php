<?php

namespace App\Livewire\Customers;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Customer;
use App\Models\BusinessUnit;

/**
 * Componente Livewire para listar, buscar, filtrar.
 * Permite paginación,y búsqueda por nombre, numero de telefono o correo .
 * @package App\Livewire\Customers
 * @author Ian
 * @version 1.0.0
 */

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_business_unit = '';
    protected $queryString = [
        'search',
        'filter_business_unit',
    ];
    protected $perPage = 10;
    public function mount()
    {
        $this->authorize('view', Customer::class);
    }

    public function updatingSearch()              { $this->resetPage(); }
    public function updatingFilterBusinessUnit()  { $this->resetPage(); }

    public function render()
    {
        $businessUnits = BusinessUnit::all();
        $search        = $this->search;
        $filterBU      = $this->filter_business_unit;

        $customers = Customer::with('businessUnit')
            ->where(function ($q) use ($search) {
                if ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                }
            })
            ->when($filterBU, fn ($q) =>
            $q->where('business_unit_id', $filterBU)
            )
            ->paginate($this->perPage);

        return view('livewire.customers.index', [
            'customers'      => $customers,
            'businessUnits'  => $businessUnits,
        ])->layout('layouts.app');
    }

}
