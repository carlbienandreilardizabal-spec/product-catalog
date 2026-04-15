<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 font-sans antialiased">
<div class="min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-56 bg-gray-900 text-gray-200 flex flex-col fixed inset-y-0">
        <div class="px-6 py-5 border-b border-gray-700">
            <a href="/" class="text-white font-bold text-lg flex items-center gap-2">
                <span></span> ShopCatalog
            </a>
            <p class="text-gray-400 text-xs mt-0.5">Admin Panel</p>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1">
            <a href="{{ route('admin.products') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 text-gray-300">
                Products
            </a>
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium bg-orange-500 text-white">
                Dashboard
            </a>
            <a href="/" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 text-gray-300">
                View Store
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

    {{-- Main --}}
    <div class="ml-56 flex-1 flex flex-col">
        <header class="bg-white border-b border-gray-200 px-6 h-14 flex items-center justify-between">
            <h1 class="font-semibold text-gray-700 text-sm">Dashboard</h1>
            <span class="text-xs text-gray-400">{{ auth()->user()->email }}</span>
        </header>

        <main class="flex-1 p-6">
            @php
                $totalProducts   = \App\Models\Product::count();
                $activeProducts  = \App\Models\Product::where('is_active', true)->count();
                $totalSold       = \App\Models\Product::sum('sold');
                $totalCategories = \App\Models\Category::count();
            @endphp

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
                    <p class="text-2xl font-bold text="text-gray-800">{{ $totalCategories }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="font-semibold text-gray-700 mb-4">Quick Actions</h3>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.products') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        📦 Manage Products
                    </a>
                    <a href="/" target="_blank" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                        🌐 View Storefront
                    </a>
                </div>
            </div>
        </main>
    </div>
</div>
@livewireScripts
</body>
</html>