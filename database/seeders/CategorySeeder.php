<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics',   'icon' => '💻'],
            ['name' => 'Fashion',       'icon' => '👗'],
            ['name' => 'Home & Living', 'icon' => '🏠'],
            ['name' => 'Sports',        'icon' => '⚽'],
            ['name' => 'Beauty',        'icon' => '💄'],
            ['name' => 'Toys & Games',  'icon' => '🎮'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'icon' => $cat['icon'],
            ]);
        }
    }
}
