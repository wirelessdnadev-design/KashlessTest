<?php

namespace Database\Factories;

use App\Models\Concession;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductInventory>
 */
class ProductInventoryFactory extends Factory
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
            throw new \Exception('No se pudo encontrar el usuario "admin@xolos.com.mx" para asignar created_by. en ProductInventoryFactory');
        }
        return [
            'id' => (string) Str::ulid(),
            'code' => strtoupper(Str::random(8)),
            'product_id' => Product::inRandomOrder()->first()->id,
            'concession_id' => Concession::inRandomOrder()->first()->id,
            'quantity_available' => $this->faker->numberBetween(0, 500),
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
            'is_active' => $this->faker->boolean(100),
        ];
    }
}
