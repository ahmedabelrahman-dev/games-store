@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900">
    <!-- Admin Header -->
    <div class="bg-gray-800 border-b border-gray-700 py-6">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-3xl font-bold text-white">Admin Dashboard</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Total Games -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h3 class="text-gray-400 text-sm font-semibold mb-2">Total Games</h3>
                <p class="text-3xl font-bold text-purple-400">{{ $totalGames }}</p>
            </div>

            <!-- Total Categories -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h3 class="text-gray-400 text-sm font-semibold mb-2">Total Categories</h3>
                <p class="text-3xl font-bold text-purple-400">{{ $totalCategories }}</p>
            </div>

            <!-- Recent Games -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h3 class="text-gray-400 text-sm font-semibold mb-2">Recent Games</h3>
                <p class="text-3xl font-bold text-purple-400">{{ count($recentGames) }}</p>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            <a href="{{ route('admin.games') }}" class="bg-purple-600 hover:bg-purple-700 text-white py-4 px-6 rounded-lg font-bold text-center transition">
                Manage Games
            </a>
            <a href="{{ route('admin.categories') }}" class="bg-purple-600 hover:bg-purple-700 text-white py-4 px-6 rounded-lg font-bold text-center transition">
                Manage Categories
            </a>
        </div>

        <!-- Recent Games List -->
        <div class="bg-gray-800 rounded-lg overflow-hidden">
            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                <h2 class="text-xl font-bold text-white">Recent Games</h2>
            </div>
            
            @if($recentGames->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Title</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Category</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Price</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentGames as $game)
                                <tr class="border-b border-gray-700 hover:bg-gray-700">
                                    <td class="px-6 py-4 text-white">{{ $game->title }}</td>
                                    <td class="px-6 py-4 text-gray-300">{{ $game->category->name }}</td>
                                    <td class="px-6 py-4 text-gray-300">
                                        @if($game->price > 0)
                                            ${{ number_format($game->price, 2) }}
                                        @else
                                            Free
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-300">{{ $game->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center">
                    <p class="text-gray-400">No games yet. <a href="{{ route('admin.games.create') }}" class="text-purple-400 hover:text-purple-300">Create one</a></p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
