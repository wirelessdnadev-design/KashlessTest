<?php

namespace Database\Seeders;

use App\Models\ConcessionType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ConcessionTypeSeeder extends Seeder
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

        $typeConcession = [
            ['name' => 'OVEJA NEGRA'],
            ['name' => 'JUAN BOTANAS'],
        ];

        foreach ($typeConcession as $data) {
            ConcessionType::create([
                'id'         => (string) Str::ulid(),
                'code'       => strtoupper(Str::random(32)),
                'name'       => $data['name'],
                'is_active'  => true,
                'created_by' => $itUser->id,
                'updated_by' => $itUser->id,
            ]);
        }
    }
}
