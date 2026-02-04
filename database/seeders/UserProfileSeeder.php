<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Role;
use App\Models\Complex;

class UserProfileSeeder extends Seeder
{
    public function run()
    {
        $adminUser = User::where('email', 'admin@xolos.com.mx')->first();


        if (!$adminUser) {
            $this->command->info('Usuario admin@xolos.com.mx no encontrado, no se creó UserProfile.');
            return;
        }
        $role = Role::where('name', 'Administrador')->first();

        if (!$role) {
            $this->command->info('Role "Administrador" no encontrado, no se creó UserProfile.');
            return;
        }

        $complex = Complex::first();

        UserProfile::create([
            'id' => Str::ulid(), // ULID
            'code' => Str::upper(Str::random(32)),
            'user_id' => $adminUser->id,
            'role_id' => $role->id,
            'complex_id' => $complex->id,
            'business_unit_id' => null,
            'concession_id' => null,
            'phone' => null,
            'is_active' => true,
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
        ]);

        $this->command->info('UserProfile creado para admin@xolos.com.mx');
    }
}
