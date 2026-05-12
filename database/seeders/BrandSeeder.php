<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        Brand::create(['name' => 'Rolex', 'slug' => 'rolex']);
        Brand::create(['name' => 'Gucci', 'slug' => 'gucci']);
        Brand::create(['name' => 'Hermes', 'slug' => 'hermes']);
        Brand::create(['name' => 'Prada', 'slug' => 'prada']);
        Brand::create(['name' => 'Cartier', 'slug' => 'cartier']);
        Brand::create(['name' => 'Omega', 'slug' => 'omega']);
        Brand::create(['name' => 'Chanel', 'slug' => 'chanel']);
        Brand::create(['name' => 'Dior', 'slug' => 'dior']);
        Brand::create(['name' => 'Versace', 'slug' => 'versace']);
    }
}