@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div>
        <a href="{{ route('admin.categories.index') }}" class="text-orange-600 hover:text-orange-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-2"></i>Back to Categories
        </a>
        <h1 class="text-3xl font-bold text-gray-800">Edit Category</h1>
        <p class="text-gray-600 mt-1">Update category information</p>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-lg p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Category Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Category Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                       placeholder="e.g., Burgers, Pizza, Desserts">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category Image -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Category Image
                </label>
                <input type="file" name="image" accept="image/*"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                @if($category->image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-48 h-24 object-cover rounded-lg">
                    </div>
                @endif
                <p class="text-sm text-gray-500 mt-1">Recommended size: 400x200px</p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex space-x-4 pt-6 border-t">
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-orange-600 to-red-600 text-white px-6 py-3 rounded-lg hover:from-orange-700 hover:to-red-700 transition font-semibold shadow-lg">
                    <i class="fas fa-save mr-2"></i>Update Category
                </button>
                <a href="{{ route('admin.categories.index') }}" 
                   class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition font-semibold text-center">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>

        </form>
    </div>

</div>
@endsection
