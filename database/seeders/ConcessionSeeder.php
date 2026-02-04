<?php

namespace Database\Seeders;

use App\Models\Complex;
use App\Models\Concession;
use App\Models\ConcessionType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ConcessionSeeder extends Seeder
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

        $concession = [
            ['name' => 'Oveja Negra Hipodromo', 'complex' => 'Guarida Hipodromo', 'concessionType' => 'OVEJA NEGRA']
        ];

        foreach ($concession as $data) {
            Concession::create([
                'id'                 => (string) Str::ulid(),
                'code'               => strtoupper(Str::random(32)),
                'complex_id'         => Complex::where('name', $data['complex'])->first()->id,
                'concession_type_id' => ConcessionType::where('name', $data['concessionType'])->first()->id,
                'name'               => $data['name'],
                'slug'               => Str::slug($data['name']),
                'logo_url'           => fake()->imageUrl(300, 300, 'business', true, 'Logo'),
                'store_number'       => fake()->randomNumber(2),
                'phone'              => '664' . fake()->numerify('########'),
                'is_active'          => true,
                'created_by'         => $itUser->id,
                'updated_by'         => $itUser->id,
            ]);
        }
    }
}
