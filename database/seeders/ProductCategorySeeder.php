<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itUser = User::where('email', 'it@xolos.com.mx')->first();

        if (!$itUser) {
            throw new \Exception('No se pudo encontrar el usuario "it@xolos.com.mx" para asignar created_by.');
        }

        $productCategory = [
            ['name' => 'Alimentos', 'description' => 'Categoría de alimentos variados'],
            ['name' => 'Bebidas', 'description' => 'Categoría de bebidas refrescantes'],
            ['name' => 'Botanas', 'description' => 'Categoría de botanas'],
        ];

        foreach ($productCategory as $data) {
            ProductCategory::create([
                'id'          => (string) Str::ulid(),
                'code'        => strtoupper(Str::random(32)),
                'name'        => $data['name'],
                'slug'        => Str::slug($data['name'],),
                'description' => $data['description'],
                'image_url'   => fake()->imageUrl(300, 300, 'business', true, 'Logo'),
                'created_by'  => $itUser->id,
                'updated_by'  => $itUser->id,
                'is_active'   => true
            ]);
        }
    }
}
