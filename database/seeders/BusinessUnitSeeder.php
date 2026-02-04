<?php

namespace Database\Seeders;

use App\Models\BusinessType;
use App\Models\BusinessUnit;
use App\Models\Complex;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BusinessUnitSeeder extends Seeder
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

        $businessUnit = [
            ['name' => 'CIX Hipodromo', 'complex' => 'Guarida Hipodromo', 'businessType' => 'CIX'],
            ['name' => 'FUT 7 Hipodromo', 'complex' => 'Guarida Hipodromo', 'businessType' => 'FUT 7'],
        ];

        foreach ($businessUnit as $data) {
            BusinessUnit::create([
                'id'               => (string) Str::ulid(),
                'code'             => strtoupper(Str::random(32)),
                'complex_id'       => Complex::where('name', $data['complex'])->first()->id,
                'business_type_id' => BusinessType::where('name', $data['businessType'])->first()->id,
                'name'             => $data['name'],
                'slug'             => Str::slug($data['name']),
                'logo_url'         => fake()->imageUrl(300, 300, 'business', true, 'Logo'),
                'store_number'     => fake()->randomNumber(2),
                'phone'            => '664' . fake()->numerify('########'),
                'email'            => fake()->unique()->companyEmail(),
                'is_active'        => true,
                'created_by'       => $itUser->id,
                'updated_by'       => $itUser->id,
            ]);
        }
    }
}
