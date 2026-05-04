@extends('admin.layouts.app')

@section('title', 'Reservation Details')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.reservations.index') }}" class="text-orange-600 hover:text-orange-700 mb-2 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Back to Reservations
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Reservation Details</h1>
            <p class="text-gray-600 mt-1">Reservation ID: #{{ $reservation->id }}</p>
        </div>
        <div>
            <form method="POST" action="{{ route('admin.reservations.status', $reservation->id) }}" class="inline">
                @csrf
                <select name="status" onchange="this.form.submit()" 
                        class="px-4 py-2 rounded-lg font-medium border-2 cursor-pointer
                        @if($reservation->status == 'pending') border-yellow-500 bg-yellow-50 text-yellow-800
                        @elseif($reservation->status == 'confirmed') border-green-500 bg-green-50 text-green-800
                        @elseif($reservation->status == 'completed') border-blue-500 bg-blue-50 text-blue-800
                        @else border-red-500 bg-red-50 text-red-800
                        @endif">
                    <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ $reservation->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Customer Info -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-user text-blue-500 mr-2"></i>Customer Information
            </h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Name</p>
                    <p class="font-semibold text-gray-800">{{ $reservation->user->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-semibold text-gray-800">{{ $reservation->user->email ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Mobile</p>
                    <p class="font-semibold text-gray-800">{{ $reservation->user->mobile ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Reservation Details -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-calendar-check text-purple-500 mr-2"></i>Reservation Details
            </h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Branch</p>
                    <p class="font-semibold text-gray-800">{{ $reservation->branch->name ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $reservation->branch->address ?? '' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Table</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                        <i class="fas fa-chair mr-1"></i>{{ $reservation->table->table_number ?? 'N/A' }}
                        ({{ $reservation->table->type ?? 'N/A' }})
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Date & Time</p>
                    <p class="font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($reservation->res_date)->format('l, F d, Y') }}
                    </p>
                    <p class="text-sm text-gray-500">{{ $reservation->res_time }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Number of Guests</p>
                    <p class="font-semibold text-gray-800">{{ $reservation->total_guests }} people</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Booked On</p>
                    <p class="font-semibold text-gray-800">{{ $reservation->created_at->format('M d, Y h:i A') }}</p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
