<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['category' => 'Electronics', 'name' => 'Wireless Earbuds Pro',     'price' => 1299, 'original' => 1999, 'stock' => 50,  'sold' => 342,  'rating' => 4.8, 'reviews' => 128, 'featured' => true],
            ['category' => 'Electronics', 'name' => 'Smart Watch Series X',     'price' => 3499, 'original' => 4999, 'stock' => 30,  'sold' => 214,  'rating' => 4.6, 'reviews' => 89,  'featured' => true],
            ['category' => 'Electronics', 'name' => 'Mechanical Keyboard RGB',  'price' => 2199, 'original' => null, 'stock' => 20,  'sold' => 95,   'rating' => 4.7, 'reviews' => 44,  'featured' => false],
            ['category' => 'Electronics', 'name' => 'USB-C Hub 7-in-1',         'price' => 899,  'original' => 1299, 'stock' => 100, 'sold' => 512,  'rating' => 4.5, 'reviews' => 203, 'featured' => false],
            ['category' => 'Electronics', 'name' => 'Portable Power Bank 20k',  'price' => 1099, 'original' => null, 'stock' => 80,  'sold' => 278,  'rating' => 4.4, 'reviews' => 115, 'featured' => false],
            ['category' => 'Electronics', 'name' => 'Gaming Mouse 16000 DPI',   'price' => 1599, 'original' => 2199, 'stock' => 45,  'sold' => 189,  'rating' => 4.9, 'reviews' => 76,  'featured' => false],
            ['category' => 'Fashion',     'name' => 'Slim Fit Chino Pants',      'price' => 599,  'original' => 899,  'stock' => 200, 'sold' => 1023, 'rating' => 4.3, 'reviews' => 456, 'featured' => true],
            ['category' => 'Fashion',     'name' => 'Premium Cotton Polo Shirt', 'price' => 449,  'original' => null, 'stock' => 150, 'sold' => 782,  'rating' => 4.5, 'reviews' => 312, 'featured' => false],
            ['category' => 'Fashion',     'name' => 'Canvas Sneakers Low Cut',   'price' => 799,  'original' => 999,  'stock' => 80,  'sold' => 567,  'rating' => 4.6, 'reviews' => 234, 'featured' => false],
            ['category' => 'Fashion',     'name' => 'Minimalist Leather Watch',  'price' => 1299, 'original' => null, 'stock' => 40,  'sold' => 198,  'rating' => 4.7, 'reviews' => 88,  'featured' => false],
            ['category' => 'Home & Living', 'name' => 'Ceramic Pour-Over Set',  'price' => 699,  'original' => null, 'stock' => 60,  'sold' => 234,  'rating' => 4.8, 'reviews' => 99,  'featured' => true],
            ['category' => 'Home & Living', 'name' => 'Bamboo Cutting Board XL','price' => 349,  'original' => 499,  'stock' => 120, 'sold' => 445,  'rating' => 4.4, 'reviews' => 178, 'featured' => false],
            ['category' => 'Home & Living', 'name' => 'LED Desk Lamp Dimmable', 'price' => 899,  'original' => 1199, 'stock' => 75,  'sold' => 312,  'rating' => 4.6, 'reviews' => 143, 'featured' => false],
            ['category' => 'Sports',      'name' => 'Resistance Bands Set 5pcs', 'price' => 499,  'original' => 699,  'stock' => 200, 'sold' => 876,  'rating' => 4.5, 'reviews' => 321, 'featured' => true],
            ['category' => 'Sports',      'name' => 'Yoga Mat Non-Slip 6mm',     'price' => 699,  'original' => null, 'stock' => 90,  'sold' => 543,  'rating' => 4.7, 'reviews' => 212, 'featured' => false],
            ['category' => 'Sports',      'name' => 'Jump Rope Speed Cable',     'price' => 299,  'original' => 399,  'stock' => 150, 'sold' => 678,  'rating' => 4.3, 'reviews' => 267, 'featured' => false],
            ['category' => 'Beauty',      'name' => 'Vitamin C Serum 30ml',      'price' => 599,  'original' => 799,  'stock' => 100, 'sold' => 934,  'rating' => 4.8, 'reviews' => 412, 'featured' => true],
            ['category' => 'Beauty',      'name' => 'Facial Gua Sha Tool',       'price' => 299,  'original' => null, 'stock' => 80,  'sold' => 456,  'rating' => 4.6, 'reviews' => 189, 'featured' => false],
            ['category' => 'Toys & Games','name' => 'Building Blocks 500pcs',    'price' => 899,  'original' => 1199, 'stock' => 60,  'sold' => 234,  'rating' => 4.9, 'reviews' => 98,  'featured' => true],
            ['category' => 'Toys & Games','name' => 'Card Game Strategy Pack',   'price' => 449,  'original' => null, 'stock' => 100, 'sold' => 312,  'rating' => 4.7, 'reviews' => 145, 'featured' => false],
        ];

        $colors = [
            'Electronics'   => 'EEF2FF/4F46E5',
            'Fashion'       => 'FDF2F8/DB2777',
            'Home & Living' => 'ECFDF5/059669',
            'Sports'        => 'FFF7ED/EA580C',
            'Beauty'        => 'FFF1F2/E11D48',
            'Toys & Games'  => 'FEFCE8/CA8A04',
        ];

        foreach ($products as $p) {
            $category = Category::where('name', $p['category'])->first();
            $color    = $colors[$p['category']] ?? 'F3F4F6/374151';

            Product::create([
                'category_id'    => $category->id,
                'name'           => $p['name'],
                'slug'           => Str::slug($p['name']) . '-' . rand(1000, 9999),
                'description'    => "High-quality {$p['name']}. Perfect for everyday use. Carefully crafted with premium materials ensuring durability and satisfaction. Ships within 1-3 business days.",
                'price'          => $p['price'],
                'original_price' => $p['original'] ?? null,
                'stock'          => $p['stock'],
                'image'          => "https://placehold.co/400x400/{$color}?text=" . urlencode($p['name']),
                'sold'           => $p['sold'],
                'rating'         => $p['rating'],
                'reviews_count'  => $p['reviews'],
                'is_active'      => true,
                'is_featured'    => $p['featured'],
            ]);
        }
    }
}
