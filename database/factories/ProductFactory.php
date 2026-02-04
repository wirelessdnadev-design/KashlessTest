<?php

namespace Database\Factories;

use App\Models\Concession;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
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
            throw new \Exception('No se pudo encontrar el usuario "admin@xolos.com.mx" para asignar created_by. en ProductFactory');
        }

        $name = ucfirst($this->faker->words(2, true));
        $cost = $this->faker->randomFloat(2, 5, 100); // Ej: entre 5.00 y 100.00
        $salePrice = $this->faker->randomFloat(2, 5, 100); // Ej: entre 5.00 y 100.00

        return [
            'id' => (string) Str::ulid(),
            'code' => strtoupper(Str::random(8)),              // Código único
            'upc' => $this->faker->unique()->numerify('############'), // 12 dígitos
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(),
            'image_url' => $this->faker->imageUrl(300, 300, 'food', true),
            'cost' => $cost,
            'sale_price' => $salePrice,
            'category_id' => ProductCategory::inRandomOrder()->first()->id,
            'concession_id' => Concession::inRandomOrder()->first()->id,
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
            'is_active' => $this->faker->boolean(100),
        ];
    }
}
