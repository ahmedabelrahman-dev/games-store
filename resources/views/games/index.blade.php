@extends('layouts.app')

@section('content')
@php $isDark = session('theme', 'dark') === 'dark'; @endphp
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(-5deg); }
        50% { transform: translateY(-20px) rotate(-5deg); }
    }
    .float-animation {
        animation: float 6s ease-in-out infinite;
    }
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(168, 85, 247, 0.5); }
        50% { box-shadow: 0 0 40px rgba(168, 85, 247, 0.8); }
    }
    .glow-pulse {
        animation: pulse-glow 2s ease-in-out infinite;
    }
    .text-glow {
        text-shadow: 0 0 20px rgba(168, 85, 247, 0.8), 0 0 40px rgba(168, 85, 247, 0.5);
    }
    .glass-effect {
        background: {{ $isDark ? 'rgba(17, 24, 39, 0.7)' : 'rgba(255, 255, 255, 0.85)' }};
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }
    @keyframes shimmer {
        0% { background-position: -1000px 0; }
        100% { background-position: 1000px 0; }
    }
    .skeleton-loader {
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
        background-size: 1000px 100%;
        animation: shimmer 2s infinite;
        pointer-events: none;
    }
    .skeleton-image {
        opacity: 0;
    }
    img:not(.skeleton-image) + .skeleton-loader {
        display: none;
    }
</style>

<div class="min-h-screen {{ session('theme', 'dark') === 'dark' ? 'bg-gray-900' : 'bg-gray-50' }}">
    <!-- Premium Gamer Hero Section -->
    <div class="relative min-h-[600px] overflow-hidden bg-gradient-to-br from-indigo-900 via-purple-900 to-gray-900">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1538481199705-c710c4e965fc?q=80&w=2065')] bg-cover bg-center">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/95 to-transparent"></div>
        </div>
        
        <!-- Animated particles effect -->
        <div class="absolute inset-0 opacity-30">
            <div class="absolute top-20 left-10 w-2 h-2 bg-purple-500 rounded-full animate-ping"></div>
            <div class="absolute top-40 right-20 w-3 h-3 bg-blue-500 rounded-full animate-ping" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-32 left-1/4 w-2 h-2 bg-pink-500 rounded-full animate-ping" style="animation-delay: 2s;"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 py-16 min-h-[600px]">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Column: Text & Search -->
                <div class="z-10 space-y-8">
                    <!-- Trending Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full glow-pulse">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
                        </span>
                        <span class="text-sm font-bold text-white uppercase tracking-wider">Trending Now</span>
                    </div>

                    <!-- Title with Neon Glow -->
                    <div>
                        <h1 class="text-6xl md:text-7xl font-black text-white mb-4 leading-tight">
                            <span class="text-glow bg-gradient-to-r from-purple-400 to-pink-600 bg-clip-text text-transparent">Nexus</span>
                            <br>
                            <span class="text-white">Games Store</span>
                        </h1>
                        <p class="text-xl text-gray-300 max-w-xl">
                            Discover epic adventures, compete with legends, and level up your gaming experience.
                        </p>
                    </div>

                    <!-- Glassmorphism Search Bar -->
                    <form action="{{ route('games.filter') }}" method="GET" class="space-y-4">
                        <div class="glass-effect border border-purple-500/30 rounded-2xl p-6 space-y-4">
                            <div class="flex gap-3">
                                <input 
                                    type="text" 
                                    name="search" 
                                    placeholder="Search for games, genres, or platforms..." 
                                    class="flex-1 px-6 py-4 border rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 focus:outline-none transition {{ $isDark ? 'bg-gray-900/50 text-white border-gray-700/50 placeholder-gray-500' : 'bg-white text-gray-900 border-gray-300 placeholder-gray-400' }}"
                                    value="{{ request('search') }}"
                                />
                                <button 
                                    type="submit" 
                                    class="px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white rounded-xl font-bold shadow-lg shadow-purple-500/50 hover:shadow-purple-500/70 transition-all duration-300 transform hover:scale-105"
                                >
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Quick Stats -->
                    <div class="flex gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-purple-400">{{ \App\Models\Game::count() }}+</div>
                            <div class="text-sm text-gray-400">Games</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-pink-400">{{ \App\Models\Category::count() }}+</div>
                            <div class="text-sm text-gray-400">Genres</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-400">Free</div>
                            <div class="text-sm text-gray-400">To Play</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Floating 3D Game Cover -->
                <div class="hidden lg:flex justify-center items-center relative">
                    <div class="float-animation">
                        <img 
                            src="{{ asset('console.png') }}" 
                            alt="Featured Game" 
                            class="w-[500px] h-[500px] object-contain drop-shadow-[0_35px_35px_rgba(168,85,247,0.5)] transform -rotate-6"
                        />
                    </div>
                    <!-- Glow effect behind image -->
                    <div class="absolute inset-0 bg-purple-500/20 blur-3xl rounded-full"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="max-w-7xl mx-auto px-4 -mt-8 relative z-20">
        <form action="{{ route('games.filter') }}" method="GET" class="mb-4">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <div class="glass-effect border border-purple-500/30 rounded-2xl p-6">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <!-- Category Filter -->
                    <select 
                        name="category" 
                        class="px-6 py-3 border rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 focus:outline-none transition {{ $isDark ? 'bg-gray-900/50 text-white border-gray-700/50' : 'bg-white text-gray-900 border-gray-300' }}"
                    >
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->icon }} {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Genre Filter -->
                    <select 
                        name="genre" 
                        class="px-6 py-3 border rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 focus:outline-none transition {{ $isDark ? 'bg-gray-900/50 text-white border-gray-700/50' : 'bg-white text-gray-900 border-gray-300' }}"
                    >
                        <option value="">All Genres</option>
                        @foreach($genres ?? [] as $genre)
                            <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                                {{ $genre }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Price Filter -->
                    <select 
                        name="price_type" 
                        class="px-6 py-3 border rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 focus:outline-none transition {{ $isDark ? 'bg-gray-900/50 text-white border-gray-700/50' : 'bg-white text-gray-900 border-gray-300' }}"
                    >
                        <option value="">All Games</option>
                        <option value="free" {{ request('price_type') == 'free' ? 'selected' : '' }}>💚 Free Games</option>
                        <option value="paid" {{ request('price_type') == 'paid' ? 'selected' : '' }}>💰 Paid Games</option>
                    </select>

                    <!-- Platform Filter with Icons -->
                    <div class="relative">
                        <select 
                            name="platform" 
                            class="px-6 py-3 w-full border rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 focus:outline-none transition appearance-none {{ $isDark ? 'bg-gray-900/50 text-white border-gray-700/50' : 'bg-white text-gray-900 border-gray-300' }}"
                        >
                            <option value="">All Platforms</option>
                            @foreach($platforms ?? [] as $platform)
                                <option value="{{ $platform }}" {{ request('platform') == $platform ? 'selected' : '' }}>
                                    @if(str_contains(strtolower($platform), 'pc') || str_contains(strtolower($platform), 'windows'))
                                        💻 {{ $platform }}
                                    @elseif(str_contains(strtolower($platform), 'browser') || str_contains(strtolower($platform), 'web'))
                                        🌐 {{ $platform }}
                                    @else
                                        {{ $platform }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Platform Toggle Buttons -->
                    <div class="flex gap-2">
                        <button 
                            type="button"
                            onclick="document.querySelector('select[name=platform]').value='PC (Windows)'; this.closest('form').submit();"
                            class="flex-1 px-4 py-3 border rounded-xl transition {{ $isDark ? 'bg-gray-900/50 border-gray-700/50 hover:border-purple-500 hover:bg-purple-900/20' : 'bg-white border-gray-300 hover:border-purple-500 hover:bg-purple-50' }} {{ request('platform') == 'PC (Windows)' ? ($isDark ? 'border-purple-500 bg-purple-900/20' : 'border-purple-500 bg-purple-50') : '' }}"
                            title="Filter by PC"
                        >
                            <svg class="w-6 h-6 mx-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                            </svg>
                        </button>
                        <button 
                            type="button"
                            onclick="document.querySelector('select[name=platform]').value='Web Browser'; this.closest('form').submit();"
                            class="flex-1 px-4 py-3 border rounded-xl transition {{ $isDark ? 'bg-gray-900/50 border-gray-700/50 hover:border-blue-500 hover:bg-blue-900/20' : 'bg-white border-gray-300 hover:border-blue-500 hover:bg-blue-50' }} {{ request('platform') == 'Web Browser' ? ($isDark ? 'border-blue-500 bg-blue-900/20' : 'border-blue-500 bg-blue-50') : '' }}"
                            title="Filter by Browser"
                        >
                            <svg class="w-6 h-6 mx-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Second Row: Sort By + Apply/Clear Buttons -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    <!-- Sort By -->
                    <select 
                        name="sort" 
                        class="px-6 py-3 border rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 focus:outline-none transition {{ $isDark ? 'bg-gray-900/50 text-white border-gray-700/50' : 'bg-white text-gray-900 border-gray-300' }}"
                    >
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                        <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title (A-Z)</option>
                        <option value="release_date" {{ request('sort') == 'release_date' ? 'selected' : '' }}>Release Date</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>

                    <!-- Apply Filters Button -->
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl hover:from-purple-700 hover:to-pink-700 transition font-bold">
                        Apply Filters
                    </button>

                    <!-- Clear Filters Button -->
                    <a href="{{ route('games.index') }}" class="px-6 py-3 rounded-xl transition text-center font-bold {{ $isDark ? 'bg-gray-700 text-white hover:bg-gray-600' : 'bg-gray-200 text-gray-900 hover:bg-gray-300' }}">
                        Clear All
                    </a>
                        <option value="release_date" {{ request('sort') == 'release_date' ? 'selected' : '' }}>Release Date</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Games Section -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Main Content: Games Grid -->
            <div class="lg:col-span-3">
                <!-- Section Title -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }} mb-2">Featured Games</h2>
                    <div class="h-1 w-24 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full"></div>
                </div>

                <!-- Games Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            @forelse($games as $game)
                <a href="{{ route('games.show', $game->slug) }}" class="group">
                    <div class="backdrop-blur-md rounded-xl overflow-hidden hover:transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-[0_0_30px_-5px_rgba(168,85,247,0.6)] {{ $isDark ? 'bg-slate-900/80 border border-white/10' : 'bg-white border border-gray-200' }}">
                        <!-- FREE Badge -->
                        <div class="absolute top-2 left-2 z-10 bg-gradient-to-r from-green-500 to-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                            FREE
                        </div>
                        
                        <!-- Game Cover -->
                        @if($game->thumbnail)
                            <div class="relative h-48 overflow-hidden {{ $isDark ? 'bg-gray-700' : 'bg-gray-200' }}">
                                <img 
                                    src="{{ $game->thumbnail }}" 
                                    alt="{{ $game->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 skeleton-image"
                                    onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'w-full h-full bg-gradient-to-br from-purple-600 to-gray-700 flex items-center justify-center\'><span class=\'text-gray-300\'>No Image</span></div>';"
                                    onload="this.classList.remove('skeleton-image');"
                                />
                                <!-- Skeleton loader -->
                                <div class="absolute inset-0 bg-gradient-to-r from-gray-800 via-gray-700 to-gray-800 skeleton-loader"></div>
                                <!-- Overlay on hover -->
                                <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                        @elseif($game->cover_image)
                            <div class="relative h-48 overflow-hidden {{ $isDark ? 'bg-gray-700' : 'bg-gray-200' }}">
                                <img 
                                    src="{{ asset('storage/' . $game->cover_image) }}" 
                                    alt="{{ $game->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                />
                            </div>
                        @else
                            <div class="relative h-48 bg-gradient-to-br from-purple-600 to-gray-700 flex items-center justify-center">
                                <span class="{{ $isDark ? 'text-gray-300' : 'text-white' }}">No Image</span>
                            </div>
                        @endif
                        
                        <!-- Game Info -->
                        <div class="p-4 {{ $isDark ? 'bg-gradient-to-b from-gray-800 to-gray-900' : 'bg-gradient-to-b from-white to-gray-50' }}">
                            <h3 class="text-lg font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }} mb-2 group-hover:text-purple-400 transition line-clamp-1">
                                {{ $game->title }}
                            </h3>
                            
                            <!-- Category/Genre -->
                            <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }} mb-2 flex items-center gap-1">
                                @if($game->category)
                                    <span>{{ $game->category->icon }}</span>
                                    <span>{{ $game->category->name }}</span>
                                @elseif($game->genre)
                                    {{ $game->genre }}
                                @else
                                    Uncategorized
                                @endif
                            </p>
                            
                            <!-- Rating -->
                            <div class="flex items-center mb-3">
                                @php
                                    $avgRating = $game->comments()->avg('rating') ?? 0;
                                @endphp
                                <div class="text-yellow-400 text-sm">
                                    @for($i = 0; $i < 5; $i++)
                                        @if($i < round($avgRating))
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-xs ml-2 {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">({{ $game->comments()->count() }})</span>
                            </div>
                            
                            <!-- Price Badge -->
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full text-sm font-bold text-white">
                                    @if($game->price > 0)
                                        ${{ number_format($game->price, 2) }}
                                    @else
                                        FREE
                                    @endif
                                </span>
                                <span class="text-xs {{ $isDark ? 'text-gray-500' : 'text-gray-600' }}">{{ $game->platform }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-20">
                    <div class="glass-effect border border-purple-500/30 rounded-2xl p-12 inline-block">
                        <svg class="w-16 h-16 {{ $isDark ? 'text-gray-600' : 'text-gray-400' }} mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-lg mb-2 {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">No games found</p>
                        <p class="text-sm {{ $isDark ? 'text-gray-500' : 'text-gray-500' }}">Try adjusting your filters or search terms</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-8">
            {{ $games->links() }}
        </div>
            </div>

            <!-- Sidebar: Trending Activity Feed -->
            <div class="lg:col-span-1">
                <div class="backdrop-blur-md rounded-xl p-6 sticky top-24 shadow-lg {{ $isDark ? 'bg-slate-900/80 border border-purple-500/30' : 'bg-white border border-purple-200' }}">
                    <div class="flex items-center gap-2 mb-6">
                        <svg class="w-6 h-6 text-purple-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z" />
                        </svg>
                        <h3 class="text-xl font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }}">Trending Now</h3>
                    </div>

                    <div class="space-y-4">
                        @php
                            $recentActivity = \App\Models\Comment::with(['user', 'game'])
                                ->latest()
                                ->take(5)
                                ->get();
                        @endphp

                        @forelse($recentActivity as $activity)
                            <div class="rounded-lg p-3 transition {{ $isDark ? 'bg-gray-900/50 border border-gray-700/50 hover:border-purple-500/50' : 'bg-gray-50 border border-gray-200 hover:border-purple-400' }}">
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-pink-600 rounded-full flex items-center justify-center text-white font-bold">
                                            {{ substr($activity->user->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm {{ $isDark ? 'text-gray-300' : 'text-gray-700' }}">
                                            <span class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">{{ $activity->user->name }}</span>
                                            rated
                                        </p>
                                        <p class="text-sm text-purple-400 truncate">{{ $activity->game->title }}</p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <div class="text-yellow-400 text-xs">
                                                @for($i = 0; $i < $activity->rating; $i++)
                                                    ★
                                                @endfor
                                            </div>
                                            <span class="text-xs {{ $isDark ? 'text-gray-500' : 'text-gray-500' }}">{{ $activity->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <p class="text-sm {{ $isDark ? 'text-gray-500' : 'text-gray-600' }}">No recent activity</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Quick Stats -->
                    <div class="mt-6 pt-6 border-t {{ $isDark ? 'border-gray-700/50' : 'border-gray-200' }}">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Total Games</span>
                                <span class="font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }}">{{ \App\Models\Game::count() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Total Reviews</span>
                                <span class="font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }}">{{ \App\Models\Comment::count() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Active Users</span>
                                <span class="font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }}">{{ \App\Models\User::count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
