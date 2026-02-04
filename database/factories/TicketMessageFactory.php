<?php

namespace Database\Factories;

use App\Models\BusinessUnit;
use App\Models\Concession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TicketMessage>
 */
class TicketMessageFactory extends Factory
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
            throw new \Exception('No se pudo encontrar el usuario "admin@xolos.com.mx" para asignar created_by. en TicketMessage.');
        }

        $isBusinessUnit = $this->faker->boolean();

        // Obtenemos los IDs existentes (asumiendo que las tablas ya están sembradas)
        $businessUnitId = BusinessUnit::inRandomOrder()->first()->id;
        $concessionId = Concession::inRandomOrder()->first()->id;

        $content = $this->faker->unique()->sentence();

        return [
            'id' => (string) Str::ulid(),
            'code' => strtoupper(Str::random(8)),
            'content' => $content,
            'business_unit_id' => $isBusinessUnit ? $businessUnitId : null,
            'concession_id' => !$isBusinessUnit ? $concessionId : null,
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
            'is_active' => $this->faker->boolean(100),
        ];
    }
}
