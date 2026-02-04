<?php

namespace Database\Factories;

use App\Models\BusinessType;
use App\Models\Complex;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BusinessUnit>
 */
class BusinessUnitFactory extends Factory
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

        $complex = Complex::first()->id;
        $name = $this->faker->unique()->company();

        return [
            'id' => (string) Str::ulid(),
            'code' => strtoupper(Str::random(8)),
            'complex_id' => $complex,
            'business_type_id' => $this->faker->optional(0.2)->passthrough(BusinessType::inRandomOrder()->first()->id),
            'name' => $name,
            'slug' => Str::slug($name),
            'logo_url' => $this->faker->imageUrl(300, 300, 'business', true, 'Logo'),
            'store_number' => $this->faker->numerify('Store-###'),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->companyEmail(),
            'is_active' => $this->faker->boolean(100),  // Activo por defecto
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
        ];
    }
}
