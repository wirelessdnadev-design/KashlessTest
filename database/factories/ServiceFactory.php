<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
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
            throw new \Exception('No se pudo encontrar el usuario "admin@xolos.com.mx" para asignar created_by. en ServiceFactory');
        }

        $name = ucfirst($this->faker->unique()->words(2, true));
        $price = $this->faker->randomFloat(2, 50, 2000); // Ej: $50.00 - $2000.00

        return [
            'id' => (string) Str::ulid(),
            'code' => strtoupper(Str::random(8)),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(),
            'price' => $price,
            'category_id' => ServiceCategory::inRandomOrder()->first()->id,
            'image_url' => $this->faker->imageUrl(300, 300, 'services', true),
            'is_active' => $this->faker->boolean(100),
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
        ];
    }
}
