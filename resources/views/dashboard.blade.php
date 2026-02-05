@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-white">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="text-gray-400 mt-2">Track your activity, discover new games, and manage your account.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-sm text-gray-400">Total Games</p>
                <p class="text-3xl font-bold text-purple-400 mt-2">{{ $totalGames }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-sm text-gray-400">Total Categories</p>
                <p class="text-3xl font-bold text-purple-400 mt-2">{{ $totalCategories }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-sm text-gray-400">Store Reviews</p>
                <p class="text-3xl font-bold text-purple-400 mt-2">{{ $totalReviews }}</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
                <p class="text-sm text-gray-400">Your Reviews</p>
                <p class="text-3xl font-bold text-purple-400 mt-2">{{ $userReviews }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-gray-800 rounded-lg border border-gray-700">
                <div class="px-6 py-4 border-b border-gray-700 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-white">Recently Added Games</h2>
                    <a href="{{ route('games.index') }}" class="text-sm text-purple-400 hover:text-purple-300">View all</a>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($recentGames as $game)
                        <a href="{{ route('games.show', $game->slug) }}" class="group bg-gray-900 rounded-lg border border-gray-700 p-4 hover:border-purple-500 transition">
                            <h3 class="text-white font-semibold group-hover:text-purple-400 transition">{{ $game->title }}</h3>
                            <p class="text-sm text-gray-400 mt-1">{{ $game->category->name ?? 'Uncategorized' }}</p>
                            <p class="text-xs text-gray-500 mt-2">Released {{ optional($game->release_date)->format('M d, Y') ?? 'TBA' }}</p>
                        </a>
                    @empty
                        <p class="text-gray-400">No games added yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="px-6 py-4 border-b border-gray-700">
                    <h2 class="text-lg font-semibold text-white">Your Recent Reviews</h2>
                </div>
                <div class="p-6 space-y-4">
                    @forelse($recentReviews as $review)
                        <div class="bg-gray-900 rounded-lg border border-gray-700 p-4">
                            <p class="text-white font-semibold">{{ $review->game->title ?? 'Game Removed' }}</p>
                            <p class="text-sm text-gray-400 mt-1">{{ $review->created_at->diffForHumans() }}</p>
                            <p class="text-sm text-gray-300 mt-2 line-clamp-2">{{ $review->body }}</p>
                        </div>
                    @empty
                        <p class="text-gray-400">You haven't posted any reviews yet.</p>
                    @endforelse

                    <div class="pt-4 border-t border-gray-700">
                        <a href="{{ route('games.index') }}" class="text-sm text-purple-400 hover:text-purple-300">Browse games to review →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
