<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener el ID del primer usuario existente de forma segura
        try {
            $adminUser = User::where('email', 'admin@xolos.com.mx')->firstOrFail();
        } catch (ModelNotFoundException $e) {
            // Lanza un mensaje claro si no hay usuarios
            throw new \Exception('La tabla users está vacía. ¡Asegúrate de ejecutar UserSeeder antes de RoleSeeder!');
        }
        $roles = [
            ['code' => 'ADMIN',       'name' => 'Administrador'],
            ['code' => 'DIRECTOR',    'name' => 'Director'],
            ['code' => 'GERENTE',     'name' => 'Gerente'],
            ['code' => 'SUBGERENTE',  'name' => 'Subgerente'],
            ['code' => 'COORDINADOR', 'name' => 'Coordinador'],
            ['code' => 'VENDEDOR',    'name' => 'Vendedor'],
        ];

        foreach ($roles as $role) {
            $searchCriteria = [
                'code' => $role['code'],
            ];

            // 2. Campos de Creación (Si no lo encuentra, usa estos valores)
            $attributesToCreate = [
                'id' => (string) Str::ulid(), // Genera ULID solo al crear
                'name' => $role['name'],
                'slug' => Str::slug($role['name']),
                'created_by' => $adminUser->id,
                'updated_by' => $adminUser->id,
            ];

            Role::firstOrCreate($searchCriteria, $attributesToCreate);
        }
    }
}
