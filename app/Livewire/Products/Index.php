<?php

namespace App\Livewire\Products;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;
use App\Models\Concession;

/**
 * Componente Livewire para el listado de productos.
 * Permite filtrar por concesion y categoría, paginar y desactivar productos con auditoría y transacciones.
 * Author: Ian Labrada
 * Version: 1.0.0
 * Fecha: 2025-11-03
 */

class Index extends Component
{
    use WithPagination;

    public $filter_status = '';
    public $filter_concession = '';

    public $confirmingDeactivate = false;
    public $productToDeactivate;

    protected $queryString = ['filter_status', 'filter_concession'];
    protected $perPage = 10;

    public function mount()
    {
        $this->authorize('view', Product::class);
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterConcession()
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();
        $products = Product::with(['category', 'creator:id,name', 'concession:id,name'])
            ->applyProductScope()
            ->when($this->filter_status, function ($q) {
                if ($this->filter_status === 'active') {
                    $q->where('is_active', true);
                } elseif ($this->filter_status === 'inactive') {
                    $q->where('is_active', false);
                }
            })
            ->when($this->filter_concession, fn($q) => $q->where('concession_id', $this->filter_concession)
            )
            ->orderBy('is_active', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);
        $concessions = Concession::query()
            ->forUserComplex()
            ->when($user->userProfile?->concession_id, function ($q) use ($user) {
                $q->orWhere('id', $user->userProfile->concession_id);
            })
            ->orderBy('created_at', 'desc')
            ->get(['id', 'name']);

        return view('livewire.products.index', [
            'products' => $products,
            'concessions' => $concessions,
        ])->layout('layouts.app');

    }

        public function confirmDeactivate($productId)
    {
        $this->productToDeactivate = Product::find($productId);
        $this->confirmingDeactivate = true;
    }

    public function deactivate()
    {
        if (!$this->productToDeactivate) {
            return;
        }
        try {
            DB::transaction(function () {
                $product = $this->productToDeactivate;
                $before = $product->toArray();

                $product->update(['is_active' => false]);
                $after = $product->fresh()->toArray();

                $product->audit('products.deactivate', $before, $after, true);

                session()->flash('success', 'Producto desactivado correctamente!');
            });
        } catch (\Throwable $e) {
            if ($this->productToDeactivate) {
                $this->productToDeactivate->audit('products.deactivate', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al desactivar el producto.');
        }

        $this->confirmingDeactivate = false;
        $this->productToDeactivate = null;
    }
}

