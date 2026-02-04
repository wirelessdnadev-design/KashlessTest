<?php

namespace App\Livewire\ProductCategories;

use App\Models\ProductCategory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para listar categorías de productos con paginación.
 * Muestra las categorías ordenadas por fecha de creación en orden descendente.
 * Permite configurar el número de elementos por página mediante la propiedad $perPage.
 * Utiliza la vista 'livewire.categories.index' para renderizar la lista.
 * @package App\Livewire\Categories
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * 10/21/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego el policy de deactivate en la funcion mount y la funcion deactivate
 * y se acambio de message a success en el session flash
 */
class Index extends Component
{
    use WithPagination;

    protected $perPage = 10;

    public function mount()
    {
        $this->authorize('view', ProductCategory::class);
    }

    public function getCategories()
    {
        return ProductCategory::query()
            ->with(['creator:id,name'])
            ->orderByDesc('is_active')
            ->orderByDesc('created_at')
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.product-categories.index', ['categories' => $this->getCategories(),])->layout('layouts.app');
    }

    public $confirmingDeactivate = false;
    public $categoryToDeactivate;

    public function confirmDeactivate(ProductCategory $categoryId)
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

                $hasActiveProducts = $category->products()
                    ->where('is_active', true)
                    ->exists();

                if ($hasActiveProducts) {
                    session()->flash('error', 'No se puede desactivar la categoría porque tiene productos activos.');
                    $this->confirmingDeactivate = false;
                    $this->categoryToDeactivate = null;
                    return;
                }

                $category->update(['is_active' => false]);

                $after = $category->fresh()->toArray();
                $category->audit('product_categories.deactivate', $before, $after, true);

                session()->flash('success', 'Categoría de producto desactivada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->categoryToDeactivate))
                $this->categoryToDeactivate->audit('product_categories.deactivate', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al desactivar la categoría.');
        }

        $this->confirmingDeactivate = false;
        $this->categoryToDeactivate = null;
    }

}
