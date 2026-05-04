@extends('admin.layouts.app')

@section('title', 'Customer Details')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div>
        <a href="{{ route('admin.customers.index') }}" class="text-orange-600 hover:text-orange-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-2"></i>Back to Customers
        </a>
        <h1 class="text-3xl font-bold text-gray-800">Customer Profile</h1>
        <p class="text-gray-600 mt-1">View customer information and activity</p>
    </div>

    <!-- Customer Info Card -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-start space-x-6">
            @if($customer->profile_image)
                <img src="{{ asset('storage/' . $customer->profile_image) }}" 
                     alt="{{ $customer->name }}" class="w-24 h-24 rounded-full object-cover">
            @else
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center text-white font-bold text-3xl">
                    {{ substr($customer->name, 0, 1) }}
                </div>
            @endif
            <div class="flex-1">
                <div class="flex items-center space-x-3 mb-2">
                    <h2 class="text-2xl font-bold text-gray-800">{{ $customer->name }}</h2>
                    @if($customer->is_verified)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Verified
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-1"></i>Not Verified
                        </span>
                    @endif
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-semibold text-gray-800">{{ $customer->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Mobile</p>
                        <p class="font-semibold text-gray-800">{{ $customer->mobile ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Member Since</p>
                        <p class="font-semibold text-gray-800">{{ $customer->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                @if($customer->address)
                    <div class="mt-4">
                        <p class="text-sm text-gray-600">Address</p>
                        <p class="font-semibold text-gray-800">{{ $customer->address }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Orders</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $customer->orders->count() }}</h3>
                </div>
                <div class="bg-white/20 rounded-full p-4">
                    <i class="fas fa-shopping-cart text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Reservations</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $customer->reservations->count() }}</h3>
                </div>
                <div class="bg-white/20 rounded-full p-4">
                    <i class="fas fa-calendar-check text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Total Spent</p>
                    <h3 class="text-4xl font-bold mt-2">${{ number_format($customer->orders->sum('total'), 2) }}</h3>
                </div>
                <div class="bg-white/20 rounded-full p-4">
                    <i class="fas fa-dollar-sign text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-shopping-cart text-blue-500 mr-2"></i>Recent Orders
        </h3>
        <div class="space-y-3">
            @forelse($customer->orders->take(5) as $order)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $order->order_number }}</p>
                        <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</p>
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

    <!-- Recent Reservations -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-calendar-check text-purple-500 mr-2"></i>Recent Reservations
        </h3>
        <div class="space-y-3">
            @forelse($customer->reservations->take(5) as $reservation)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $reservation->branch->name ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500">
                            Table {{ $reservation->table->table_number ?? 'N/A' }} - 
                            {{ \Carbon\Carbon::parse($reservation->res_date)->format('M d, Y') }} at {{ $reservation->res_time }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">{{ $reservation->total_guests }} guests</p>
                        <span class="inline-block px-2 py-1 text-xs rounded-full
                            @if($reservation->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($reservation->status == 'confirmed') bg-green-100 text-green-800
                            @elseif($reservation->status == 'completed') bg-blue-100 text-blue-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($reservation->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No reservations yet</p>
            @endforelse
        </div>
    </div>

    <!-- Reviews -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-star text-yellow-500 mr-2"></i>Reviews
        </h3>
        <div class="space-y-3">
            @forelse($customer->reviews as $review)
                <div class="p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center justify-between mb-2">
                        <p class="font-semibold text-gray-800">{{ $review->product->name ?? 'N/A' }}</p>
                        <div class="flex items-center">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-sm {{ $i <= $review->rating ? 'text-yellow-500' : 'text-gray-300' }}"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="text-sm text-gray-600">{{ $review->comment ?? 'No comment' }}</p>
                    <p class="text-xs text-gray-500 mt-2">{{ $review->created_at->format('M d, Y') }}</p>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No reviews yet</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
