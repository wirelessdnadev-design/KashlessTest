<?php

namespace App\Livewire\ServiceCategories;

use App\Models\ServiceCategory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para listar categorías de servicios con paginación y relación con tipo de unidad de negocio.
 * Muestra las categorías ordenadas por fecha de creación en orden descendente.
 * Permite configurar el número de elementos por página mediante la propiedad $perPage.
 * Utiliza la vista 'livewire.service_categories.index' para renderizar la lista.
 * @package App\Livewire\ServiceCategories
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * 10/21/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el policy de deactivate en la funcion mount
 *  y se acambio de message a success en el session flash
 */

class Index extends Component
{
    use WithPagination;

    protected $perPage = 10;

    public function mount()
    {
        $this->authorize('view', ServiceCategory::class);
    }

    public function getCategories()
    {
        return ServiceCategory::query()
            ->with([
                'businessType:id,name',
                'creator:id,name'
            ])
            ->orderByDesc('is_active')
            ->orderByDesc('created_at')
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.service_categories.index', [
            'categories' => $this->getCategories(),
        ])->layout('layouts.app');
    }

    public $confirmingDeactivate = false;
    public $categoryToDeactivate;

    public function confirmDeactivate(ServiceCategory $categoryId)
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
                $hasActiveServices = $category->services()
                    ->where('is_active', true)
                    ->exists();

                if ($hasActiveServices) {
                    session()->flash('error', 'No se puede desactivar la categoría porque tiene servicios activos.');
                    $this->confirmingDeactivate = false;
                    $this->categoryToDeactivate = null;
                    return;
                }

                $category->update(['is_active' => false]);
                $after = $category->fresh()->toArray();

                $category->audit('service-category.deactivate', $before, $after, true);

                session()->flash('success', 'Categoría de servicio desactivada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->categoryToDeactivate))
                $this->categoryToDeactivate->audit('service-category.deactivate', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al desactivar la categoría de servicio.');
        }

        $this->confirmingDeactivate = false;
        $this->categoryToDeactivate = null;
    }
}
