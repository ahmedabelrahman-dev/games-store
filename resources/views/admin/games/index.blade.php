@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900">
    <!-- Admin Header -->
    <div class="bg-gray-800 border-b border-gray-700 py-6">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-white">Manage Games</h1>
            <a href="{{ route('admin.games.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                + Add Game
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
        @if(session('success'))
            <div class="bg-green-900 border border-green-700 text-green-300 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Games Table -->
        <div class="bg-gray-800 rounded-lg overflow-hidden">
            @if($games->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Title</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Category</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Price</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Created</th>
                                <th class="px-6 py-3 text-left text-gray-300 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($games as $game)
                                <tr class="border-b border-gray-700 hover:bg-gray-700 transition">
                                    <td class="px-6 py-4 text-white font-semibold">{{ $game->title }}</td>
                                    <td class="px-6 py-4 text-gray-300">{{ $game->category->name }}</td>
                                    <td class="px-6 py-4 text-gray-300">
                                        @if($game->price > 0)
                                            ${{ number_format($game->price, 2) }}
                                        @else
                                            Free
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-300">{{ $game->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('admin.games.edit', $game) }}" class="text-blue-400 hover:text-blue-300 font-semibold text-sm">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.games.delete', $game) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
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
                    {{ $games->links() }}
                </div>
            @else
                <div class="p-12 text-center">
                    <p class="text-gray-400 text-lg mb-4">No games yet. Create your first game!</p>
                    <a href="{{ route('admin.games.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition inline-block">
                        + Add Game
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
