<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ITSetupSeeder extends Seeder
{
    /**
     * Ejecutar setup completo de IT, roles y permisos
     * SIN BORRAR LA BASE DE DATOS
     */
    public function run(): void
    {
        $this->command->info('Iniciando setup de IT y roles...');
        $this->command->newLine();

        $this->command->info('Paso 1: Creando roles...');
        $this->call(ITRolesSeeder::class);
        $this->command->newLine();

        $this->command->info('Paso 2: Creando usuario IT...');
        $this->call(ITUserSeeder::class);
        $this->command->newLine();

        $this->command->info('Paso 3: Verificando permisos...');
        $this->call(PermissionsTableSeeder::class);
        $this->command->newLine();

        $this->command->info('Paso 4: Creando jerarquía de roles...');
        $this->call(ITRoleRolesSeeder::class);
        $this->command->newLine();

        $this->command->info('Paso 5: Asignando permisos a roles...');
        $this->call(ITRolePermissionsSeeder::class);
        $this->command->newLine();

        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('¡Setup completado exitosamente!');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->newLine();
        $this->command->info('Usuario IT: it@xolos.com.mx');
        $this->command->info('Password: password');
        $this->command->newLine();
    }
}
