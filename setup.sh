#!/bin/bash

# ============================================================
#  Product Catalog Setup Script
#  Run this from inside your Laravel project root:
#  bash setup.sh
# ============================================================

echo "🚀 Setting up Product Catalog..."

# ── 1. Install packages ──────────────────────────────────────
echo "📦 Installing Breeze..."
composer require laravel/breeze --dev
php artisan breeze:install blade --quiet

echo "📦 Installing Livewire..."
composer require livewire/livewire

# ── 2. Create directories ────────────────────────────────────
mkdir -p app/Models
mkdir -p app/Livewire/Admin
mkdir -p app/Http/Controllers/Admin
mkdir -p database/migrations
mkdir -p database/seeders
mkdir -p resources/views/layouts
mkdir -p resources/views/livewire/admin
mkdir -p resources/views/catalog
mkdir -p resources/views/admin

echo "📁 Directories created."

# ── 3. Models ────────────────────────────────────────────────
cat > app/Models/Category.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
EOF

cat > app/Models/Product.php << 'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'price', 'original_price', 'stock', 'image',
        'images', 'sold', 'rating', 'reviews_count',
        'is_active', 'is_featured',
    ];

    protected $casts = [
        'images'         => 'array',
        'is_active'      => 'boolean',
        'is_featured'    => 'boolean',
        'price'          => 'decimal:2',
        'original_price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->original_price && $this->original_price > $this->price) {
            return (int) round((($this->original_price - $this->price) / $this->original_price) * 100);
        }
        return 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        return '₱' . number_format($this->price, 2);
    }

    public function getFormattedOriginalPriceAttribute(): string
    {
        return $this->original_price ? '₱' . number_format($this->original_price, 2) : '';
    }
}
EOF

echo "✅ Models created."

# ── 4. Migrations ────────────────────────────────────────────
cat > database/migrations/2024_01_01_000001_create_categories_table.php << 'EOF'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
EOF

cat > database/migrations/2024_01_01_000002_create_products_table.php << 'EOF'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->decimal('original_price', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->string('image')->nullable();
            $table->json('images')->nullable();
            $table->integer('sold')->default(0);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('reviews_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
EOF

echo "✅ Migrations created."

# ── 5. Seeders ───────────────────────────────────────────────
cat > database/seeders/DatabaseSeeder.php << 'EOF'
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name'     => 'Admin',
            'email'    => 'admin@catalog.com',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
EOF

cat > database/seeders/CategorySeeder.php << 'EOF'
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
EOF

cat > database/seeders/ProductSeeder.php << 'EOF'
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
EOF

echo "✅ Seeders created."

# ── 6. Livewire Components ───────────────────────────────────
cat > app/Livewire/ProductCatalog.php << 'EOF'
<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductCatalog extends Component
{
    use WithPagination;

    public string $search     = '';
    public string $category   = '';
    public string $sort       = 'latest';
    public ?Product $selected = null;
    public bool $showModal    = false;

    protected $queryString = ['search', 'category', 'sort'];

    public function updatedSearch(): void   { $this->resetPage(); }
    public function updatedCategory(): void { $this->resetPage(); }
    public function updatedSort(): void     { $this->resetPage(); }

    public function openProduct(int $id): void
    {
        $this->selected  = Product::with('category')->findOrFail($id);
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->selected  = null;
    }

    public function render()
    {
        $query = Product::with('category')->where('is_active', true);

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->category) {
            $query->where('category_id', $this->category);
        }

        $query->when($this->sort === 'latest',     fn($q) => $q->latest())
              ->when($this->sort === 'price_asc',  fn($q) => $q->orderBy('price'))
              ->when($this->sort === 'price_desc', fn($q) => $q->orderByDesc('price'))
              ->when($this->sort === 'popular',    fn($q) => $q->orderByDesc('sold'))
              ->when($this->sort === 'rating',     fn($q) => $q->orderByDesc('rating'));

        return view('livewire.product-catalog', [
            'products'   => $query->paginate(20),
            'categories' => Category::all(),
        ]);
    }
}
EOF

cat > app/Livewire/Admin/ProductManager.php << 'EOF'
<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class ProductManager extends Component
{
    use WithPagination, WithFileUploads;

    public string $search    = '';
    public string $filterCat = '';

    public bool $showForm   = false;
    public bool $showDelete = false;
    public ?int $editingId  = null;
    public ?int $deletingId = null;

    public string $name           = '';
    public string $description    = '';
    public string $price          = '';
    public string $original_price = '';
    public string $stock          = '';
    public int    $category_id    = 0;
    public bool   $is_active      = true;
    public bool   $is_featured    = false;
    public $image;
    public string $imageUrl = '';

    protected function rules(): array
    {
        return [
            'name'           => 'required|string|max:255',
            'description'    => 'required|string',
            'price'          => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'category_id'    => 'required|exists:categories,id',
            'is_active'      => 'boolean',
            'is_featured'    => 'boolean',
            'image'          => 'nullable|image|max:2048',
        ];
    }

    public function updatedSearch(): void   { $this->resetPage(); }
    public function updatedFilterCat(): void { $this->resetPage(); }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm  = true;
        $this->editingId = null;
    }

    public function edit(int $id): void
    {
        $product = Product::findOrFail($id);

        $this->editingId      = $id;
        $this->name           = $product->name;
        $this->description    = $product->description;
        $this->price          = (string) $product->price;
        $this->original_price = (string) ($product->original_price ?? '');
        $this->stock          = (string) $product->stock;
        $this->category_id    = $product->category_id;
        $this->is_active      = $product->is_active;
        $this->is_featured    = $product->is_featured;
        $this->imageUrl       = $product->image ?? '';
        $this->image          = null;
        $this->showForm       = true;
    }

    public function save(): void
    {
        $this->validate();

        $imageUrl = $this->imageUrl;

        if ($this->image) {
            $path     = $this->image->store('products', 'public');
            $imageUrl = '/storage/' . $path;
        }

        $data = [
            'name'           => $this->name,
            'slug'           => Str::slug($this->name) . '-' . Str::random(6),
            'description'    => $this->description,
            'price'          => $this->price,
            'original_price' => $this->original_price ?: null,
            'stock'          => $this->stock,
            'category_id'    => $this->category_id,
            'is_active'      => $this->is_active,
            'is_featured'    => $this->is_featured,
            'image'          => $imageUrl ?: null,
        ];

        if ($this->editingId) {
            Product::findOrFail($this->editingId)->update($data);
            session()->flash('success', 'Product updated successfully!');
        } else {
            Product::create($data);
            session()->flash('success', 'Product created successfully!');
        }

        $this->showForm = false;
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDelete = true;
    }

    public function delete(): void
    {
        if ($this->deletingId) {
            Product::findOrFail($this->deletingId)->delete();
            session()->flash('success', 'Product deleted.');
        }
        $this->showDelete = false;
        $this->deletingId = null;
    }

    public function toggleActive(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->name           = '';
        $this->description    = '';
        $this->price          = '';
        $this->original_price = '';
        $this->stock          = '';
        $this->category_id    = 0;
        $this->is_active      = true;
        $this->is_featured    = false;
        $this->image          = null;
        $this->imageUrl       = '';
        $this->editingId      = null;
        $this->resetValidation();
    }

    public function render()
    {
        $query = Product::with('category');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->filterCat) {
            $query->where('category_id', $this->filterCat);
        }

        return view('livewire.admin.product-manager', [
            'products'   => $query->latest()->paginate(15),
            'categories' => Category::all(),
        ])->layout('layouts.admin');
    }
}
EOF

echo "✅ Livewire components created."

# ── 7. Layouts ───────────────────────────────────────────────
cat > resources/views/layouts/app.blade.php << 'EOF'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'ShopCatalog') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <nav class="bg-orange-500 text-white sticky top-0 z-40 shadow-md">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-14">
            <a href="/" class="flex items-center gap-2 text-white font-bold text-xl tracking-tight">
                <span class="text-2xl">🛍</span> ShopCatalog
            </a>
            <div class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('admin.products') }}" class="bg-white text-orange-600 font-semibold px-3 py-1.5 rounded-md hover:bg-orange-50 transition">Admin Panel</a>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Login</a>
                @endauth
            </div>
        </div>
    </nav>
    <main>{{ $slot }}</main>
    @livewireScripts
</body>
</html>
EOF

cat > resources/views/layouts/admin.blade.php << 'EOF'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex">
        <aside class="w-56 bg-gray-900 text-gray-200 flex flex-col fixed inset-y-0">
            <div class="px-6 py-5 border-b border-gray-700">
                <a href="/" class="text-white font-bold text-lg flex items-center gap-2">
                    <span>🛍</span> ShopCatalog
                </a>
                <p class="text-gray-400 text-xs mt-0.5">Admin Panel</p>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="{{ route('admin.products') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.products') ? 'bg-orange-500 text-white' : 'hover:bg-gray-800 text-gray-300' }}">
                    📦 Products
                </a>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500 text-white' : 'hover:bg-gray-800 text-gray-300' }}">
                    📊 Dashboard
                </a>
                <a href="/" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 text-gray-300">
                    🌐 View Store
                </a>
            </nav>
            <div class="px-4 py-4 border-t border-gray-700">
                <p class="text-xs text-gray-400 mb-2">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-gray-400 hover:text-white transition">Logout →</button>
                </form>
            </div>
        </aside>
        <div class="ml-56 flex-1 flex flex-col min-h-screen">
            <header class="bg-white border-b border-gray-200 px-6 h-14 flex items-center justify-between">
                <h1 class="font-semibold text-gray-700 text-sm">@yield('page-title', 'Dashboard')</h1>
                <span class="text-xs text-gray-400">{{ auth()->user()->email }}</span>
            </header>
            <main class="flex-1 p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-50 text-green-700 border border-green-200 rounded-lg px-4 py-3 text-sm">
                        ✓ {{ session('success') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
EOF

echo "✅ Layouts created."

# ── 8. Blade Views ───────────────────────────────────────────
cat > resources/views/catalog/index.blade.php << 'EOF'
<x-app-layout>
    <livewire:product-catalog />
</x-app-layout>
EOF

cat > resources/views/admin/dashboard.blade.php << 'EOF'
@extends('layouts.admin')
@section('page-title', 'Dashboard')
@php
    $totalProducts   = \App\Models\Product::count();
    $activeProducts  = \App\Models\Product::where('is_active', true)->count();
    $totalSold       = \App\Models\Product::sum('sold');
    $totalCategories = \App\Models\Category::count();
@endphp
<x-slot name="slot">
    <h2 class="text-lg font-bold text-gray-800 mb-5">Dashboard Overview</h2>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide mb-1">Total Products</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalProducts }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide mb-1">Active Products</p>
            <p class="text-2xl font-bold text-green-600">{{ $activeProducts }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide mb-1">Total Sold</p>
            <p class="text-2xl font-bold text-orange-500">{{ number_format($totalSold) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide mb-1">Categories</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalCategories }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold text-gray-700 mb-4">Quick Actions</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.products') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition">📦 Manage Products</a>
            <a href="/" target="_blank" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">🌐 View Storefront</a>
        </div>
    </div>
</x-slot>
EOF

echo "✅ Page views created."

# ── 9. Livewire Blade Views ──────────────────────────────────
cat > resources/views/livewire/product-catalog.blade.php << 'BLADEEOF'
<div>
    <div class="bg-gradient-to-r from-orange-500 to-orange-400 text-white py-8 px-4">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-2xl font-bold mb-1">Discover Amazing Products</h2>
            <p class="text-orange-100 text-sm mb-4">Free shipping on orders over ₱999</p>
            <div class="flex gap-2 max-w-xl">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search products..."
                       class="flex-1 px-4 py-2.5 rounded-lg text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 shadow">
                <button class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition">🔍 Search</button>
            </div>
        </div>
    </div>

    <div class="bg-white border-b border-gray-100 shadow-sm sticky top-14 z-30">
        <div class="max-w-7xl mx-auto px-4 py-2 flex items-center gap-2 overflow-x-auto">
            <button wire:click="$set('category', '')"
                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition {{ $category === '' ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-orange-50 hover:text-orange-600' }}">
                🏪 All
            </button>
            @foreach($categories as $cat)
                <button wire:click="$set('category', '{{ $cat->id }}')"
                        class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition {{ $category == $cat->id ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-orange-50 hover:text-orange-600' }}">
                    {{ $cat->icon }} {{ $cat->name }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <p class="text-sm text-gray-500">{{ $products->total() }} products found</p>
        <div class="flex items-center gap-2 text-sm">
            <span class="text-gray-500 text-xs">Sort:</span>
            @foreach(['latest' => 'Latest', 'popular' => 'Popular', 'rating' => 'Top Rated', 'price_asc' => 'Price ↑', 'price_desc' => 'Price ↓'] as $key => $label)
                <button wire:click="$set('sort', '{{ $key }}')"
                        class="px-2.5 py-1 rounded text-xs font-medium transition {{ $sort === $key ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-orange-50' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 pb-10">
        @if($products->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <div class="text-5xl mb-3">🔍</div>
                <p class="text-lg font-medium">No products found</p>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3">
                @foreach($products as $product)
                    <div wire:click="openProduct({{ $product->id }})"
                         class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md cursor-pointer transition-all duration-200 hover:-translate-y-0.5 group border border-gray-100">
                        <div class="relative aspect-square overflow-hidden bg-gray-50">
                            <img src="{{ $product->image ?? 'https://placehold.co/400x400/F3F4F6/9CA3AF?text=No+Image' }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @if($product->discount_percent > 0)
                                <span class="absolute top-1.5 left-1.5 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded">-{{ $product->discount_percent }}%</span>
                            @endif
                            @if($product->is_featured)
                                <span class="absolute top-1.5 right-1.5 bg-orange-400 text-white text-[10px] font-bold px-1.5 py-0.5 rounded">⭐ HOT</span>
                            @endif
                        </div>
                        <div class="p-2.5">
                            <p class="text-[11px] text-gray-500 mb-0.5">{{ $product->category->name }}</p>
                            <p class="text-xs font-medium text-gray-800 leading-tight line-clamp-2 mb-1.5">{{ $product->name }}</p>
                            <div class="flex items-baseline gap-1 mb-1">
                                <span class="text-sm font-bold text-orange-500">₱{{ number_format($product->price, 2) }}</span>
                                @if($product->original_price)
                                    <span class="text-[10px] text-gray-400 line-through">₱{{ number_format($product->original_price, 2) }}</span>
                                @endif
                            </div>
                            <div class="flex items-center justify-between text-[10px] text-gray-400">
                                <span>⭐ {{ number_format($product->rating, 1) }}</span>
                                <span>{{ number_format($product->sold) }} sold</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $products->links() }}</div>
        @endif
    </div>

    @if($showModal && $selected)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" wire:click.self="closeModal">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto z-10">
                <button wire:click="closeModal" class="absolute top-3 right-3 z-20 w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center text-gray-500 transition text-sm">✕</button>
                <div class="flex flex-col md:flex-row gap-0">
                    <div class="md:w-80 flex-shrink-0 bg-gray-50 p-4 flex flex-col items-center rounded-t-2xl md:rounded-l-2xl md:rounded-tr-none">
                        <div class="w-full aspect-square rounded-xl overflow-hidden bg-white shadow-sm mb-3">
                            <img src="{{ $selected->image ?? 'https://placehold.co/400x400/F3F4F6/9CA3AF?text=No+Image' }}" alt="{{ $selected->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex gap-2 flex-wrap justify-center">
                            @if($selected->discount_percent > 0)
                                <span class="bg-red-100 text-red-600 text-xs font-semibold px-2 py-0.5 rounded-full">{{ $selected->discount_percent }}% OFF</span>
                            @endif
                            @if($selected->is_featured)
                                <span class="bg-orange-100 text-orange-600 text-xs font-semibold px-2 py-0.5 rounded-full">⭐ Featured</span>
                            @endif
                            <span class="{{ $selected->stock > 0 ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} text-xs font-semibold px-2 py-0.5 rounded-full">
                                {{ $selected->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex-1 p-5 flex flex-col">
                        <p class="text-xs text-orange-500 font-medium uppercase tracking-wide mb-1">{{ $selected->category->icon }} {{ $selected->category->name }}</p>
                        <h2 class="text-lg font-bold text-gray-900 mb-3 leading-tight">{{ $selected->name }}</h2>
                        <div class="flex items-center gap-4 mb-4 pb-4 border-b border-gray-100">
                            <div class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="text-sm {{ $i <= round($selected->rating) ? 'text-yellow-400' : 'text-gray-200' }}">★</span>
                                @endfor
                                <span class="text-xs text-gray-500 ml-1">{{ number_format($selected->rating, 1) }}</span>
                            </div>
                            <span class="text-xs text-gray-400">|</span>
                            <span class="text-xs text-gray-500">{{ number_format($selected->reviews_count) }} reviews</span>
                            <span class="text-xs text-gray-400">|</span>
                            <span class="text-xs text-gray-500">{{ number_format($selected->sold) }} sold</span>
                        </div>
                        <div class="mb-4">
                            <div class="flex items-baseline gap-2">
                                <span class="text-2xl font-bold text-orange-500">₱{{ number_format($selected->price, 2) }}</span>
                                @if($selected->original_price)
                                    <span class="text-sm text-gray-400 line-through">₱{{ number_format($selected->original_price, 2) }}</span>
                                @endif
                            </div>
                            @if($selected->discount_percent > 0)
                                <p class="text-xs text-red-500 font-medium mt-0.5">You save ₱{{ number_format($selected->original_price - $selected->price, 2) }}!</p>
                            @endif
                        </div>
                        <div class="mb-5">
                            <h3 class="text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Description</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $selected->description }}</p>
                        </div>
                        <div class="flex items-center gap-2 mb-5 text-sm text-gray-600">
                            <span class="font-medium">Stock:</span>
                            <span class="{{ $selected->stock > 10 ? 'text-green-600' : ($selected->stock > 0 ? 'text-yellow-600' : 'text-red-600') }} font-medium">
                                {{ $selected->stock > 0 ? $selected->stock . ' available' : 'Out of stock' }}
                            </span>
                        </div>
                        <div class="flex gap-2 mt-auto">
                            <button class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2.5 rounded-xl text-sm transition shadow-sm">🛒 Add to Cart</button>
                            <button class="flex-1 bg-red-50 hover:bg-red-100 text-red-500 font-semibold py-2.5 rounded-xl text-sm transition border border-red-200">♥ Wishlist</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
BLADEEOF

cat > resources/views/livewire/admin/product-manager.blade.php << 'BLADEEOF'
@section('page-title', 'Product Management')
<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="text-lg font-bold text-gray-800">Products</h2>
            <p class="text-sm text-gray-500">Manage your product catalog</p>
        </div>
        <button wire:click="create" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-sm flex items-center gap-2">
            <span>+</span> Add Product
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4 flex flex-col sm:flex-row gap-3">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search products..."
               class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
        <select wire:model.live="filterCat" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Price</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden sm:table-cell">Stock</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">Sold</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image ?? 'https://placehold.co/48x48/F3F4F6/9CA3AF?text=?' }}"
                                     alt="" class="w-10 h-10 rounded-lg object-cover bg-gray-100 flex-shrink-0">
                                <div>
                                    <p class="font-medium text-gray-800 leading-tight">{{ Str::limit($product->name, 30) }}</p>
                                    @if($product->is_featured)
                                        <span class="text-[10px] text-orange-500 font-medium">⭐ Featured</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell text-gray-600">{{ $product->category->icon }} {{ $product->category->name }}</td>
                        <td class="px-4 py-3">
                            <span class="font-semibold text-orange-500">₱{{ number_format($product->price, 2) }}</span>
                            @if($product->original_price)
                                <br><span class="text-[11px] text-gray-400 line-through">₱{{ number_format($product->original_price, 2) }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden sm:table-cell">
                            <span class="{{ $product->stock <= 5 ? 'text-red-500 font-medium' : 'text-gray-600' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell text-gray-500">{{ number_format($product->sold) }}</td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive({{ $product->id }})"
                                    class="px-2 py-0.5 rounded-full text-[11px] font-semibold transition {{ $product->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                {{ $product->is_active ? '● Active' : '○ Inactive' }}
                            </button>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="edit({{ $product->id }})" class="px-2.5 py-1 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-lg text-xs font-medium transition">Edit</button>
                                <button wire:click="confirmDelete({{ $product->id }})" class="px-2.5 py-1 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-xs font-medium transition">Delete</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                            <div class="text-4xl mb-2">📦</div>
                            <p>No products yet. <button wire:click="create" class="text-orange-500 hover:underline">Add one</button></p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $products->links() }}</div>
    </div>

    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">{{ $editingId ? 'Edit Product' : 'Add New Product' }}</h3>
                    <button wire:click="closeForm" class="text-gray-400 hover:text-gray-600 text-lg">✕</button>
                </div>
                <form wire:submit.prevent="save" class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Product Name *</label>
                        <input wire:model="name" type="text" placeholder="e.g. Wireless Earbuds Pro"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('name') border-red-400 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Category *</label>
                        <select wire:model="category_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('category_id') border-red-400 @enderror">
                            <option value="">Select category...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Description *</label>
                        <textarea wire:model="description" rows="3" placeholder="Describe the product..."
                                  class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('description') border-red-400 @enderror"></textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Price (₱) *</label>
                            <input wire:model="price" type="number" step="0.01" min="0" placeholder="0.00"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('price') border-red-400 @enderror">
                            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Original Price (₱)</label>
                            <input wire:model="original_price" type="number" step="0.01" min="0" placeholder="Optional"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Stock *</label>
                        <input wire:model="stock" type="number" min="0" placeholder="0"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('stock') border-red-400 @enderror">
                        @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Product Image</label>
                        <input wire:model="image" type="file" accept="image/*"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none">
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        @if($image)
                            <div class="mt-2"><img src="{{ $image->temporaryUrl() }}" alt="Preview" class="w-20 h-20 rounded-lg object-cover border border-gray-200"></div>
                        @elseif($imageUrl)
                            <div class="mt-2 flex items-center gap-2">
                                <img src="{{ $imageUrl }}" alt="Current" class="w-20 h-20 rounded-lg object-cover border border-gray-200">
                                <p class="text-xs text-gray-400">Current image</p>
                            </div>
                        @endif
                    </div>
                    <div class="flex gap-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input wire:model="is_active" type="checkbox" class="w-4 h-4 rounded text-orange-500 focus:ring-orange-300">
                            <span class="text-sm text-gray-700">Active</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input wire:model="is_featured" type="checkbox" class="w-4 h-4 rounded text-orange-500 focus:ring-orange-300">
                            <span class="text-sm text-gray-700">Featured</span>
                        </label>
                    </div>
                    <div class="flex gap-2 pt-2 border-t border-gray-100">
                        <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2.5 rounded-xl text-sm transition">
                            {{ $editingId ? '💾 Update Product' : '✓ Create Product' }}
                        </button>
                        <button type="button" wire:click="closeForm" class="px-4 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm hover:bg-gray-50 transition">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($showDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
                <div class="text-4xl mb-3">🗑️</div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Delete Product?</h3>
                <p class="text-sm text-gray-500 mb-5">This action cannot be undone.</p>
                <div class="flex gap-2">
                    <button wire:click="delete" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl text-sm transition">Yes, Delete</button>
                    <button wire:click="$set('showDelete', false)" class="flex-1 border border-gray-200 text-gray-600 font-semibold py-2.5 rounded-xl text-sm hover:bg-gray-50 transition">Cancel</button>
                </div>
            </div>
        </div>
    @endif
</div>
BLADEEOF

echo "✅ Livewire views created."

# ── 10. Routes ───────────────────────────────────────────────
cat > routes/web.php << 'EOF'
<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\ProductManager;

Route::get('/', function () {
    return view('catalog.index');
})->name('catalog');

require __DIR__ . '/auth.php';

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/products', ProductManager::class)->name('products');
});
EOF

echo "✅ Routes created."

# ── 11. Storage link ─────────────────────────────────────────
php artisan storage:link

# ── 12. Frontend & DB ────────────────────────────────────────
echo "📦 Installing npm packages..."
npm install && npm run build

echo "🗄️  Running migrations and seeding..."
php artisan migrate:fresh --seed

echo ""
echo "✅ =================================="
echo "✅  Setup complete!"
echo "✅ =================================="
echo ""
echo "  Run:  php artisan serve"
echo ""
echo "  Storefront:  http://localhost:8000"
echo "  Admin:       http://localhost:8000/admin"
echo "  Login:       admin@catalog.com / password"
echo ""
