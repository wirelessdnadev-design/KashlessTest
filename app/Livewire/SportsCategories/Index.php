<?php

namespace App\Livewire\SportsCategories;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SportsCategory;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para listar categorías deportivas con paginación.
 * @package App\Livewire\SportsCategories
 * @author Ian
 * @version 1.0.0
 * @date 2024-03-12
 */

class Index extends Component
{
    use WithPagination;

    protected $perPage = 10;

    public function mount()
    {
        $this->authorize('view', SportsCategory::class);
    }

    public function render()
    {
        $sportsCategories = SportsCategory::with(['businessUnit', 'creator', 'updater'])->forUserComplexRelated()
            ->orderBy('is_active', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.sports-categories.index', [
            'sportsCategories' => $sportsCategories,
        ])->layout('layouts.app');
    }

    public $confirmingDeactivate = false;
    public $categoryToDeactivate;

    public function confirmDeactivate(SportsCategory $categoryId)
    {
        $this->categoryToDeactivate = $categoryId;
        $this->confirmingDeactivate = true;
    }

    public function deactivate()
    {
        if (!$this->categoryToDeactivate)
            return;

        try {
            DB::transaction(function () {
                $category = $this->categoryToDeactivate;

                $before = $category->toArray();

                $hasActiveGroups = $category->groups()
                    ->where('is_active', true)
                    ->exists();

                if ($hasActiveGroups) {
                    session()->flash('error', 'No se puede desactivar la categoría porque tiene grupos activos asociados.');
                    $this->confirmingDeactivate = false;
                    $this->categoryToDeactivate = null;
                    return;
                }
                $category->update(['is_active' => false]);
                $after = $category->fresh()->toArray();

                $category->audit('sports-categories.deactivate', $before, $after, true);

                session()->flash('success', 'Categoría deportiva desactivada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->categoryToDeactivate))
                $this->categoryToDeactivate->audit('sports-categories.deactivate', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al desactivar la categoría deportiva.');
        }

        $this->confirmingDeactivate = false;
        $this->categoryToDeactivate = null;
    }
}
