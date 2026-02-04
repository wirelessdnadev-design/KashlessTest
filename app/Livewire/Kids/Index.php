<?php

namespace App\Livewire\Kids;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Kid;
use App\Models\BusinessUnit;
use App\Models\Group;
use App\Models\Customer;

/**
 * Componente Livewire para listar, buscar y filtrar niños.
 * Permite paginación y búsqueda por nombre, filtrado por unidad de negocio,
 * grupo, tipo (alumno/jugador), género y estado activo.
 *
 * @package App\Livewire\Kids
 * @author Ian
 * @version 1.0.0
 */

/**
 * Agregando scope de unidad de negocio a las consultas de BusinessUnit y Group
 * para que solo se muestren las unidades y grupos relacionados con la unidad de negocio del usuario autenticado.
 * @author Ian Labrada
 * @version 1.0.1
 * @date 2024-12-09
 */
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_business_unit = '';
    public $filter_group = '';
    public $filter_type = '';
    public $filter_gender = '';
    public $filter_status = '';
    public $filter_customer = '';

    protected $queryString = [
        'search',
        'filter_business_unit',
        'filter_group',
        'filter_type',
        'filter_gender',
        'filter_status',
        'filter_customer',
    ];

    protected $perPage = 10;

    public function mount()
    {
        $this->authorize('view', Kid::class);
    }

    public function updatingSearch()                { $this->resetPage(); }
    public function updatingFilterBusinessUnit()    { $this->resetPage(); }
    public function updatingFilterGroup()           { $this->resetPage(); }
    public function updatingFilterType()            { $this->resetPage(); }
    public function updatingFilterGender()          { $this->resetPage(); }
    public function updatingFilterStatus()          { $this->resetPage(); }
    public function updatingFilterCustomer()        { $this->resetPage(); }

    public function clearFilters()
    {
        $this->reset([
            'search',
            'filter_business_unit',
            'filter_group',
            'filter_type',
            'filter_gender',
            'filter_status',
            'filter_customer',
        ]);
        $this->resetPage();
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
        $customers = Customer::select('id', 'full_name')
            ->orderBy('full_name')
            ->get();

        $search = $this->search;
        $filterBU = $this->filter_business_unit;
        $filterGroup = $this->filter_group;
        $filterType = $this->filter_type;
        $filterGender = $this->filter_gender;
        $filterStatus = $this->filter_status;
        $filterCustomer = $this->filter_customer;

        $kids = Kid::with([
            'customer:id,full_name',
            'businessUnit:id,name',
            'groupRelation:id,name'
        ])
            ->forUserComplexRelated()
            ->where(function ($q) use ($search) {
                if ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('emergency_phone', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($query) use ($search) {
                            $query->where('full_name', 'like', "%{$search}%");
                            $query->orWhere('phone', 'like', "%{$search}%");
                        });
                }
            })
            ->when($filterBU, fn ($q) =>
            $q->where('business_unit_id', $filterBU)
            )
            ->when($filterGroup, fn ($q) =>
            $q->where('group', $filterGroup)
            )
            ->when($filterType, fn ($q) =>
            $q->where('type', $filterType)
            )
            ->when($filterGender, fn ($q) =>
            $q->where('gender', $filterGender)
            )
            ->when($filterStatus !== '', fn ($q) =>
            $q->where('is_active', $filterStatus)
            )
            ->when($filterCustomer, fn ($q) =>
            $q->where('customer_id', $filterCustomer)
            )
            ->orderBy('full_name')
            ->paginate($this->perPage);

        return view('livewire.kids.index', [
            'kids' => $kids,
            'businessUnits' => $businessUnits,
            'groups' => $groups,
            'customers' => $customers,
        ])->layout('layouts.app');
    }

    public $confirmingDeactivate = false;
    public $kidToDeactivate;

    public function confirmDeactivate(Kid $kidId)
    {
        $this->kidToDeactivate = $kidId;
        $this->confirmingDeactivate = true;
    }

    public function deactivate()
    {
        if (!$this->kidToDeactivate)
            return;

        try {
            DB::transaction(function () {
                $kid = $this->kidToDeactivate;
                $before = $kid->toArray();
                $kid->update(['is_active' => false]);
                $after = $kid->fresh()->toArray();

                $kid->audit('kids.deactivate', $before, $after, true);

                session()->flash('success', 'Niño desactivado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->kidToDeactivate))
                $this->kidToDeactivate->audit('kids.deactivate', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al desactivar el niño.');
        }

        $this->confirmingDeactivate = false;
        $this->kidToDeactivate = null;
    }
}
