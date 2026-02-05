@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900">
    <!-- Admin Header -->
    <div class="bg-gray-800 border-b border-gray-700 py-6">
        <div class="max-w-2xl mx-auto px-4">
            <h1 class="text-3xl font-bold text-white">Edit Game: {{ $game->title }}</h1>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 py-12">
        <div class="bg-gray-800 rounded-lg p-8">
            <form action="{{ route('admin.games.update', $game) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <!-- Title -->
                <div class="mb-6">
                    <label for="title" class="block text-white font-semibold mb-2">Game Title *</label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        required
                        class="w-full px-4 py-2 bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-purple-500 focus:outline-none @error('title') border-red-500 @enderror"
                        value="{{ old('title', $game->title) }}"
                    />
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label for="description" class="block text-white font-semibold mb-2">Description *</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="6"
                        required
                        class="w-full px-4 py-2 bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-purple-500 focus:outline-none @error('description') border-red-500 @enderror"
                    >{{ old('description', $game->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div class="mb-6">
                    <label for="price" class="block text-white font-semibold mb-2">Price ($) *</label>
                    <input 
                        type="number" 
                        id="price" 
                        name="price" 
                        step="0.01"
                        min="0"
                        required
                        class="w-full px-4 py-2 bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-purple-500 focus:outline-none @error('price') border-red-500 @enderror"
                        value="{{ old('price', $game->price) }}"
                    />
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div class="mb-6">
                    <label for="category_id" class="block text-white font-semibold mb-2">Category *</label>
                    <select 
                        id="category_id" 
                        name="category_id" 
                        required
                        class="w-full px-4 py-2 bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-purple-500 focus:outline-none @error('category_id') border-red-500 @enderror"
                    >
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $game->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Release Date -->
                <div class="mb-6">
                    <label for="release_date" class="block text-white font-semibold mb-2">Release Date</label>
                    <input 
                        type="date" 
                        id="release_date" 
                        name="release_date"
                        class="w-full px-4 py-2 bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-purple-500 focus:outline-none @error('release_date') border-red-500 @enderror"
                        value="{{ old('release_date', $game->release_date?->format('Y-m-d')) }}"
                    />
                    @error('release_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cover Image -->
                <div class="mb-6">
                    @if($game->cover_image)
                        <div class="mb-4">
                            <p class="text-white font-semibold mb-2">Current Image:</p>
                            <img src="{{ asset('storage/' . $game->cover_image) }}" alt="{{ $game->title }}" class="max-w-xs rounded-lg">
                        </div>
                    @endif

                    <label for="cover_image" class="block text-white font-semibold mb-2">Cover Image</label>
                    <input 
                        type="file" 
                        id="cover_image" 
                        name="cover_image"
                        accept="image/*"
                        class="w-full px-4 py-2 bg-gray-700 text-white rounded-lg border border-gray-600 focus:border-purple-500 focus:outline-none @error('cover_image') border-red-500 @enderror"
                    />
                    <p class="text-gray-400 text-sm mt-1">Max 2MB. Supported: JPEG, PNG, JPG, GIF</p>
                    @error('cover_image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button 
                        type="submit" 
                        class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg font-semibold transition"
                    >
                        Update Game
                    </button>
                    <a 
                        href="{{ route('admin.games') }}" 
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
