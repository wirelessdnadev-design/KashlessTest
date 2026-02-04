<?php

namespace App\Livewire\FieldRentals;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\FieldRental;
use App\Models\Customer;
use App\Models\PlayingField;

/**
 * Componente Livewire para listar y filtrar rentas de canchas.
 * Permite paginación y filtrado por cliente, cancha y estado.
 * @package App\Livewire\FieldRentals
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-11
 */
class Index extends Component
{
    use WithPagination;

    protected $perPage = 10;

    public $filter_customer = '';
    public $filter_playing_field = '';
    public $filter_status = '';
    public $filter_date_from = '';
    public $filter_date_to = '';
    public $filter_payment_status = '';

    protected $queryString = [
        'filter_customer',
        'filter_playing_field',
        'filter_status',
        'filter_date_from',
        'filter_date_to',
        'filter_payment_status',
    ];

    public function mount()
    {
        $this->authorize('view', FieldRental::class);
    }

    public function updatingFilterCustomer()
    {
        $this->resetPage();
    }

    public function updatingFilterPlayingField()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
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
            'filter_playing_field',
            'filter_status',
            'filter_date_from',
            'filter_date_to',
            'filter_payment_status',
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $customers = Customer::orderBy('full_name')
            ->get();

        $playingFields = PlayingField::forUserComplexRelated()
            ->orderBy('name')
            ->get();

        $rentals = FieldRental::with([
            'customer',
            'playingField',
            'serviceSale',
            'creator',
            'updater'
        ])
            ->whereHas('playingField', function ($q) {
                $q->forUserComplexRelated();
            })
            ->when($this->filter_customer, fn($q) =>
            $q->where('customer_id', $this->filter_customer)
            )
            ->when($this->filter_playing_field, fn($q) =>
            $q->where('playing_field_id', $this->filter_playing_field)
            )
            ->when($this->filter_status, fn($q) =>
            $q->where('status', $this->filter_status)
            )
            ->when($this->filter_date_from, fn($q) =>
            $q->where('date', '>=', $this->filter_date_from)
            )
            ->when($this->filter_date_to, fn($q) =>
            $q->where('date', '<=', $this->filter_date_to)
            )
            ->when($this->filter_payment_status === 'paid', fn($q) =>
            $q->whereNotNull('service_sale_id')
            )
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate($this->perPage);

        return view('livewire.field-rentals.index', [
            'rentals' => $rentals,
            'customers' => $customers,
            'playingFields' => $playingFields,
        ])->layout('layouts.app');
    }
}
