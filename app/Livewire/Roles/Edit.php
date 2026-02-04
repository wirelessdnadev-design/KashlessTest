<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateRoleRequest;
use Illuminate\Support\Str;

/**
 * Componente Livewire para editar un rol existente.
 * Permite actualizar el nombre, estado y permisos de un rol agrupados por módulo.
 * Utiliza UpdateRoleRequest para la validación dinámica de datos (incluyendo el ID del rol).
 * Sincroniza los permisos seleccionados y actualiza el estado/nombre.
 * @package App\Livewire\Roles
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * 10/24/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego la funcion hasUserPermissions para validar si el rol tiene permisos de usuarios
 * y asi permitir asignar/modificar o desactivar roles solo si tiene permisos de usuarios
 */

/**
 * 10/28/2025
 * author Ian Labrada
 * version 1.0.2
 * se actualizo de scope_limited a scope_level para mantener consistencia con el modelo Role
 */

/**
 * 6/11/2025
 * @author Ian Labrada
 * @version 1.0.3
 * se agrego auditoria al actualizar un rol
 */

/**
 * @author Ian Labrada
 * @date 2026-01-27
 * @version 1.0.4
 * se actualizaron los labels de los modulos al español
 */

class Edit extends Component
{
    public $roleId;
    public $name = '';
    public $is_active = true;
    protected $slug;
    public $scope_level = '';
    public $selectedPermissions = [];
    public $assignableRoles = [];
    public $moduleLabels = [
        'users'                     => 'Usuarios',
        'complexes'                 => 'Complejos',
        'business_units'            => 'Unidad de Negocio',
        'concessions'               => 'Concesiones',
        'categories'                => 'Categorías',
        'products'                  => 'Productos',
        'product_categories'        => 'Categorías de Productos',
        'discounts'                 => 'Descuentos',
        'product_inventory'         => 'Inventario de Productos',
        'service_categories'        => 'Categorías de Servicio',
        'services'                  => 'Servicios',
        'business_types'            => 'Tipos de Negocio',
        'concession_types'          => 'Tipos de Concesión',
        'ticket_qrs'                => 'QRS de Tickets',
        'ticket_messages'           => 'Mensajes de Tickets',
        'ticket_policies'           => 'Políticas de Tickets',
        'sports_categories'         => 'Categorías Deportivas',
        'tournament_registrations'  => 'Incripciones a Torneos',
        'team_players'              => 'Jugadores de Equipos',
        'tournament_matches'        => 'Partidos de Torneos',
        'notification_templates'    => 'Notificaciones por evento',
        'notification_campaigns'    => 'Campañas de Notificaciones',
        'reports'                   => 'Reportes',
        'student_reinscriptions'    => 'Reinscripciones de alumnos',
        'student_inscriptions'      => 'Inscripciones de alumnos',
        'student_monthlies'         => 'Mensualidades de alumnos',
        'credentials'               => 'Credenciales',
        'teams'                     => 'Equipos',
        'trainings'                 => 'Entrenamientos',
        'tournaments'               => 'Torneos',
        'team_match_referee_fees'   => 'Arbitajes de partidos de equipos',
        'field_rentals'             => 'Rentas de canchas',
        'playing_fields'            => 'Canchas',
        'system_configurations'     => 'Configuración del sistema',
    ];

    public function mount($role)
    {
        $this->roleId              = $role;
        $roleModel                 = Role::with('permissions')->findOrFail($role);
        $this->authorize('update', $roleModel);
        $this->name                = $roleModel->name;
        $this->is_active           = $roleModel->is_active;
        $this->scope_level         = $roleModel->scope_level ?? 'none';
        $this->selectedPermissions = $roleModel->permissions->pluck('id')->toArray();
        $this->assignableRoles     = $roleModel->childRoles->pluck('id')->toArray();
    }

    public function updatedSelectedPermissions()
    {
        if (!$this->hasUserPermissions())
            $this->assignableRoles = [];
    }

    public function rules()
    {
        $request = (new UpdateRoleRequest())->setRoleId($this->roleId);
        return $request->rules();
    }

    public function hasUserPermissions()
    {
        if (empty($this->selectedPermissions))
            return false;

        $userPermissions = Permission::whereIn('id', $this->selectedPermissions)
            ->where('module', 'users')
            ->whereIn('name', ['users.create', 'users.update','users.deactivate'])
            ->exists();

        return $userPermissions;
    }

    public function save()
    {
        $this->validate();
        $this->slug = Str::slug($this->name);

        DB::transaction(function () {
            $role = Role::findOrFail($this->roleId);
            $before = $role->toArray();

            $role->update([
                'name'        => $this->name,
                'slug'        => $this->slug,
                'is_active'   => $this->is_active,
                'scope_level' => $this->scope_level,
                'updated_by'  => auth()->id(),
            ]);

            $role->permissions()->sync($this->selectedPermissions);
            if ($this->hasUserPermissions()) {
                $role->childRoles()->sync($this->assignableRoles);
            } else {
                $role->childRoles()->sync([]);
            }
            $after = $role->fresh()->toArray();

            if (method_exists($role, 'audit'))
                $role->audit('roles.update', $before, $after, true);

        });

        session()->flash('message', 'Rol actualizado correctamente.');
        return redirect()->route('roles.index');
    }

    public function render()
    {
        $permissionGroups = Permission::all()->groupBy('module');
        $roles = Role::where('slug', '!=', 'IT')->get();

        return view('livewire.roles.edit', [
            'permissionGroups' => $permissionGroups,
            'moduleLabels'     => $this->moduleLabels,
            'roles'            => $roles,
        ])->layout('layouts.app');
    }
}
