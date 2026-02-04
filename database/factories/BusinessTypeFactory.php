<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BusinessType>
 */
class BusinessTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $adminUser = User::where('email', 'admin@xolos.com.mx')->first();

        if (!$adminUser) {
            throw new \Exception('No se pudo encontrar el usuario "admin@xolos.com.mx" para asignar created_by. en BusinesType.');
        }
        return [
            'id' => (string) Str::ulid(),
            'code' => strtoupper(Str::random(8)),
            'name' => ucfirst($this->faker->unique()->word()),
            'is_active' => $this->faker->boolean(100),     // Activo por defecto
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
        ];
    }
}
