<?php

namespace Database\Seeders;

use App\Models\BusinessType;
use App\Models\BusinessUnit;
use App\Models\Complex;
use App\Models\Concession;
use App\Models\ConcessionType;
use App\Models\Device;
use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Iniciando el proceso de seeding de la base de datos...');
        $this->command->newLine();

        $this->command->info('Creando usuario Inicial IT...');
        $itUser = User::factory()->create([
            'name' => 'IT',
            'email' => 'it@xolos.com.mx',
            'password' => Hash::make(env('IT_USER_PASSWORD')),
            'email_verified_at' => now(),
        ]);
        $this->command->newLine();

        $this->command->info('Creando configuracion del sistema...');
        $this->call(SystemConfigurationSeeder::class);
        $this->command->newLine();

        $this->command->info('Creando Complexes, Business Types, Concession Types y Product Categories...');
        $this->call([
            ComplexSeeder::class,
            BusinessTypeSeeder::class,
            ConcessionTypeSeeder::class,
            ProductCategorySeeder::class,
        ]);
        $this->command->newLine();

        $this->command->info('Creando Business Units y Concessions...');
        $this->call([
            BusinessUnitSeeder::class,
            ConcessionSeeder::class,
            ITSetupSeeder::class,
        ]);
        $this->command->newLine();

        $this->command->info('Creando Service Categories...');
        $this->call([
            ServiceCategorySeeder::class,
        ]);
        $this->command->newLine();

        $this->command->info('Creando Services y Products...');
        $this->call([
            ServiceSeeder::class,
            ProductSeeder::class,
        ]);
        $this->command->newLine();

        $this->command->info('Creando Discounts, Ticket Qrs, Ticket Messages y Ticket Policies...');
        $this->call([
            DiscountSeeder::class,
            TicketQrSeeder::class,
            TicketMessageSeeder::class,
            TicketPolicySeeder::class,
        ]);

        $this->command->info('Creando Devices...');
        Device::factory(5)->create();

        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('¡Proceso completado exitosamente!');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

    }
}
