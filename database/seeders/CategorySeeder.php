<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Watches', 'slug' => 'watches']);
        Category::create(['name' => 'Handbags', 'slug' => 'handbags']);
        Category::create(['name' => 'Accessories', 'slug' => 'accessories']);
        Category::create(['name' => 'Fragrances', 'slug' => 'fragrances']);
        Category::create(['name' => 'Footwear', 'slug' => 'footwear']);
        Category::create(['name' => 'Jewelry', 'slug' => 'jewelry']);
    }
}