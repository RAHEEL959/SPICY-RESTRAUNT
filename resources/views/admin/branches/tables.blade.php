@extends('admin.layouts.app')

@section('title', 'Manage Tables')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div>
        <a href="{{ route('admin.branches.index') }}" class="text-orange-600 hover:text-orange-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-2"></i>Back to Branches
        </a>
        <h1 class="text-3xl font-bold text-gray-800">{{ $branch->name }} - Tables</h1>
        <p class="text-gray-600 mt-1">Manage tables for this branch</p>
    </div>

    <!-- Add Table Form -->
    <div class="bg-white rounded-xl shadow-lg p-6" x-data="{ showForm: false }">
        <button @click="showForm = !showForm" 
                class="bg-gradient-to-r from-orange-600 to-red-600 text-white px-6 py-3 rounded-lg hover:from-orange-700 hover:to-red-700 transition shadow-lg">
            <i class="fas fa-plus mr-2"></i>Add New Table
        </button>

        <div x-show="showForm" x-cloak class="mt-6 pt-6 border-t">
            <form method="POST" action="{{ route('admin.branches.tables.store', $branch->id) }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Table Number</label>
                    <input type="text" name="table_number" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500"
                           placeholder="e.g., T1, A5">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                    <input type="number" name="capacity" min="1" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500"
                           placeholder="e.g., 4">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select name="type" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                        <option value="Regular">Regular</option>
                        <option value="VIP">VIP</option>
                        <option value="Outdoor">Outdoor</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-save mr-2"></i>Add Table
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($branch->tables as $table)
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center text-white font-bold text-lg">
                            <i class="fas fa-chair"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">{{ $table->table_number }}</h3>
                            <p class="text-sm text-gray-500">
                                <span class="inline-block px-2 py-1 rounded-full text-xs
                                    @if($table->type == 'VIP') bg-purple-100 text-purple-800
                                    @elseif($table->type == 'Outdoor') bg-green-100 text-green-800
                                    @else bg-blue-100 text-blue-800
                                    @endif">
                                    {{ $table->type }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-users w-5 text-orange-500"></i>
                        <span class="ml-2 text-sm">Capacity: {{ $table->capacity }} people</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.branches.tables.destroy', [$branch->id, $table->id]) }}" 
                      onsubmit="return confirm('Are you sure you want to delete this table?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                        <i class="fas fa-trash mr-1"></i>Delete Table
                    </button>
                </form>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-chair text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No tables added yet</p>
                <p class="text-gray-400 text-sm">Click "Add New Table" to get started</p>
            </div>
        @endforelse
    </div>

</div>
@endsection
