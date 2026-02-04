<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Complex>
 */
class ComplexFactory extends Factory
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
            throw new \Exception('No se pudo encontrar el usuario "admin@xolos.com.mx" para asignar created_by. en TicketQR.');
        }
        $name = $this->faker->company;
        $slug = Str::slug($name);

        return [
            'id' => (string) Str::ulid(),
            'code' => strtoupper(Str::random(8)),
            'name' => $name,
            'slug' => $slug,
            'address' => $this->faker->address(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->companyEmail(),
            'logo_url' => $this->faker->imageUrl(300, 300, 'business', true, 'Logo'),
            'tax' => $this->faker->randomElement([16.00, 8.00]),
            'is_active' => $this->faker->boolean(100),
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
        ];
    }
}
