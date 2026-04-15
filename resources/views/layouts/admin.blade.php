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
                <!--<a href="/" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 text-gray-300">
                    🌐 View Store
                </a>-->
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
