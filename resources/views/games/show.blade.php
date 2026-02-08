@extends('layouts.app')

@section('content')
@php $isDark = session('theme', 'dark') === 'dark'; @endphp
<div class="min-h-screen {{ $isDark ? 'bg-gray-900' : 'bg-gray-50' }} py-12">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Back Button -->
        <a href="{{ route('games.index') }}" class="text-purple-400 hover:text-purple-300 mb-6 inline-block">
            ← Back to Games
        </a>

        <!-- Game Header -->
        <div class="backdrop-blur-md rounded-lg overflow-hidden mb-8 shadow-[0_0_30px_-5px_rgba(168,85,247,0.3)] {{ $isDark ? 'bg-slate-900/80 border border-white/10' : 'bg-white/90 border border-gray-200' }}">
            <!-- FREE Badge -->
            <div class="absolute top-4 left-4 z-10 bg-gradient-to-r from-green-500 to-emerald-500 text-white text-sm font-bold px-4 py-2 rounded-full shadow-lg animate-pulse">
                FREE TO PLAY
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 p-8">
                <!-- Cover Image -->
                @if($game->thumbnail)
                    <img 
                        src="{{ $game->thumbnail }}" 
                        alt="{{ $game->title }}"
                        class="rounded-lg h-96 object-cover"
                        onerror="this.onerror=null; this.src='{{ asset('images/placeholder.png') }}';"
                    />
                @elseif($game->cover_image)
                    <img 
                        src="{{ asset('storage/' . $game->cover_image) }}" 
                        alt="{{ $game->title }}"
                        class="rounded-lg h-96 object-cover"
                    />
                @else
                    <div class="bg-gradient-to-br from-purple-600 to-gray-700 rounded-lg h-96 flex items-center justify-center">
                        <span class="{{ $isDark ? 'text-gray-300' : 'text-white' }}">No Image</span>
                    </div>
                @endif

                <!-- Game Details -->
                <div class="md:col-span-2">
                    <h1 class="text-4xl font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }} mb-4">{{ $game->title }}</h1>
                    
                    <!-- Category, Genre, Platform -->
                    <div class="space-y-3 mb-6">
                        @if($game->category)
                            <p class="{{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">
                                <span class="font-semibold">Category:</span> 
                                {{ $game->category->icon }} {{ $game->category->name }}
                            </p>
                        @endif
                        
                        @if($game->genre)
                            <p class="{{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">
                                <span class="font-semibold">Genre:</span> 
                                {{ $game->genre }}
                            </p>
                        @endif

                        @if($game->platform)
                            <p class="{{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">
                                <span class="font-semibold">Platform:</span> 
                                {{ $game->platform }}
                            </p>
                        @endif

                        @if($game->developer)
                            <p class="{{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">
                                <span class="font-semibold">Developer:</span> 
                                {{ $game->developer }}
                            </p>
                        @endif

                        @if($game->publisher)
                            <p class="{{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">
                                <span class="font-semibold">Publisher:</span> 
                                {{ $game->publisher }}
                            </p>
                        @endif

                        @if($game->release_date)
                            <p class="{{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">
                                <span class="font-semibold">Release Date:</span> 
                                {{ $game->release_date->format('M d, Y') }}
                            </p>
                        @endif
                    </div>

                    <!-- Rating -->
                    <div class="mb-6">
                        <p class="font-semibold {{ $isDark ? 'text-gray-300' : 'text-gray-700' }} mb-2">Rating:</p>
                        <div class="flex items-center gap-4">
                            <div class="text-yellow-400 text-2xl">
                                @for($i = 0; $i < 5; $i++)
                                    @if($i < round($averageRating))
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </div>
                            <span class="{{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">
                                {{ number_format($averageRating, 1) }} / 5.0 ({{ $commentCount }} reviews)
                            </span>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="mb-6">
                        <p class="text-3xl font-bold text-purple-400">
                            @if($game->price > 0)
                                ${{ number_format($game->price, 2) }}
                            @else
                                Free
                            @endif
                        </p>
                    </div>

                    <!-- Add to Cart Button -->
                    @if($game->game_url)
                        <a href="{{ $game->game_url }}" target="_blank" class="block w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg font-bold transition text-center">
                            Play Now (External)
                        </a>
                    @else
                        <button class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg font-bold transition">
                            Add to Cart
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="backdrop-blur-md rounded-lg p-8 mb-8 shadow-lg {{ $isDark ? 'bg-slate-900/80 border border-white/10' : 'bg-white border border-gray-200' }}">
            <h2 class="text-2xl font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }} mb-4">Description</h2>
            <p class="leading-relaxed {{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">{{ $game->description }}</p>
        </div>

        <!-- System Requirements -->
        @if($game->minimum_system_requirements)
        <div class="backdrop-blur-md rounded-lg p-8 mb-8 shadow-lg {{ $isDark ? 'bg-slate-900/80 border border-purple-500/30' : 'bg-white border border-purple-200' }}">
            <div class="flex items-center gap-3 mb-6">
                <svg class="w-8 h-8 text-purple-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z" />
                </svg>
                <h2 class="text-2xl font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }}">System Requirements</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if(is_object($game->minimum_system_requirements))
                    @foreach((array)$game->minimum_system_requirements as $key => $value)
                        @if($value)
                        <div class="rounded-lg p-4 border {{ $isDark ? 'bg-gray-900/50 border-gray-700/50' : 'bg-gray-50 border-gray-200' }}">
                            <div class="text-purple-400 text-sm font-semibold mb-1 uppercase">{{ str_replace('_', ' ', $key) }}</div>
                            <div class="{{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">{{ $value }}</div>
                        </div>
                        @endif
                    @endforeach
                @elseif(is_string($game->minimum_system_requirements))
                    <div class="rounded-lg p-4 border col-span-2 {{ $isDark ? 'bg-gray-900/50 border-gray-700/50' : 'bg-gray-50 border-gray-200' }}">
                        <div class="{{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">{{ $game->minimum_system_requirements }}</div>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Screenshots Gallery -->
        @if($game->screenshots && count($game->screenshots) > 0)
        <div class="backdrop-blur-md rounded-lg p-8 mb-8 shadow-lg {{ $isDark ? 'bg-slate-900/80 border border-white/10' : 'bg-white border border-gray-200' }}">
            <h2 class="text-2xl font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }} mb-6">Screenshots</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($game->screenshots as $screenshot)
                    <a href="{{ is_array($screenshot) ? $screenshot['image'] : $screenshot }}" target="_blank" class="group relative overflow-hidden rounded-lg border {{ $isDark ? 'border-gray-700 hover:border-purple-500' : 'border-gray-200 hover:border-purple-500' }} transition">
                        <img 
                            src="{{ is_array($screenshot) ? $screenshot['image'] : $screenshot }}" 
                            alt="Screenshot"
                            class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300"
                        />
                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Comments Section -->
        <div class="backdrop-blur-md rounded-lg p-8 shadow-lg {{ $isDark ? 'bg-slate-900/80 border border-white/10' : 'bg-white border border-gray-200' }}">
            <h2 class="text-2xl font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }} mb-8">Reviews ({{ $commentCount }})</h2>

            @auth
                <!-- Add Comment Form -->
                <form action="{{ route('comments.store', $game) }}" method="POST" class="mb-8">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-semibold mb-2 {{ $isDark ? 'text-white' : 'text-gray-900' }}">Your Rating</label>
                        <select name="rating" required class="w-full px-4 py-2 rounded-lg border focus:border-purple-500 focus:outline-none {{ $isDark ? 'bg-gray-700 text-white border-gray-600' : 'bg-white text-gray-900 border-gray-300' }}">
                            <option value="">Select a rating...</option>
                            <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                            <option value="4">⭐⭐⭐⭐ Good</option>
                            <option value="3">⭐⭐⭐ Average</option>
                            <option value="2">⭐⭐ Poor</option>
                            <option value="1">⭐ Terrible</option>
                        </select>
                        @error('rating')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2 {{ $isDark ? 'text-white' : 'text-gray-900' }}">Your Review</label>
                        <textarea 
                            name="body" 
                            rows="4"
                            placeholder="Share your thoughts about this game..."
                            required
                            class="w-full px-4 py-2 rounded-lg border focus:border-purple-500 focus:outline-none {{ $isDark ? 'bg-gray-700 text-white border-gray-600' : 'bg-white text-gray-900 border-gray-300' }}"
                        ></textarea>
                        @error('body')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                        Post Review
                    </button>
                </form>

                @if(session('success'))
                    <div class="px-4 py-3 rounded-lg mb-8 {{ $isDark ? 'bg-green-900 border border-green-700 text-green-300' : 'bg-green-50 border border-green-200 text-green-700' }}">
                        {{ session('success') }}
                    </div>
                @endif
            @else
                <div class="px-4 py-3 rounded-lg mb-8 {{ $isDark ? 'bg-gray-700 border border-gray-600 text-gray-300' : 'bg-white border border-gray-200 text-gray-700' }}">
                    <a href="{{ route('login') }}" class="text-purple-500 hover:text-purple-600 font-semibold">Sign in</a> 
                    to leave a review
                </div>
            @endauth

            <!-- Comments List -->
            <div class="space-y-6">
                @forelse($game->comments()->latest()->get() as $comment)
                    <div class="rounded-lg p-6 {{ $isDark ? 'bg-gray-700' : 'bg-gray-50 border border-gray-200' }}">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">{{ $comment->user->name }}</p>
                                <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">{{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-yellow-400">
                                @for($i = 0; $i < $comment->rating; $i++)
                                    ★
                                @endfor
                                @for($i = $comment->rating; $i < 5; $i++)
                                    ☆
                                @endfor
                            </div>
                        </div>
                        <p class="mb-3 {{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">{{ $comment->body }}</p>

                        @auth
                            @if(auth()->user()->id === $comment->user_id || auth()->user()->is_admin)
                                <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-semibold">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                @empty
                    <p class="{{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">No reviews yet. Be the first to review this game!</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
