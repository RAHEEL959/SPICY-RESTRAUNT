@extends('admin.layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-orange-600 hover:text-orange-700 mb-2 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Back to Orders
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Order #{{ $order->order_number }}</h1>
            <p class="text-gray-600 mt-1">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
        </div>
        <div>
            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="inline">
                @csrf
                <select name="status" onchange="this.form.submit()" 
                        class="px-4 py-2 rounded-lg font-medium border-2 cursor-pointer
                        @if($order->status == 'pending') border-yellow-500 bg-yellow-50 text-yellow-800
                        @elseif($order->status == 'preparing') border-blue-500 bg-blue-50 text-blue-800
                        @elseif($order->status == 'ready') border-purple-500 bg-purple-50 text-purple-800
                        @elseif($order->status == 'completed') border-green-500 bg-green-50 text-green-800
                        @else border-red-500 bg-red-50 text-red-800
                        @endif">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                    <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Ready</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Order Items -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-shopping-bag text-orange-500 mr-2"></i>Order Items
                </h3>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-4">
                                <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : 'https://via.placeholder.com/80' }}" 
                                     alt="{{ $item->product->name }}" class="w-20 h-20 rounded-lg object-cover">
                                <div>
                                    <h4 class="font-semibold text-gray-800">{{ $item->product->name }}</h4>
                                    <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                                    <p class="text-sm text-gray-600">Price: ${{ number_format($item->price, 2) }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-800">${{ number_format($item->price * $item->quantity, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="mt-6 pt-6 border-t border-gray-200 space-y-2">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal:</span>
                        <span class="font-semibold">${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Delivery Fee:</span>
                        <span class="font-semibold">${{ number_format($order->delivery_fee, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold text-gray-800 pt-2 border-t border-gray-200">
                        <span>Total:</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Info -->
        <div class="space-y-6">
            
            <!-- Customer Info -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-user text-blue-500 mr-2"></i>Customer Info
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-semibold text-gray-800">{{ $order->user->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-semibold text-gray-800">{{ $order->user->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Mobile</p>
                        <p class="font-semibold text-gray-800">{{ $order->user->mobile ?? 'N/A' }}</p>
                    </div>
                    @if($order->user->address)
                        <div>
                            <p class="text-sm text-gray-600">Address</p>
                            <p class="font-semibold text-gray-800">{{ $order->user->address }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Details -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-info-circle text-purple-500 mr-2"></i>Order Details
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Order Type</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            {{ $order->order_type == 'delivery' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                            <i class="fas {{ $order->order_type == 'delivery' ? 'fa-truck' : 'fa-shopping-bag' }} mr-2"></i>
                            {{ ucfirst($order->order_type) }}
                        </span>
                    </div>
                    @if($order->branch)
                        <div>
                            <p class="text-sm text-gray-600">Branch</p>
                            <p class="font-semibold text-gray-800">{{ $order->branch->name }}</p>
                        </div>
                    @endif
                    @if($order->pickup_code)
                        <div>
                            <p class="text-sm text-gray-600">Pickup Code</p>
                            <p class="text-2xl font-bold text-orange-600">{{ $order->pickup_code }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-600">Order Date</p>
                        <p class="font-semibold text-gray-800">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
