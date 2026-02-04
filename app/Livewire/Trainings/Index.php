<?php

namespace App\Livewire\Trainings;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Training;
use App\Models\Group;
use App\Models\PlayingField;

/**
 * Componente Livewire para listar y filtrar entrenamientos.
 * Permite paginación y filtrado por grupo, cancha y estado.
 * @package App\Livewire\Trainings
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-10
 */
class Index extends Component
{
    use WithPagination;

    protected $perPage = 10;

    public $filter_group = '';
    public $filter_playing_field = '';
    public $filter_status = '';
    public $filter_date_from = '';
    public $filter_date_to = '';

    protected $queryString = [
        'filter_group',
        'filter_playing_field',
        'filter_status',
        'filter_date_from',
        'filter_date_to',
    ];

    public function mount()
    {
        $this->authorize('view', Training::class);
    }

    public function updatingFilterGroup()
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
            'filter_group',
            'filter_playing_field',
            'filter_status',
            'filter_date_from',
            'filter_date_to',
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $groups = Group::with('category')
            ->whereHas('category', function ($q) {
                $q->forUserComplexRelated();
            })
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $playingFields = PlayingField::orderBy('name')
        ->forUserComplexRelated()
        ->get();

        $trainings = Training::with([
            'group.category',
            'playingField',
            'creator',
            'updater'
        ])
            ->whereHas('group.category', function ($q) {
                $q->forUserComplexRelated();
            })
            ->when($this->filter_group, fn ($q) =>
            $q->where('group_id', $this->filter_group)
            )
            ->when($this->filter_playing_field, fn ($q) =>
            $q->where('playing_field_id', $this->filter_playing_field)
            )
            ->when($this->filter_status, fn ($q) =>
            $q->where('status', $this->filter_status)
            )
            ->when($this->filter_date_from, fn ($q) =>
            $q->where('training_date', '>=', $this->filter_date_from)
            )
            ->when($this->filter_date_to, fn ($q) =>
            $q->where('training_date', '<=', $this->filter_date_to)
            )
            ->orderBy('training_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate($this->perPage);

        return view('livewire.trainings.index', [
            'trainings' => $trainings,
            'groups' => $groups,
            'playingFields' => $playingFields,
        ])->layout('layouts.app');
    }
}
