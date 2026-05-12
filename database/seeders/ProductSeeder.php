<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Watches (Category 1)
            ['name' => 'Submariner Date', 'category_id' => 1, 'brand_id' => 1, 'price' => 12500, 'img' => '/images/products/watch.png', 'featured' => 1, 'trending' => 1, 'rating' => 4.9],
            ['name' => 'Speedmaster Moonwatch', 'category_id' => 1, 'brand_id' => 6, 'price' => 7200, 'img' => '/images/products/watch_2.png', 'featured' => 1, 'trending' => 0, 'rating' => 4.8],
            ['name' => 'Santos de Cartier', 'category_id' => 1, 'brand_id' => 5, 'price' => 6800, 'img' => '/images/products/watch_3.png', 'featured' => 0, 'trending' => 1, 'rating' => 4.7],
            ['name' => 'Daytona Gold', 'category_id' => 1, 'brand_id' => 1, 'price' => 35000, 'img' => 'https://images.unsplash.com/photo-1547996160-81dfa63595aa', 'featured' => 1, 'trending' => 0, 'rating' => 5.0],
            ['name' => 'Sea-Dweller Deep', 'category_id' => 1, 'brand_id' => 1, 'price' => 14000, 'img' => 'https://images.unsplash.com/photo-1612817159949-195b6eb9e31a', 'featured' => 0, 'trending' => 0, 'rating' => 4.7],
            
            // Handbags (Category 2)
            ['name' => 'Birkin 35 Noir', 'category_id' => 2, 'brand_id' => 3, 'price' => 18000, 'img' => '/images/products/handbag.png', 'featured' => 1, 'trending' => 1, 'rating' => 4.9],
            ['name' => 'GG Marmont Velvet', 'category_id' => 2, 'brand_id' => 2, 'price' => 2550, 'img' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa', 'featured' => 0, 'trending' => 1, 'rating' => 4.6],
            ['name' => 'Classic Flap Chanel', 'category_id' => 2, 'brand_id' => 7, 'price' => 8200, 'img' => 'https://images.unsplash.com/photo-1591561954557-26941169b49e', 'featured' => 1, 'trending' => 0, 'rating' => 4.9],
            ['name' => 'Lady Dior Patent', 'category_id' => 2, 'brand_id' => 8, 'price' => 5300, 'img' => 'https://images.unsplash.com/photo-1566150905458-1bf1fd113961', 'featured' => 0, 'trending' => 0, 'rating' => 4.7],
            ['name' => 'Prada Galleria Lux', 'category_id' => 2, 'brand_id' => 4, 'price' => 3200, 'img' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3', 'featured' => 0, 'trending' => 0, 'rating' => 4.6],
            
            // Accessories (Category 3)
            ['name' => 'Elite Audio Pro', 'category_id' => 3, 'brand_id' => 6, 'price' => 1200, 'img' => '/images/products/headphones.png', 'featured' => 1, 'trending' => 1, 'rating' => 4.9],
            ['name' => 'H Belt Gold Buckle', 'category_id' => 3, 'brand_id' => 3, 'price' => 850, 'img' => 'https://images.unsplash.com/photo-1624222247344-550fbadfd98e', 'featured' => 0, 'trending' => 1, 'rating' => 4.5],
            ['name' => 'Medusa Shades', 'category_id' => 3, 'brand_id' => 9, 'price' => 320, 'img' => 'https://images.unsplash.com/photo-1511499767390-a73a258e0bc4', 'featured' => 1, 'trending' => 0, 'rating' => 4.3],
            ['name' => 'Silk Scarf Heritage', 'category_id' => 3, 'brand_id' => 3, 'price' => 450, 'img' => 'https://images.unsplash.com/photo-1601924638867-3a6de6b7a5bf', 'featured' => 0, 'trending' => 0, 'rating' => 4.4],
            ['name' => 'Versace Medusa Belt', 'category_id' => 3, 'brand_id' => 9, 'price' => 475, 'img' => 'https://images.unsplash.com/photo-1611911813524-78a3f8fb5821', 'featured' => 0, 'trending' => 0, 'rating' => 4.4],

            // Fragrances (Category 4)
            ['name' => 'No. 5 Special Edition', 'category_id' => 4, 'brand_id' => 7, 'price' => 150, 'img' => 'https://images.unsplash.com/photo-1541643600914-78b084683601', 'featured' => 1, 'trending' => 1, 'rating' => 4.8],
            ['name' => 'Sauvage Elixir Noir', 'category_id' => 4, 'brand_id' => 8, 'price' => 165, 'img' => 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539', 'featured' => 0, 'trending' => 1, 'rating' => 4.7],
            ['name' => 'Bleu de Chanel Parfum', 'category_id' => 4, 'brand_id' => 7, 'price' => 125, 'img' => 'https://images.unsplash.com/photo-1523293182086-7651a899d37f', 'featured' => 0, 'trending' => 0, 'rating' => 4.6],
            ['name' => 'Oud Wood Tom Ford', 'category_id' => 4, 'brand_id' => 4, 'price' => 350, 'img' => 'https://images.unsplash.com/photo-1557170334-a7c3a4e2ef0b', 'featured' => 0, 'trending' => 0, 'rating' => 4.9],
            ['name' => 'Baccarat Rouge 540', 'category_id' => 4, 'brand_id' => 6, 'price' => 420, 'img' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f', 'featured' => 1, 'trending' => 0, 'rating' => 4.9],

            // Footwear (Category 5)
            ['name' => 'Ace Sneakers Classic', 'category_id' => 5, 'brand_id' => 2, 'price' => 750, 'img' => '/images/products/shoes.png', 'featured' => 1, 'trending' => 1, 'rating' => 4.5],
            ['name' => 'Oran Sandals Noir', 'category_id' => 5, 'brand_id' => 3, 'price' => 660, 'img' => 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2', 'featured' => 0, 'trending' => 0, 'rating' => 4.4],
            ['name' => 'Chain Loafers Gold', 'category_id' => 5, 'brand_id' => 9, 'price' => 950, 'img' => 'https://images.unsplash.com/photo-1535043902720-9cb19be32e60', 'featured' => 0, 'trending' => 1, 'rating' => 4.6],
            ['name' => 'Dior B23 High-Top', 'category_id' => 5, 'brand_id' => 8, 'price' => 1100, 'img' => 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a', 'featured' => 0, 'trending' => 0, 'rating' => 4.7],
            ['name' => 'Reva Flats Tory', 'category_id' => 5, 'brand_id' => 4, 'price' => 250, 'img' => 'https://images.unsplash.com/photo-1560769629-975ec94e6a86', 'featured' => 0, 'trending' => 0, 'rating' => 4.3],

            // Jewelry (Category 6)
            ['name' => 'Love Bracelet Gold', 'category_id' => 6, 'brand_id' => 5, 'price' => 6300, 'img' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338', 'featured' => 1, 'trending' => 1, 'rating' => 4.9],
            ['name' => 'Panthère Diamond Ring', 'category_id' => 6, 'brand_id' => 5, 'price' => 8500, 'img' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e', 'featured' => 0, 'trending' => 0, 'rating' => 4.8],
            ['name' => 'Platinum Cufflinks P', 'category_id' => 3, 'brand_id' => 5, 'price' => 1200, 'img' => 'https://images.unsplash.com/photo-1617033935328-24cc39174be9', 'featured' => 0, 'trending' => 0, 'rating' => 4.6],
            ['name' => 'Diamond Solitaire', 'category_id' => 6, 'brand_id' => 1, 'price' => 4500, 'img' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908', 'featured' => 0, 'trending' => 0, 'rating' => 4.9],
            ['name' => 'Sapphire Pendant', 'category_id' => 6, 'brand_id' => 6, 'price' => 3200, 'img' => 'https://images.unsplash.com/photo-1598560917505-59a3ad559071', 'featured' => 1, 'trending' => 1, 'rating' => 4.8],
        ];

        foreach ($products as $p) {
            $img = $p['img'];
            if (!str_starts_with($img, '/')) {
                $img .= '?auto=format&fit=crop&w=800&q=80';
            }

            Product::create([
                'name' => $p['name'],
                'slug' => \Illuminate\Support\Str::slug($p['name']),
                'category_id' => $p['category_id'],
                'brand_id' => $p['brand_id'],
                'sku' => 'SKU-' . strtoupper(\Illuminate\Support\Str::random(8)),
                'price' => $p['price'],
                'stock' => rand(5, 50),
                'thumbnail' => $img,
                'status' => 1,
                'featured' => $p['featured'],
                'is_trending' => $p['trending'],
                'is_new' => rand(0, 1),
                'rating' => $p['rating'],
                'short_desc' => 'A premium luxury ' . strtolower($p['name']) . ' crafted with the finest materials.',
                'long_desc' => 'Experience ultimate luxury with our ' . $p['name'] . '. This piece represents the pinnacle of craftsmanship and design, perfect for those who appreciate the finer things in life.'
            ]);
        }
    }
}