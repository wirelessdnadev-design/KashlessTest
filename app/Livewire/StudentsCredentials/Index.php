<?php

namespace App\Livewire\StudentsCredentials;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Credential;
use App\Models\BusinessUnit;

/**
 * Componente para listar y administrar credenciales de niños (alumnos y jugadores)
 *
 * @package App\Livewire\StudentsCredentials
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
    public $filter_kid_type = '';

    protected $queryString = [
        'search',
        'filter_year',
        'filter_status',
        'filter_business_unit',
        'filter_kid_type',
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
    public function updatingFilterKidType()      { $this->resetPage(); }

    public function clearFilters()
    {
        $this->reset(['search', 'filter_year', 'filter_status', 'filter_business_unit', 'filter_kid_type']);
        $this->resetPage();
    }

    public function render()
    {
        $businessUnits = BusinessUnit::applyScope()
            ->where('is_active', true)
            ->get();

        $credentials = Credential::with([
            'kid.customer',
            'kid.businessUnit',
            'kid.groupRelation'
        ])
            ->whereHas('kid', function ($q) {
                $q->forUserComplexRelated();
            })
            ->whereNotNull('kid_id')
            ->when($this->search, function($q) {
                $q->whereHas('kid', fn($kid) =>
                $kid->where('full_name', 'like', "%{$this->search}%")
                );
            })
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
            ->when($this->filter_kid_type, fn($q) =>
            $q->whereHas('kid', fn($query) =>
            $query->where('type', $this->filter_kid_type)
            )
            )
            ->orderBy('year', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        $currentYear = $this->filter_year ?: now()->year;
        $stats = [
            'total' => Credential::forYear($currentYear)->forKids()->count(),
            'pending' => Credential::forYear($currentYear)->forKids()->pending()->count(),
            'paid' => Credential::forYear($currentYear)->forKids()->paid()->count(),
            'alumnos' => Credential::forYear($currentYear)
                ->whereHas('kid', fn($q) => $q->where('type', 'ALUMNO'))
                ->count(),
            'jugadores' => Credential::forYear($currentYear)
                ->whereHas('kid', fn($q) => $q->where('type', 'JUGADOR'))
                ->count(),
            'total_amount' => Credential::forYear($currentYear)->forKids()->paid()->sum('amount'),
        ];

        return view('livewire.students-credentials.index', [
            'credentials' => $credentials,
            'businessUnits' => $businessUnits,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
