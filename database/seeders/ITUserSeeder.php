<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Role;
use App\Models\Complex;
use App\Models\BusinessUnit;
use App\Models\Concession;

class ITUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creando usuarios IT / Director / Gerente / Coordinadores...');

        $password = Hash::make('sistemas.0001');
        $complex = Complex::where('name', 'Guarida Hipodromo')->firstOrFail();

        $roles = Role::pluck('id', 'name');

        $itUser = User::updateOrCreate(
            ['email' => 'it@xolos.com.mx'],
            [
                'name' => 'IT Administrator',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );
        UserProfile::updateOrCreate(
            ['user_id' => $itUser->id],
            [
                'id' => (string) Str::ulid(),
                'code' => Str::upper(Str::random(32)),
                'role_id' => $roles['IT'],
                'complex_id' => $complex->id,
                'business_unit_id' => null,
                'concession_id' => null,
                'phone' => '664' . fake()->numerify('########'),
                'is_active'  => true,
                'created_by' => $itUser->id,
                'updated_by' => $itUser->id,
            ]
        );

        $director = User::updateOrCreate(
            ['email' => 'director@xolos.com.mx'],
            [
                'name' => 'Director General',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );
        UserProfile::updateOrCreate(
            ['user_id' => $director->id],
            [
                'id' => (string) Str::ulid(),
                'code' => Str::upper(Str::random(32)),
                'role_id' => $roles['DIRECTOR'],
                'complex_id' => $complex->id,
                'phone' => '664' . fake()->numerify('########'),
                'is_active' => true,
                'created_by' => $itUser->id,
                'updated_by' => $itUser->id,
            ]
        );

        $gerente = User::updateOrCreate(
            ['email' => 'gerente.guarida@xolos.com.mx'],
            [
                'name' => 'Gerente Complejo Guarida Hipodromo',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );
        UserProfile::updateOrCreate(
            ['user_id' => $gerente->id],
            [
                'id' => (string) Str::ulid(),
                'code' => Str::upper(Str::random(32)),
                'role_id' => $roles['GERENTE'],
                'complex_id' => $complex->id,
                'phone' => '664' . fake()->numerify('########'),
                'is_active' => true,
                'created_by' => $itUser->id,
                'updated_by' => $itUser->id,
            ]
        );

        $buCix = BusinessUnit::where('name', 'CIX Hipodromo')->first();
        if ($buCix) {
            $coordCix = User::updateOrCreate(
                ['email' => 'coordinador.cix@xolos.com.mx'],
                [
                    'name' => 'Coordinador Unidad CIX',
                    'password' => $password,
                    'email_verified_at' => now(),
                ]
            );
            UserProfile::updateOrCreate(
                ['user_id' => $coordCix->id],
                [
                    'id' => (string) Str::ulid(),
                    'code' => Str::upper(Str::random(32)),
                    'role_id' => $roles['COORDINADOR DE CONCESION'],
                    'complex_id' => $complex->id,
                    'business_unit_id' => $buCix->id,
                    'phone' => '664' . fake()->numerify('########'),
                    'is_active' => true,
                    'created_by' => $itUser->id,
                    'updated_by' => $itUser->id,
                ]
            );
        }

        $buFut7 = BusinessUnit::where('name', 'FUT 7 Hipodromo')->first();
        if ($buFut7) {
            $coordFut7 = User::updateOrCreate(
                ['email' => 'coordinador.fut7@xolos.com.mx'],
                [
                    'name' => 'Coordinador Unidad Fut 7',
                    'password' => $password,
                    'email_verified_at' => now(),
                ]
            );
            UserProfile::updateOrCreate(
                ['user_id' => $coordFut7->id],
                [
                    'id' => (string) Str::ulid(),
                    'code' => Str::upper(Str::random(32)),
                    'role_id' => $roles['COORDINADOR DE CONCESION'],
                    'complex_id' => $complex->id,
                    'business_unit_id' => $buFut7->id,
                    'phone' => '664' . fake()->numerify('########'),
                    'is_active' => true,
                    'created_by' => $itUser->id,
                    'updated_by' => $itUser->id,
                ]
            );
        }

        $concession = Concession::where('name', 'Oveja Negra Hipodromo')->first();
        if ($concession) {
            $coordConc = User::updateOrCreate(
                ['email' => 'coord.concesion@xolos.com.mx'],
                [
                    'name' => 'Coordinador de Concesión Oveja Negra',
                    'password' => $password,
                    'email_verified_at' => now(),
                ]
            );
            UserProfile::updateOrCreate(
                ['user_id' => $coordConc->id],
                [
                    'id' => (string) Str::ulid(),
                    'code' => Str::upper(Str::random(32)),
                    'role_id' => $roles['COORDINADOR DE CONCESION'],
                    'complex_id' => $complex->id,
                    'concession_id' => $concession->id,
                    'phone' => '664' . fake()->numerify('########'),
                    'is_active' => true,
                    'created_by' => $itUser->id,
                    'updated_by' => $itUser->id,
                ]
            );
        }

        $this->command->info('Usuarios creados/actualizados correctamente.');
    }
}

