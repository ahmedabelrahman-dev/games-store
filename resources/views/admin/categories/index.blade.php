@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900">
    <!-- Admin Header -->
    <div class="bg-gray-800 border-b border-gray-700 py-6">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-white">Manage Categories</h1>
            <a href="{{ route('admin.categories.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                + Add Category
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
        @if(session('success'))
            <div class="bg-green-900 border border-green-700 text-green-300 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Categories Table -->
        <div class="bg-gray-800 rounded-lg overflow-hidden">
            @if($categories->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Name</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Icon</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Games</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr class="border-b border-gray-700 hover:bg-gray-700 transition">
                                    <td class="px-6 py-4 text-white font-semibold">{{ $category->name }}</td>
                                    <td class="px-6 py-4 text-gray-300">{{ $category->icon ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 text-gray-300">{{ $category->games_count }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-400 hover:text-blue-300 font-semibold text-sm">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.categories.delete', $category) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure? All games in this category will be deleted.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-400 hover:text-red-300 font-semibold text-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="px-6 py-4 bg-gray-700">
                    {{ $categories->links() }}
                </div>
            @else
                <div class="p-12 text-center">
                    <p class="text-gray-400 text-lg mb-4">No categories yet. Create your first category!</p>
                    <a href="{{ route('admin.categories.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition inline-block">
                        + Add Category
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
