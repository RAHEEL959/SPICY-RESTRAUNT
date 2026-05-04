@extends('admin.layouts.app')

@section('title', 'Categories Management')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Categories Management</h1>
            <p class="text-gray-600 mt-1">Organize your menu categories</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" 
           class="bg-gradient-to-r from-orange-600 to-red-600 text-white px-6 py-3 rounded-lg hover:from-orange-700 hover:to-red-700 transition shadow-lg transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>Add New Category
        </a>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($categories as $category)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
                <div class="relative">
                    <img src="{{ $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/400x200' }}" 
                         alt="{{ $category->name }}" class="w-full h-40 object-cover">
                    <div class="absolute top-2 right-2 bg-white rounded-full px-3 py-1 shadow-lg">
                        <span class="text-sm font-bold text-gray-700">{{ $category->products_count }} items</span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">{{ $category->name }}</h3>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.categories.edit', $category->id) }}" 
                           class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-center text-sm">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" 
                              onsubmit="return confirm('Are you sure? This will affect {{ $category->products_count }} products.')" class="flex-1">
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
                <i class="fas fa-tags text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No categories found</p>
                <a href="{{ route('admin.categories.create') }}" class="text-orange-600 hover:text-orange-700 mt-2 inline-block">
                    Add your first category
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="bg-white rounded-xl shadow-lg p-4">
        {{ $categories->links() }}
    </div>

</div>
@endsection
