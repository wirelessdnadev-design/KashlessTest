<?php

namespace App\Livewire\Roles;

use App\Models\UserProfile;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para listar, buscar y desactivar roles.
 * Permite paginación, búsqueda y confirmación de desactivación de roles.
 * @package App\Livewire\Roles
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * @author Ian Labrada
 *  Se agrego la auditoria y se agrego validacion de que no tenga usarios activos con el rol a desactivar
 * @version 1.0.0
 * @date 6/11/2025
 */

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    protected string $layout = 'components.layouts.app';

    public $confirmingDeactivate = false;
    public $roleToDeactivate;

    public function mount()
    {
        $this->authorize('view', Role::class);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDeactivate(Role $roleId)
    {
        $this->roleToDeactivate = $roleId;
        $this->confirmingDeactivate = true;
    }
    public function deactivate()
    {
        if (!$this->roleToDeactivate)
            return;

        try {
            DB::transaction(function () {
                $role = $this->roleToDeactivate;

                $hasActiveUsers = UserProfile::where('role_id', $role->id)
                    ->where('is_active', true)
                    ->exists();

                if ($hasActiveUsers) {
                    session()->flash('error', 'No se puede desactivar el rol porque tiene usuarios activos asignados.');
                    $this->confirmingDeactivate = false;
                    $this->roleToDeactivate = null;
                    return;
                }

                $before = $role->toArray();

                $role->update([
                    'is_active' => false,
                    'updated_by' => auth()->id(),
                ]);

                $after = $role->fresh()->toArray();

                if (method_exists($role, 'audit')) {
                    $role->audit('roles.deactivate', $before, $after, true);
                }

                session()->flash('message', 'Rol desactivado correctamente!');
            });
        } catch (\Throwable $e) {
            if ($this->roleToDeactivate && method_exists($this->roleToDeactivate, 'audit'))
                $this->roleToDeactivate->audit('roles.deactivate', null, null, false, $e->getMessage());

            session()->flash('error', 'Ocurrió un error al desactivar el rol.');
        }

        $this->confirmingDeactivate = false;
        $this->roleToDeactivate = null;
    }

    public function render()
    {
        $roles = Role::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', "%{$this->search}%");
            })
            ->paginate(10);

        return view('livewire.roles.index', [
            'roles' => $roles,
        ])->layout('layouts.app');
    }
}
