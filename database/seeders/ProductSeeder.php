<?php

namespace Database\Seeders;

use App\Models\Concession;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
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

        $product = [
            ['name' => 'Sandwich de carne asada', 'description'=>'Sandwich de carne asada al carbon con bbq de la casa', 'productCategory' => 'Alimentos', 'concession' => 'Oveja Negra Hipodromo'],
            ['name' => 'Cafe americano ch',       'description'=>'Cafe americano chico',                                 'productCategory' => 'Bebidas',   'concession' => 'Oveja Negra Hipodromo'],
            ['name' => 'Sandwich de pollo',       'description'=>'Sandwich de pollo al carbon con bbq de la casa',       'productCategory' => 'Alimentos', 'concession' => 'Oveja Negra Hipodromo'],
            ['name' => 'Cafe latte ch',           'description'=>'Cafe latte chico',                                     'productCategory' => 'Bebidas',   'concession' => 'Oveja Negra Hipodromo'],
            ['name' => 'Cafe capuccino ch',       'description'=>'Cafe capuccino chico',                                 'productCategory' => 'Bebidas',   'concession' => 'Oveja Negra Hipodromo'],
            ['name' => 'Oveja sucia',             'description'=>'Té Chai con shot de expresso.',                        'productCategory' => 'Bebidas',   'concession' => 'Oveja Negra Hipodromo'],
        ];

        foreach ($product as $data) {
            Product::create([
                'id'            => (string) Str::ulid(),
                'code'          => strtoupper(Str::random(32)),
                'upc'           => fake()->unique()->numerify('############'),
                'sku'           => fake()->unique()->bothify('SKU-#####??'),
                'name'          => $data['name'],
                'slug'          => Str::slug($data['name']),
                'description'   => $data['description'],
                'cost'          => fake()->randomFloat(2, 25, 500),
                'sale_price'    => fake()->randomFloat(2, 50, 1000),
                'category_id'   => ProductCategory::where('name', $data['productCategory'])->first()->id,
                'concession_id' => Concession::where('name',$data['concession'])->first()->id,
                'image_url'     => fake()->imageUrl(300, 300, 'services', true),
                'is_active'     => true,
                'created_by'    => $itUser->id,
                'updated_by'    => $itUser->id,
            ]);
        }
    }
}
