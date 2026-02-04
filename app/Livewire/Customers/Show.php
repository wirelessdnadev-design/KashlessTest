<?php

namespace App\Livewire\Customers;

use Livewire\Component;
use App\Models\Customer;
use App\Models\Kid;
use App\Models\Tournament;

/**
 * Componente para mostrar el detalle de un cliente
 * Muestra información del cliente, sus hijos inscritos y torneos organizados
 * @package App\Livewire\Customers
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-22
 */
class Show extends Component
{
    protected $limit = 3;
    public $customerId;
    public $customer;
    public $kids = [];
    public $organizedTournaments = [];
    public $activeTab            = 'kids';

    public function mount($customer)
    {
        $this->customer = Customer::with(['businessUnit', 'creator', 'updater'])
            ->findOrFail($customer);

        $this->authorize('view', $this->customer);

        $this->customerId = $this->customer->id;

        $this->loadKids();
        $this->loadOrganizedTournaments();
    }

    public function loadKids()
    {
        $this->kids = Kid::with([
            'groupRelation',
            'businessUnit',
            'studentInscription',
            'reinscriptions' => function($q) {
                $q->orderBy('year', 'desc')->limit($this->limit);
            },
            'monthlies' => function($q) {
                $q->orderBy('period', 'desc')->limit($this->limit);
            }
        ])
            ->where('customer_id', $this->customerId)
            ->where('type', 'ALUMNO')
            ->orderBy('full_name')
            ->get();
    }

    public function loadOrganizedTournaments()
    {
        $this->organizedTournaments = Tournament::with([
            'category',
            'businessUnit',
            'serviceSale'
        ])
            ->where('customer_id', $this->customerId)
            ->where('type', 'EXTERNO')
            ->orderBy('start_date', 'desc')
            ->get();
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.customers.show')->layout('layouts.app');
    }
}
