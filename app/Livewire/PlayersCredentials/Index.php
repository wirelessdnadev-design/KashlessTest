<?php

namespace App\Livewire\PlayersCredentials;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Credential;
use App\Models\BusinessUnit;

/**
 * Componente Livewire para gestionar y mostrar las credenciales de jugadores(fut 7).
 * con funcionalidades de búsqueda, filtrado por diferentes criterios
 * (años, estado de pago y Unidad de Negocio) y paginación.
 *
 * @package App\Livewire\PlayersCredentials
 * @author Julio Flores
 * @version 1.0.0
 * @date 2025-12-12
 */
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_year = '';
    public $filter_status = '';
    public $filter_business_unit = '';

    protected $queryString = [
        'search',
        'filter_year',
        'filter_status',
        'filter_business_unit',
    ];

    protected $perPage = 15;

    public function mount()
    {
        $this->authorize('view', Credential::class);
    }

    public function updatingSearch()             { $this->resetPage(); }
    public function updatingFilterYear()         { $this->resetPage(); }
    public function updatingFilterStatus()       { $this->resetPage(); }
    public function updatingFilterBusinessUnit() { $this->resetPage(); }

    public function clearFilters()
    {
        $this->reset(['search', 'filter_year', 'filter_status', 'filter_business_unit']);
        $this->resetPage();
    }

    public function render()
    {
        $businessUnits = BusinessUnit::applyScope()
            ->where('is_active', true)
            ->get();

        $credentials = Credential::with([
            'customer.businessUnit'
        ])
            ->whereHas('customer', function ($q) {
                $q->forUserComplexRelated();
            })

            ->whereNotNull('customer_id')
            ->whereNull('kid_id')

            ->when($this->search, function($q) {
                $q->whereHas('customer', fn($customer) =>
                $customer->where('full_name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%")
                    ->orWhere('phone', 'like', "%{$this->search}%")
                );
            })

            ->when($this->filter_year, fn($q) =>
            $q->where('year', $this->filter_year)
            )

            ->when($this->filter_status, fn($q) =>
            $q->where('status', $this->filter_status)
            )

            ->when($this->filter_business_unit, fn($q) =>
            $q->whereHas('customer', fn($query) =>
            $query->where('business_unit_id', $this->filter_business_unit)
            ))

            ->orderBy('year', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        $currentYear = $this->filter_year ?: now()->year;
        $statsBaseQuery = Credential::forYear($currentYear)
            ->forCustomers()
            ->whereHas('customer', function($q) {
                $q->forUserComplexRelated();
            });

        $stats = [
            'total' => (clone $statsBaseQuery)->count(),
            'pending' => (clone $statsBaseQuery)->pending()->count(),
            'paid' => (clone $statsBaseQuery)->paid()->count(),
            'total_amount' => (clone $statsBaseQuery)->paid()->sum('amount'),
            'jugadores' => (clone $statsBaseQuery)->count(),
        ];

        return view('livewire.players-credentials.index', [
            'credentials' => $credentials,
            'businessUnits' => $businessUnits,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
