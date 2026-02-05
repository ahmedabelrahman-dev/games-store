@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900">
    <!-- Admin Header -->
    <div class="bg-gray-800 border-b border-gray-700 py-6">
        <div class="max-w-2xl mx-auto px-4">
            <h1 class="text-3xl font-bold text-white">Edit Category: {{ $category->name }}</h1>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 py-12">
        <div class="bg-gray-800 rounded-lg p-8">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PATCH')

                <!-- Name -->
                <div class="mb-6">
                    <label for="name" class="block text-white font-semibold mb-2">Category Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required
                        class="w-full px-4 py-2 bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-purple-500 focus:outline-none @error('name') border-red-500 @enderror"
                        value="{{ old('name', $category->name) }}"
                    />
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Icon -->
                <div class="mb-6">
                    <label for="icon" class="block text-white font-semibold mb-2">Icon (Optional)</label>
                    <input 
                        type="text" 
                        id="icon" 
                        name="icon"
                        class="w-full px-4 py-2 bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-purple-500 focus:outline-none @error('icon') border-red-500 @enderror"
                        value="{{ old('icon', $category->icon) }}"
                        placeholder="e.g., 🎮, 🎯, 🏎️..."
                    />
                    <p class="text-gray-400 text-sm mt-1">Add an emoji or icon name for the category</p>
                    @error('icon')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button 
                        type="submit" 
                        class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg font-semibold transition"
                    >
                        Update Category
                    </button>
                    <a 
                        href="{{ route('admin.categories') }}" 
                        class="flex-1 bg-gray-700 hover:bg-gray-600 text-white py-2 rounded-lg font-semibold transition text-center"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
