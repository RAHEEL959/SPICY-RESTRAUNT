@extends('admin.layouts.app')

@section('title', 'Products Management')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Products Management</h1>
            <p class="text-gray-600 mt-1">Manage your menu items</p>
        </div>
        <a href="{{ route('admin.products.create') }}" 
           class="bg-gradient-to-r from-orange-600 to-red-600 text-white px-6 py-3 rounded-lg hover:from-orange-700 hover:to-red-700 transition shadow-lg transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>Add New Product
        </a>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
                <div class="relative">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/400x300' }}" 
                         alt="{{ $product->name }}" class="w-full h-48 object-cover">
                    @if($product->is_popular)
                        <span class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                            <i class="fas fa-fire mr-1"></i>Popular
                        </span>
                    @endif
                </div>
                <div class="p-4">
                    <div class="mb-2">
                        <span class="inline-block px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $product->description }}</p>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-2xl font-bold text-orange-600">${{ number_format($product->price, 2) }}</span>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.products.edit', $product->id) }}" 
                           class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-center text-sm">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" 
                              onsubmit="return confirm('Are you sure you want to delete this product?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-utensils text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No products found</p>
                <a href="{{ route('admin.products.create') }}" class="text-orange-600 hover:text-orange-700 mt-2 inline-block">
                    Add your first product
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="bg-white rounded-xl shadow-lg p-4">
        {{ $products->links() }}
    </div>

</div>
@endsection
