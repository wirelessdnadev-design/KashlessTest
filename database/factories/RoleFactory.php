<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Role::class;
    public function definition(): array
    {
        $adminUser = User::where('email', 'admin@xolos.com.mx')->first();

        if (!$adminUser) {
            throw new \Exception('No se pudo encontrar el usuario "admin@xolos.com.mx" para asignar created_by. en RoleFactory');
        }

        $name = $this->faker->unique()->jobTitle();
        $code = Str::upper(Str::random(8)); // Código simple, puedes ajustarlo
        $ulid = (string) Str::ulid();

        return [
            'id' => $ulid,
            'code' => $code,
            'name' => $name,
            'slug' => Str::slug($name),
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
        ];
    }
}
