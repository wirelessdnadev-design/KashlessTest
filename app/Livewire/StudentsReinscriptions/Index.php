<?php

namespace App\Livewire\StudentsReinscriptions;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\StudentReinscription;
use App\Models\BusinessUnit;

/**
 * Componente para listar y administrar reinscripciones de alumnos
 *
 * @package App\Livewire\StudentsReinscriptions
 * @author Ian
 * @version 1.0.0
 * @date 2025-12-09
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
        $this->authorize('view', StudentReinscription::class);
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

        $reinscriptions = StudentReinscription::with([
            'kid.customer',
            'kid.businessUnit',
            'kid.groupRelation'
        ])
            ->whereHas('kid', function ($q) {
                $q->forUserComplexRelated();
            })
            ->when($this->search, fn($q) =>
            $q->whereHas('kid', fn($query) =>
            $query->where('full_name', 'like', "%{$this->search}%")
            )
            )
            ->when($this->filter_year, fn($q) =>
            $q->where('year', $this->filter_year)
            )
            ->when($this->filter_status, fn($q) =>
            $q->where('status', $this->filter_status)
            )
            ->when($this->filter_business_unit, fn($q) =>
            $q->whereHas('kid', fn($query) =>
            $query->where('business_unit_id', $this->filter_business_unit)
            )
            )
            ->orderBy('expires_at', 'desc')
            ->paginate($this->perPage);

        $stats = [
            'total' => StudentReinscription::forYear($this->filter_year ?: now()->year)->count(),
            'pending' => StudentReinscription::forYear($this->filter_year ?: now()->year)->pending()->count(),
            'paid' => StudentReinscription::forYear($this->filter_year ?: now()->year)->paid()->count(),
            'total_amount' => StudentReinscription::forYear($this->filter_year ?: now()->year)->paid()->sum('amount'),
        ];

        return view('livewire.students-reinscriptions.index', [
            'reinscriptions' => $reinscriptions,
            'businessUnits' => $businessUnits,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
