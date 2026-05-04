@extends('admin.layouts.app')

@section('title', 'Reviews Management')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Reviews Management</h1>
            <p class="text-gray-600 mt-1">Manage customer reviews and ratings</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <form method="GET" class="flex gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter by Rating</label>
                <select name="rating" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                    <option value="">All Ratings</option>
                    <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                    <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Stars</option>
                    <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Stars</option>
                    <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Stars</option>
                    <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Star</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Reviews Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($reviews as $review)
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
                <!-- Product Info -->
                <div class="flex items-center space-x-3 mb-4">
                    <img src="{{ $review->product->image ? asset('storage/' . $review->product->image) : 'https://via.placeholder.com/60' }}" 
                         alt="{{ $review->product->name }}" class="w-16 h-16 rounded-lg object-cover">
                    <div>
                        <h4 class="font-bold text-gray-800">{{ $review->product->name }}</h4>
                        <p class="text-sm text-gray-500">{{ $review->product->category->name ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Rating -->
                <div class="flex items-center mb-3">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-500' : 'text-gray-300' }}"></i>
                    @endfor
                    <span class="ml-2 text-sm font-semibold text-gray-700">{{ $review->rating }}/5</span>
                </div>

                <!-- Comment -->
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $review->comment ?? 'No comment provided' }}</p>

                <!-- Customer Info -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <div class="flex items-center space-x-2">
                        @if($review->user->profile_image)
                            <img src="{{ asset('storage/' . $review->user->profile_image) }}" 
                                 alt="{{ $review->user->name }}" class="w-8 h-8 rounded-full object-cover">
                        @else
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center text-white text-xs font-bold">
                                {{ substr($review->user->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $review->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $review->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this review?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="text-red-600 hover:text-red-700 transition">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-star text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No reviews found</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="bg-white rounded-xl shadow-lg p-4">
        {{ $reviews->links() }}
    </div>

</div>
@endsection
