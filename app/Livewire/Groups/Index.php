<?php

namespace App\Livewire\Groups;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Group;
use App\Models\SportsCategory;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para listar,y filtrar grupos.
 * Permite paginación filtrado por categoría deportiva.
 * @package App\Livewire\Groups
 * @author Ian
 * @version 1.0.0
 * @date 2024-03-12
 */
class Index extends Component
{
    use WithPagination;

    protected $perPage = 10;
    public $filter_category = '';

    protected $queryString = [
        'filter_category',
    ];

    public function mount()
    {
        $this->authorize('view', Group::class);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        $sportsCategories = SportsCategory::forUserComplexRelated()->orderBy('name')->get();
        $filterCategory = $this->filter_category;

        $groups = Group::with(['category', 'coach', 'creator', 'updater'])
            ->whereHas('category', function ($q) {
                $q->forUserComplexRelated();
            })
            ->when($filterCategory, fn ($q) =>
            $q->where('category_id', $filterCategory)
            )
            ->orderBy('is_active', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.groups.index', [
            'groups' => $groups,
            'sportsCategories' => $sportsCategories,
        ])->layout('layouts.app');
    }

    public $confirmingDeactivate = false;
    public $groupToDeactivate;

    public function confirmDeactivate(Group $groupId)
    {
        $this->groupToDeactivate = $groupId;
        $this->confirmingDeactivate = true;
    }

    public function deactivate()
    {
        if (!$this->groupToDeactivate)
            return;

        try {
            DB::transaction(function () {
                $group = $this->groupToDeactivate;

                $before = $group->toArray();

                $hasActiveKids = $group->kids()
                    ->where('is_active', true)
                    ->exists();

                if ($hasActiveKids) {
                    session()->flash('error', 'No se puede desactivar el grupo porque tiene niños activos.');
                    $this->confirmingDeactivate = false;
                    $this->groupToDeactivate = null;
                    return;
                }

                $group->update(['is_active' => false]);
                $after = $group->fresh()->toArray();
                $group->audit('groups.deactivate', $before, $after, true);

                session()->flash('success', 'Grupo desactivado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->groupToDeactivate))
                $this->groupToDeactivate->audit('groups.deactivate', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al desactivar el grupo.');
        }

        $this->confirmingDeactivate = false;
        $this->groupToDeactivate = null;
    }
}
