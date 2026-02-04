<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Role;

class ITRolesSeeder extends Seeder
{
    /**
     * Crea o actualiza los roles base del sistema IT
     */
    public function run(): void
    {
        $this->command->info('Creando roles base...');
        $itUser = User::where('email', 'it@xolos.com.mx')->firstOrFail();

        $roles = [
            [
                'code'        => 'IT',
                'name'        => 'IT',
                'scope_level' => 'none',
            ],
            [
                'code'        => 'DIRECTOR',
                'name'        => 'DIRECTOR',
                'scope_level' => 'none',
            ],
            [
                'code'        => 'GERENTE',
                'name'        => 'GERENTE',
                'scope_level' => 'complex',
            ],
            [
                'code'        => 'COORD_BU',
                'name'        => 'COORDINADOR DE UNIDAD DE NEGOCIO',
                'scope_level' => 'business_unit',
            ],
            [
                'code'        => 'COORD_CONC',
                'name'        => 'COORDINADOR DE CONCESION',
                'scope_level' => 'concession',
            ],
            [
                'code'        => 'VEND_BU',
                'name'        => 'VENDEDOR UNIDAD DE NEGOCIO',
                'scope_level' => 'business_unit',
            ],
            [
                'code'        => 'VEND_CONC',
                'name'        => 'VENDEDOR CONCESION',
                'scope_level' => 'concession',
            ],
        ];

        foreach ($roles as $data) {
            $slug = Str::slug($data['name']);

            $role = Role::where('code', $data['code'])
                ->orWhere('slug', $slug)
                ->first();

            if ($role) {
                $role->update([
                    'name'        => $data['name'],
                    'slug'        => $slug,
                    'scope_level' => $data['scope_level'],
                    'is_active'   => true,
                    'updated_by'  => $itUser->id,
                ]);

                $this->command->line("Rol {$data['code']} actualizado");
            } else {
                Role::create([
                    'id'          => (string) Str::ulid(),
                    'code'        => $data['code'],
                    'name'        => $data['name'],
                    'slug'        => $slug,
                    'scope_level' => $data['scope_level'],
                    'is_active'   => true,
                    'created_by'  => $itUser->id,
                    'updated_by'  => $itUser->id,
                ]);

                $this->command->line("Rol {$data['code']} creado");
            }
        }

        $this->command->info('Roles base listos.');
    }
}
