<?php

namespace Database\Seeders;

use App\Models\BusinessType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BusinessTypeSeeder extends Seeder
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

        $typeBusinessUnit = [
            ['name' => 'CIX'],
            ['name' => 'FUT 7'],
        ];

        foreach ($typeBusinessUnit as $data) {
            BusinessType::create([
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
