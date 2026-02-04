<?php

namespace App\Livewire\Roles;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreRoleRequest;

/**
 * Componente Livewire para crear un nuevo rol.
 * Permite ingresar nombre, estado y permisos agrupados por módulo.
 * Utiliza StoreRoleRequest para la validación.
 * Genera un código único, slug y registra el usuario creador/modificador.
 * Asocia los permisos seleccionados.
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
 * se actualizo de scope_limited a scope_level para mantener consistencia con el modelo Role
 */

/**
 * @author Ian Labrada
 * @date 6/11/2025
 * @version 1.0.3
 * se agrego auditoria al crear un nuevo rol
 */

/**
 * @author Ian Labrada
 * @date 2026-01-27
 * @version 1.0.4
 * se actualizaron los labels de los modulos al español
 */

class Create extends Component
{
    public $name = '';
    public $slug = '';
    public $is_active   = true;
    public $scope_level = 'none';
    public $selectedPermissions    = [];
    public $selectedCreatableRoles = [];
    public $roles;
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

    public function mount()
    {
        $this->authorize('create', Role::class);
        $this->roles = Role::where('slug', '!=', 'IT')
                        ->where('is_active',true)->get();
    }

    public function rules()
    {
        return (new StoreRoleRequest())->rules();
    }

    public function updatedSelectedPermissions()
    {
        if (!$this->hasUserPermissions()) {
            $this->selectedCreatableRoles = [];
        }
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
            $role = Role::create([
                'code'        => Str::upper(Str::random(32)),
                'name'        => $this->name,
                'slug'        => $this->slug,
                'created_by'  => Auth::id(),
                'updated_by'  => Auth::id(),
                'is_active'   => $this->is_active,
                'scope_level' => $this->scope_level,
            ]);

            $permissionIds = collect($this->selectedPermissions)
                ->map(function ($item) {
                    return is_object($item) ? $item->id : $item;
                })
                ->toArray();

            $role->permissions()->sync($permissionIds);
            if ($this->hasUserPermissions()) {
                $role->childRoles()->sync($this->selectedCreatableRoles);
            } else {
                $role->childRoles()->sync([]);
            }
            $role->audit('roles.create', null, $role->toArray(), true);
        });

        session()->flash('message', 'Rol creado correctamente.');
        return redirect()->route('roles.index');
    }

    public function render()
    {
        $permissionGroups = Permission::all()->groupBy('module');

        return view('livewire.roles.create', [
            'permissionGroups' => $permissionGroups,
            'moduleLabels'     => $this->moduleLabels,
            'roles'            => $this->roles,
        ])->layout('layouts.app');
    }
}
