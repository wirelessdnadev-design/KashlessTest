<?php

namespace App\Livewire\StudentsMonthlies;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\StudentMonthly;
use App\Models\BusinessUnit;
use App\Models\Group;

/**
 * Componente para listar y administrar mensualidades de alumnos
 *
 * @package App\Livewire\StudentsMonthlies
 * @author Ian
 * @version 1.0.0
 * @date 2025-12-09
 */
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_period = '';
    public $filter_status = '';
    public $filter_business_unit = '';
    public $filter_group = '';

    protected $queryString = [
        'search',
        'filter_period',
        'filter_status',
        'filter_business_unit',
        'filter_group',
    ];

    protected $perPage = 15;

    public function mount()
    {
        $this->authorize('view', StudentMonthly::class);
    }

    public function updatingSearch()             { $this->resetPage(); }
    public function updatingFilterPeriod()       { $this->resetPage(); }
    public function updatingFilterStatus()       { $this->resetPage(); }
    public function updatingFilterBusinessUnit() { $this->resetPage(); }
    public function updatingFilterGroup()        { $this->resetPage(); }

    public function clearFilters()
    {
        $this->reset(['search', 'filter_period', 'filter_status', 'filter_business_unit', 'filter_group']);
        $this->resetPage();
    }

    public function markAsExpired()
    {
        try {
            $count = StudentMonthly::where('status', 'PENDIENTE')
                ->where('expires_at', '<', now())
                ->update(['status' => 'VENCIDA']);

            session()->flash('success', "Se marcaron {$count} mensualidades como vencidas.");
        } catch (\Throwable $e) {
            session()->flash('error', 'Ocurrió un error al actualizar las mensualidades.');
        }
    }

    public function render()
    {
        $businessUnits = BusinessUnit::applyScope()
            ->where('is_active', true)
            ->get();

        $groups = Group::where('is_active', true)
            ->whereHas('category', function ($q) {
                $q->forUserComplexRelated();
            })
            ->orderBy('name')
            ->get();

        $monthlies = StudentMonthly::with([
            'kid.customer',
            'kid.businessUnit',
            'group'
        ])
            ->whereHas('kid', function ($q) {
                $q->forUserComplexRelated();
            })
            ->when($this->search, fn($q) =>
            $q->whereHas('kid', fn($query) =>
            $query->where('full_name', 'like', "%{$this->search}%")
            )
            )
            ->when($this->filter_period, fn($q) =>
            $q->where('period', $this->filter_period)
            )
            ->when($this->filter_status, fn($q) =>
            $q->where('status', $this->filter_status)
            )
            ->when($this->filter_business_unit, fn($q) =>
            $q->whereHas('kid', fn($query) =>
            $query->where('business_unit_id', $this->filter_business_unit)
            )
            )
            ->when($this->filter_group, fn($q) =>
            $q->where('group_id', $this->filter_group)
            )
            ->orderBy('period', 'desc')
            ->orderBy('expires_at', 'desc')
            ->paginate($this->perPage);

        $currentPeriod = $this->filter_period ?: now()->format('Y-m');
        $stats = [
            'total' => StudentMonthly::forPeriod($currentPeriod)->count(),
            'pending' => StudentMonthly::forPeriod($currentPeriod)->pending()->count(),
            'paid' => StudentMonthly::forPeriod($currentPeriod)->paid()->count(),
            'expired' => StudentMonthly::forPeriod($currentPeriod)->expired()->count(),
            'total_amount' => StudentMonthly::forPeriod($currentPeriod)->paid()->sum('amount'),
            'pending_amount' => StudentMonthly::forPeriod($currentPeriod)->pending()->sum('amount'),
        ];

        return view('livewire.students-monthlies.index', [
            'monthlies' => $monthlies,
            'businessUnits' => $businessUnits,
            'groups' => $groups,
            'stats' => $stats,
        ])->layout('layouts.app');
    }
}
