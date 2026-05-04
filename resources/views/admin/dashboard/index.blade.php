@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Overview</h1>
            <p class="text-gray-600 mt-1">Welcome back! Here's what's happening today.</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-600">{{ now()->format('l, F j, Y') }}</p>
            <p class="text-xs text-gray-500">{{ now()->format('h:i A') }}</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Orders Today -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Orders Today</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $stats['orders_today'] }}</h3>
                    <p class="text-blue-100 text-xs mt-2">
                        <i class="fas fa-arrow-up mr-1"></i>This Week: {{ $stats['orders_week'] }}
                    </p>
                </div>
                <div class="bg-white/20 rounded-full p-4">
                    <i class="fas fa-shopping-cart text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Revenue Today -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Revenue Today</p>
                    <h3 class="text-4xl font-bold mt-2">${{ number_format($stats['revenue_today'], 2) }}</h3>
                    <p class="text-green-100 text-xs mt-2">
                        <i class="fas fa-arrow-up mr-1"></i>This Month: ${{ number_format($stats['revenue_month'], 2) }}
                    </p>
                </div>
                <div class="bg-white/20 rounded-full p-4">
                    <i class="fas fa-dollar-sign text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Reservations -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Active Reservations</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $stats['active_reservations'] }}</h3>
                    <p class="text-purple-100 text-xs mt-2">
                        <i class="fas fa-calendar-check mr-1"></i>Confirmed & Pending
                    </p>
                </div>
                <div class="bg-white/20 rounded-full p-4">
                    <i class="fas fa-calendar-alt text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-gradient-to-br from-orange-500 to-red-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Pending Orders</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $stats['pending_orders'] }}</h3>
                    <p class="text-orange-100 text-xs mt-2">
                        <i class="fas fa-clock mr-1"></i>Needs Attention
                    </p>
                </div>
                <div class="bg-white/20 rounded-full p-4">
                    <i class="fas fa-exclamation-circle text-3xl"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-chart-line text-green-500 mr-2"></i>Revenue Trend (Last 7 Days)
            </h3>
            <canvas id="revenueChart" height="250"></canvas>
        </div>

        <!-- Orders by Type -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-chart-pie text-blue-500 mr-2"></i>Orders by Type
            </h3>
            <canvas id="orderTypeChart" height="250"></canvas>
        </div>

    </div>

    <!-- Tables Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Popular Products -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-fire text-orange-500 mr-2"></i>Popular Products
            </h3>
            <div class="space-y-3">
                @forelse($popularProducts as $product)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/50' }}" 
                                 alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                                <p class="text-sm text-gray-500">${{ number_format($product->price, 2) }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-orange-600">{{ $product->reviews_count }} reviews</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No products yet</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-receipt text-blue-500 mr-2"></i>Recent Orders
            </h3>
            <div class="space-y-3">
                @forelse($recentOrders as $order)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $order->order_number }}</p>
                            <p class="text-sm text-gray-500">{{ $order->user->name ?? 'Guest' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-800">${{ number_format($order->total, 2) }}</p>
                            <span class="inline-block px-2 py-1 text-xs rounded-full
                                @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status == 'completed') bg-green-100 text-green-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No orders yet</p>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow p-6 text-center">
            <i class="fas fa-users text-4xl text-blue-500 mb-3"></i>
            <h4 class="text-2xl font-bold text-gray-800">{{ $stats['total_customers'] }}</h4>
            <p class="text-gray-600 text-sm">Total Customers</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 text-center">
            <i class="fas fa-utensils text-4xl text-green-500 mb-3"></i>
            <h4 class="text-2xl font-bold text-gray-800">{{ $stats['total_products'] }}</h4>
            <p class="text-gray-600 text-sm">Total Products</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 text-center">
            <i class="fas fa-store text-4xl text-purple-500 mb-3"></i>
            <h4 class="text-2xl font-bold text-gray-800">{{ $stats['total_branches'] }}</h4>
            <p class="text-gray-600 text-sm">Total Branches</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 text-center">
            <i class="fas fa-user-plus text-4xl text-orange-500 mb-3"></i>
            <h4 class="text-2xl font-bold text-gray-800">{{ $stats['new_users_month'] }}</h4>
            <p class="text-gray-600 text-sm">New Users (Month)</p>
        </div>
    </div>

</div>

@push('scripts')
<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueChart->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))) !!},
            datasets: [{
                label: 'Revenue ($)',
                data: {!! json_encode($revenueChart->pluck('revenue')) !!},
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Order Type Chart
    const orderTypeCtx = document.getElementById('orderTypeChart').getContext('2d');
    new Chart(orderTypeCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($ordersByType->pluck('order_type')->map(fn($t) => ucfirst($t))) !!},
            datasets: [{
                data: {!! json_encode($ordersByType->pluck('count')) !!},
                backgroundColor: ['#3b82f6', '#f59e0b', '#10b981', '#ef4444']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
@endpush
@endsection
