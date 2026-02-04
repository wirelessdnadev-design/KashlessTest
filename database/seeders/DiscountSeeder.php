<?php

namespace Database\Seeders;

use App\Models\BusinessUnit;
use App\Models\Concession;
use App\Models\Discount;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Discount::factory()->count(20)->create();
    }
}
