<?php

namespace Database\Factories;

use App\Models\BusinessUnit;
use App\Models\Concession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Discount>
 */
class DiscountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $adminUser = User::where('email', 'it@xolos.com.mx')->first();

        if (!$adminUser) {
            throw new \Exception('No se pudo encontrar el usuario "it@xolos.com.mx" para asignar created_by. en Discount.');
        }

        $isBusinessUnit = $this->faker->boolean();

        // Obtenemos los IDs existentes (asumiendo que las tablas ya están sembradas)
        $businessUnitId = BusinessUnit::inRandomOrder()->first()->id;
        $concessionId = Concession::inRandomOrder()->first()->id;

        $name = ucfirst($this->faker->unique()->words(2, true));
        $hasPercent = $this->faker->boolean(50);

        $validFrom = $this->faker->dateTimeBetween('-1 month', 'now');
        $validTo = $this->faker->dateTimeBetween($validFrom, '+2 months');

        return [
            'id'            => (string) Str::ulid(),
            'code'          => strtoupper(Str::random(8)),
            'name'          => $name,
            'slug'          => Str::slug($name),
            'business_id'   => $isBusinessUnit ? $businessUnitId : null,
            'concession_id' => !$isBusinessUnit ? $concessionId : null,
            'amount'        => $this->faker->randomFloat(2, 10, 500), // Ej: $10 - $500
            'percent'       => $this->faker->randomFloat(2, 5, 50),  // Ej: 5% - 50%
            'valid_from'    => $validFrom->format('Y-m-d'),
            'valid_to'      => $validTo->format('Y-m-d'),
            'is_active'     => $this->faker->boolean(100),
            'created_by'    => $adminUser->id,
            'updated_by'    => $adminUser->id,
        ];
    }
}
