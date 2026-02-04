<?php

namespace App\Livewire\Services;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para el listado de servicios.
 * Permite filtrar por estado y categoría, paginar y desactivar servicios con auditoría y transacciones.
 * Author: Ian Labrada
 * Version: 1.0.0
 * Fecha: 2025-10-30
 */

class Index extends Component
{
    use WithPagination;

    public $filter_status   = '';
    public $filter_category = '';

    public $confirmingDeactivate = false;
    public $serviceToDeactivate;

    protected $queryString = ['filter_status', 'filter_category'];

    public function mount()
    {
        $this->authorize('view', Service::class);
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.services.index', [
            'services' => Service::with('category')
                ->applyServiceScope()
                ->when($this->filter_status !== '', fn($q) =>
                $q->where('is_active', $this->filter_status === 'active')
                )
                ->when($this->filter_category, fn($q) =>
                $q->where('category_id', $this->filter_category)
                )
                ->orderByDesc('is_active')
                ->orderByDesc('created_at')
                ->paginate(10),
            'categories' => ServiceCategory::visibleByUser(auth()->user())->get(),
        ])->layout('layouts.app');
    }

    public function confirmDeactivate($serviceId)
    {
        $this->serviceToDeactivate = Service::find($serviceId);
        $this->confirmingDeactivate = true;
    }

    public function deactivate()
    {
        if (!$this->serviceToDeactivate)
            return;

        try {
            DB::transaction(function () {
                $service = $this->serviceToDeactivate;
                $before = $service->toArray();

                $service->update(['is_active' => false]);
                $after = $service->fresh()->toArray();

                $service->audit('services.deactivate', $before, $after, true);

                session()->flash('success', 'Servicio desactivado correctamente!');
            });
        } catch (\Throwable $e) {
            if ($this->serviceToDeactivate)
                $this->serviceToDeactivate->audit('services.deactivate', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al desactivar el servicio.');
        }

        $this->confirmingDeactivate = false;
        $this->serviceToDeactivate = null;
    }
}
