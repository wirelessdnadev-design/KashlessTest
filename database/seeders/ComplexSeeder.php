<?php

namespace Database\Seeders;

use App\Models\Complex;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ComplexSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itUser = User::where('email', 'it@xolos.com.mx')->first();

        if (!$itUser) {
            throw new \Exception('No se pudo encontrar el usuario "it@xolos.com.mx" para asignar created_by.');
        }

        $complexes = [
            ['name' => 'Guarida Hipodromo', 'address' => 'Av. Revolución 123, Tijuana, BC'],
            ['name' => 'Estadio Caliente', 'address' => 'Blvd. Lázaro Cárdenas 456, Tijuana, BC'],
            ['name' => 'Guarida Ensenada', 'address' => 'Av. Reforma 789, Ensenada, BC'],
        ];

        foreach ($complexes as $data) {
            Complex::create([
                'id'         => (string) Str::ulid(),
                'code'       => strtoupper(Str::random(32)),
                'name'       => $data['name'],
                'slug'       => Str::slug($data['name']),
                'address'    => $data['address'],
                'phone'      => '664' . fake()->numerify('########'),
                'email'      => fake()->unique()->companyEmail(),
                'logo_url'   => fake()->imageUrl(300, 300, 'business', true, 'Logo'),
                'tax'        => fake()->randomElement([16.00, 8.00]),
                'is_active'  => true,
                'created_by' => $itUser->id,
                'updated_by' => $itUser->id,
            ]);
        }
    }
}
