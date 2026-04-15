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
    <<nav style="background: linear-gradient(90deg, #7F1D1D 0%, #DC2626 50%, #EA580C 100%);" class="text-white sticky top-0 z-40 shadow-md">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-14">
            <a href="/" class="flex items-center gap-2 text-white font-bold text-xl tracking-tight">
                <span class="text-2xl">🛍</span> SARI-SARI SHOP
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
