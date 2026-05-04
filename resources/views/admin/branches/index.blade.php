@extends('admin.layouts.app')

@section('title', 'Branches Management')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Branches Management</h1>
            <p class="text-gray-600 mt-1">Manage restaurant locations</p>
        </div>
        <a href="{{ route('admin.branches.create') }}" 
           class="bg-gradient-to-r from-orange-600 to-red-600 text-white px-6 py-3 rounded-lg hover:from-orange-700 hover:to-red-700 transition shadow-lg transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>Add New Branch
        </a>
    </div>

    <!-- Branches Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($branches as $branch)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="relative">
                    <img src="{{ $branch->image ? asset('storage/' . $branch->image) : 'https://via.placeholder.com/400x200' }}" 
                         alt="{{ $branch->name }}" class="w-full h-48 object-cover">
                    <div class="absolute top-2 right-2 bg-white rounded-full px-3 py-1 shadow-lg">
                        <span class="text-sm font-bold text-gray-700">
                            <i class="fas fa-chair mr-1 text-orange-500"></i>{{ $branch->tables_count }} tables
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $branch->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        <i class="fas fa-map-marker-alt text-orange-500 mr-2"></i>{{ $branch->address }}
                    </p>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.branches.tables', $branch->id) }}" 
                           class="flex-1 bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition text-center text-sm">
                            <i class="fas fa-chair mr-1"></i>Tables
                        </a>
                        <a href="{{ route('admin.branches.edit', $branch->id) }}" 
                           class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-center text-sm">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('admin.branches.destroy', $branch->id) }}" 
                              onsubmit="return confirm('Are you sure you want to delete this branch?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-store text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No branches found</p>
                <a href="{{ route('admin.branches.create') }}" class="text-orange-600 hover:text-orange-700 mt-2 inline-block">
                    Add your first branch
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="bg-white rounded-xl shadow-lg p-4">
        {{ $branches->links() }}
    </div>

</div>
@endsection
