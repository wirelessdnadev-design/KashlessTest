<?php

namespace App\Livewire\StudentsInscriptions;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\StudentInscription;
use App\Models\BusinessUnit;

/**
 * Componente para listar inscripciones de alumnos
 * @package App\Livewire\StudentsInscriptions
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-22
 */
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_status = '';
    public $filter_business_unit = '';
    public $filter_date_from = '';
    public $filter_date_to = '';

    protected $queryString = [
        'search',
        'filter_status',
        'filter_business_unit',
        'filter_date_from',
        'filter_date_to',
    ];

    protected $perPage = 15;

    public function mount()
    {
        $this->authorize('view', StudentInscription::class);
    }

    public function updatingSearch()             { $this->resetPage(); }
    public function updatingFilterStatus()       { $this->resetPage(); }
    public function updatingFilterBusinessUnit() { $this->resetPage(); }
    public function updatingFilterDateFrom()     { $this->resetPage(); }
    public function updatingFilterDateTo()       { $this->resetPage(); }

    public function clearFilters()
    {
        $this->reset([
            'search',
            'filter_status',
            'filter_business_unit',
            'filter_date_from',
            'filter_date_to'
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $businessUnits = BusinessUnit::applyScope()
            ->where('is_active', true)
            ->get();

        $inscriptions = StudentInscription::with([
            'kid.customer',
            'kid.businessUnit',
            'kid.groupRelation',
            'serviceSale'
        ])
            ->whereHas('kid', function ($q) {
                $q->forUserComplexRelated();
            })
            ->when($this->search, fn($q) =>
            $q->whereHas('kid', fn($query) =>
            $query->where('full_name', 'like', "%{$this->search}%")
            )
            )
            ->when($this->filter_status, fn($q) =>
            $q->where('status', $this->filter_status)
            )
            ->when($this->filter_business_unit, fn($q) =>
            $q->whereHas('kid', fn($query) =>
            $query->where('business_unit_id', $this->filter_business_unit)
            )
            )
            ->when($this->filter_date_from, fn($q) =>
            $q->where('enrolled_at', '>=', $this->filter_date_from)
            )
            ->when($this->filter_date_to, fn($q) =>
            $q->where('enrolled_at', '<=', $this->filter_date_to)
            )
            ->orderBy('enrolled_at', 'desc')
            ->paginate($this->perPage);

        $stats = [
            'total' => StudentInscription::whereHas('kid', fn($q) => $q->forUserComplexRelated())->count(),
            'pending' => StudentInscription::whereHas('kid', fn($q) => $q->forUserComplexRelated())->pending()->count(),
            'paid' => StudentInscription::whereHas('kid', fn($q) => $q->forUserComplexRelated())->paid()->count(),
            'total_amount' => StudentInscription::whereHas('kid', fn($q) => $q->forUserComplexRelated())->paid()->sum('amount'),
        ];

        return view('livewire.students-inscriptions.index', [
            'inscriptions' => $inscriptions,
            'businessUnits' => $businessUnits,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
