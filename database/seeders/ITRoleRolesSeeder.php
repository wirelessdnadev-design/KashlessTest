<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Role;

class ITRoleRolesSeeder extends Seeder
{
    /**
     * Crear jerarquía entre roles (role_roles)
     */
    public function run(): void
    {
        $this->command->info('Creando jerarquía de roles...');

        $relations = [
            'IT' => ['IT','DIRECTOR','GERENTE', 'COORDINADOR DE UNIDAD DE NEGOCIO', 'COORDINADOR DE CONCESION'],

            'DIRECTOR' => ['GERENTE', 'COORDINADOR DE UNIDAD DE NEGOCIO', 'COORDINADOR DE CONCESION','VENDEDOR UNIDAD DE NEGOCIO','VENDEDOR CONCESION'],

            'GERENTE' => ['COORDINADOR DE UNIDAD DE NEGOCIO', 'COORDINADOR DE CONCESION'],

            'COORDINADOR DE UNIDAD DE NEGOCIO' => ['VENDEDOR UNIDAD DE NEGOCIO'],

            'COORDINADOR DE CONCESION' => ['VENDEDOR CONCESION'],
        ];

        foreach ($relations as $parentCode => $childrenCodes) {
            $parent = Role::where('name', $parentCode)->first();

            if (!$parent) {
                $this->command->warn("Rol padre '{$parentCode}' no encontrado. Saltando...");
                continue;
            }

            foreach ($childrenCodes as $childCode) {
                $child = Role::where('name', $childCode)->first();

                if (!$child) {
                    $this->command->warn("Rol hijo '{$childCode}' no encontrado. Saltando...");
                    continue;
                }

                DB::table('role_roles')->updateOrInsert(
                    [
                        'role_id' => $parent->id,
                        'child_role_id' => $child->id,
                    ],
                    []
                );

                $this->command->line("{$parentCode} → {$childCode}");
            }
        }

        $this->command->info('Jerarquía de roles creada correctamente.');
    }
}
