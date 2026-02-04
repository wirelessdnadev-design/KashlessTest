<?php

namespace Database\Seeders;

use App\Models\BusinessType;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceCategorySeeder extends Seeder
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

        $serviceCategory = [
            ['name' => 'Renta', 'businessType' => 'FUT 7'],
            ['name' => 'Venta', 'businessType' => 'CIX'],
            ['name' => 'Inscripcion CIX', 'businessType' => 'CIX'],
            ['name' => 'Inscripcion FUT 7', 'businessType' => 'FUT 7'],

        ];

        foreach ($serviceCategory as $data) {
            ServiceCategory::create([
                'id'               => (string) Str::ulid(),
                'code'             => strtoupper(Str::random(32)),
                'name'             => $data['name'],
                'slug'             => Str::slug($data['name'],),
                'business_type_id' => BusinessType::where('name', $data['businessType'])->first()->id,
                'image_url'        => fake()->imageUrl(300, 300, 'business', true, 'Logo'),
                'created_by'       => $itUser->id,
                'updated_by'       => $itUser->id,
                'is_active'        => true
            ]);
        }
    }
}
