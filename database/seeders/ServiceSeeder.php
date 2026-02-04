<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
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

        $service = [
            ['name' => 'Reinscripción',       'description'=>'Reinscripción de Alumno en el CIX','serviceCategory' => 'Inscripcion CIX'],
            ['name' => 'Renta Cancha',        'description'=>'Renta de Cancha FUT 7',            'serviceCategory' => 'Renta'],
            ['name' => 'Credencial y Seguro', 'description'=>'Venta de credencial y seguro',     'serviceCategory' => 'Venta'],
            ['name' => 'Anualidad alumno',    'description'=>'Pago de anualidad del alumno',     'serviceCategory' => 'Inscripcion CIX'],
            ['name' => 'Inscripción equipo',  'description'=>'Inscripción de equipo a torneo',   'serviceCategory' => 'Inscripcion FUT 7'],
        ];

        foreach ($service as $data) {
            Service::create([
                'id'          => (string) Str::ulid(),
                'code'        => strtoupper(Str::random(32)),
                'name'        => $data['name'],
                'slug'        => Str::slug($data['name']),
                'description' => $data['description'],
                'price'       => fake()->randomFloat(2, 50, 1000),
                'category_id' => ServiceCategory::where('name', $data['serviceCategory'])->first()->id,
                'image_url'   => fake()->imageUrl(300, 300, 'services', true),
                'is_active'   => true,
                'created_by'  => $itUser->id,
                'updated_by'  => $itUser->id,
            ]);
        }
    }
}
