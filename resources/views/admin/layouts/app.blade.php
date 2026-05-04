<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - SSPICY Restaurant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: true }">
    
    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform bg-gradient-to-b from-orange-600 to-red-600 shadow-xl">
        <div class="h-full px-3 py-4 overflow-y-auto">
            <!-- Logo -->
            <div class="flex items-center justify-between mb-8 px-3">
                <div class="flex items-center">
                    <i class="fas fa-pepper-hot text-white text-3xl mr-3"></i>
                    <span class="text-2xl font-bold text-white">SSPICY</span>
                </div>
            </div>

            <!-- Navigation -->
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 text-white rounded-lg hover:bg-white/20 transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/30' : '' }}">
                        <i class="fas fa-chart-line w-5"></i>
                        <span class="ml-3">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center p-3 text-white rounded-lg hover:bg-white/20 transition {{ request()->routeIs('admin.orders.*') ? 'bg-white/30' : '' }}">
                        <i class="fas fa-shopping-cart w-5"></i>
                        <span class="ml-3">Orders</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reservations.index') }}" class="flex items-center p-3 text-white rounded-lg hover:bg-white/20 transition {{ request()->routeIs('admin.reservations.*') ? 'bg-white/30' : '' }}">
                        <i class="fas fa-calendar-check w-5"></i>
                        <span class="ml-3">Reservations</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center p-3 text-white rounded-lg hover:bg-white/20 transition {{ request()->routeIs('admin.products.*') ? 'bg-white/30' : '' }}">
                        <i class="fas fa-utensils w-5"></i>
                        <span class="ml-3">Products</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center p-3 text-white rounded-lg hover:bg-white/20 transition {{ request()->routeIs('admin.categories.*') ? 'bg-white/30' : '' }}">
                        <i class="fas fa-tags w-5"></i>
                        <span class="ml-3">Categories</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.branches.index') }}" class="flex items-center p-3 text-white rounded-lg hover:bg-white/20 transition {{ request()->routeIs('admin.branches.*') ? 'bg-white/30' : '' }}">
                        <i class="fas fa-store w-5"></i>
                        <span class="ml-3">Branches</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.customers.index') }}" class="flex items-center p-3 text-white rounded-lg hover:bg-white/20 transition {{ request()->routeIs('admin.customers.*') ? 'bg-white/30' : '' }}">
                        <i class="fas fa-users w-5"></i>
                        <span class="ml-3">Customers</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reviews.index') }}" class="flex items-center p-3 text-white rounded-lg hover:bg-white/20 transition {{ request()->routeIs('admin.reviews.*') ? 'bg-white/30' : '' }}">
                        <i class="fas fa-star w-5"></i>
                        <span class="ml-3">Reviews</span>
                    </a>
                </li>
            </ul>

            <!-- Logout -->
            <div class="absolute bottom-4 left-0 right-0 px-3">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full p-3 text-white rounded-lg hover:bg-white/20 transition">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span class="ml-3">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div :class="sidebarOpen ? 'ml-64' : 'ml-0'" class="transition-all duration-300">
        
        <!-- Top Navbar -->
        <nav class="bg-white border-b border-gray-200 px-4 py-3 sticky top-0 z-30 shadow-sm">
            <div class="flex items-center justify-between">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 text-gray-600 rounded-lg hover:bg-gray-100">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center text-white font-bold">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="p-6">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                     class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-green-700 hover:text-green-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
                     class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-red-700 hover:text-red-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
