<?php

namespace App\Livewire\Tournaments;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Tournament;
use App\Models\Customer;
use App\Models\SportsCategory;

/**
 * Componente Livewire para listar y filtrar torneos.
 * @package App\Livewire\Tournaments
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-16
 */
class Index extends Component
{
    use WithPagination;

    protected $perPage = 10;

    public $filter_customer = '';
    public $filter_category = '';
    public $filter_type = '';
    public $filter_status = '';
    public $filter_payment_status = '';
    public $filter_date_from = '';
    public $filter_date_to = '';

    protected $queryString = [
        'filter_customer',
        'filter_category',
        'filter_type',
        'filter_status',
        'filter_payment_status',
        'filter_date_from',
        'filter_date_to',
    ];

    public function mount()
    {
        $this->authorize('view', Tournament::class);
    }

    public function updatingFilterCustomer()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function updatingFilterType()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterPaymentStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterDateFrom()
    {
        $this->resetPage();
    }

    public function updatingFilterDateTo()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset([
            'filter_customer',
            'filter_category',
            'filter_type',
            'filter_status',
            'filter_payment_status',
            'filter_date_from',
            'filter_date_to',
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $customers  = Customer::orderBy('full_name')->get();
        $categories = SportsCategory::forUserComplexRelated()
            ->orderBy('created_at', 'desc')
            ->get();

        $tournaments = Tournament::with([
            'customer',
            'category',
            'businessUnit',
            'serviceSale',
            'creator',
            'updater'
        ])
            ->forUserComplexRelated()
            ->when($this->filter_customer, fn($q) =>
            $q->where('customer_id', $this->filter_customer)
            )
            ->when($this->filter_category, fn($q) =>
            $q->where('category_id', $this->filter_category)
            )
            ->when($this->filter_type, fn($q) =>
            $q->where('type', $this->filter_type)
            )
            ->when($this->filter_status, fn($q) =>
            $q->where('status', $this->filter_status)
            )
            ->when($this->filter_payment_status === 'paid', fn($q) =>
            $q->whereNotNull('service_sale_id')
            )
            ->when($this->filter_payment_status === 'unpaid', fn($q) =>
            $q->whereNull('service_sale_id')
            )
            ->when($this->filter_date_from, fn($q) =>
            $q->where('start_date', '>=', $this->filter_date_from)
            )
            ->when($this->filter_date_to, fn($q) =>
            $q->where('end_date', '<=', $this->filter_date_to)
            )
            ->orderBy('start_date', 'desc')
            ->orderBy('name', 'asc')
            ->paginate($this->perPage);

        return view('livewire.tournaments.index', [
            'tournaments' => $tournaments,
            'customers' => $customers,
            'categories' => $categories,
        ])->layout('layouts.app');
    }
}
