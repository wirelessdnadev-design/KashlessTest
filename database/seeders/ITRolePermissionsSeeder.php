<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Role;
use App\Models\Permission;

class ITRolePermissionsSeeder extends Seeder
{
    /**
     * Asignar permisos a roles según su nivel (scope)
     */
    public function run(): void
    {
        $this->command->info('Asignando permisos a roles...');

        $permissions = Permission::all();
        if ($permissions->isEmpty()) {
            $this->command->error('No hay permisos cargados. Ejecuta PermissionsTableSeeder primero.');
            return;
        }

        $roleScopes = [
            'IT' => $permissions->pluck('id')->toArray(),

            'DIRECTOR' => $permissions->pluck('id')->toArray(),

            'GERENTE' => $permissions
                ->reject(fn ($p) => str_starts_with($p->name, 'roles.') || str_starts_with($p->name, 'devices.'))
                ->pluck('id')
                ->toArray(),

            'COORDINADOR DE UNIDAD DE NEGOCIO' => $permissions
                ->reject(fn ($p) => preg_match('/(devices|roles|products|concessions|complexes|product_categories|concession_types)/', $p->name))
                ->pluck('id')
                ->toArray(),

            'COORDINADOR DE CONCESION' => $permissions
                ->reject(fn ($p) => preg_match('/(services|service_categories|business_units|business_types|roles|concessions|devices|complexes|teams|customers|sports_categories|groups|kids|playing_fields|trainings|field_rentals|student_inscriptions|student_reinscriptions|student_monthlies|credentials|tournaments|tournament_registrations|team_players|tournament_matches|system_configurations)/', $p->name))
                ->pluck('id')
                ->toArray(),
        ];

        foreach ($roleScopes as $roleCode => $permissionIds) {
            $role = Role::where('name', $roleCode)->first();

            if (!$role) {
                $this->command->warn("Rol {$roleCode} no encontrado.");
                continue;
            }

            DB::table('role_permissions')->where('role_id', $role->id)->delete();

            foreach ($permissionIds as $permId) {
                DB::table('role_permissions')->updateOrInsert([
                    'role_id' => $role->id,
                    'permission_id' => $permId,
                ]);
            }

            $this->command->line("Permisos asignados a {$roleCode}");
        }

        $this->command->info('Asignación de permisos completada.');
    }
}

