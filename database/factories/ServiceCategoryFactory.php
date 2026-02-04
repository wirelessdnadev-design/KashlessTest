<?php

namespace Database\Factories;

use App\Models\BusinessType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceCategory>
 */
class ServiceCategoryFactory extends Factory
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
            throw new \Exception('No se pudo encontrar el usuario "admin@xolos.com.mx" para asignar created_by. en ServiceCategoryFactory');
        }

        $name = ucfirst($this->faker->unique()->words(2, true));

        return [
            'id' => (string) Str::ulid(),
            'code' => strtoupper(Str::random(8)),
            'name' => $name,
            'slug' => Str::slug($name),
            'image_url' => $this->faker->imageUrl(300, 300, 'services', true, 'Category'),
            'business_type_id' => BusinessType::inRandomOrder()->first()->id,
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
            'is_active' => $this->faker->boolean(100),
        ];
    }
}
