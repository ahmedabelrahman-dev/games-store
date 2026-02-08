<nav x-data="{ open: false }" class="{{ session('theme', 'dark') === 'dark' ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200' }} border-b sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <img src="{{ asset('logo.png') }}" alt="Nexus Games" class="h-10 w-auto">
                        <span class="text-xl font-bold text-purple-400 hidden sm:block">Nexus Games</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('games.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('games.*') && !request()->routeIs('games.show') ? 'border-purple-500 ' . (session('theme', 'dark') === 'dark' ? 'text-white' : 'text-gray-900') : 'border-transparent ' . (session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white' : 'text-gray-600 hover:text-gray-900') }} text-sm font-medium transition">
                        Games
                    </a>
                    <a href="{{ route('games.random') }}" class="inline-flex items-center gap-2 px-1 pt-1 border-b-2 border-transparent {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white' : 'text-gray-600 hover:text-gray-900' }} text-sm font-medium transition">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                        Surprise Me
                    </a>
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.*') ? 'border-purple-500 ' . (session('theme', 'dark') === 'dark' ? 'text-white' : 'text-gray-900') : 'border-transparent ' . (session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white' : 'text-gray-600 hover:text-gray-900') }} text-sm font-medium transition">
                                Admin
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                @auth
                    <!-- Settings Icon -->
                    <a href="{{ route('settings') }}" class="inline-flex items-center justify-center p-2 rounded-md {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white hover:bg-gray-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }} focus:outline-none transition" title="Settings">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </a>

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 bg-gray-700 hover:text-white hover:bg-gray-600' : 'text-gray-700 bg-gray-100 hover:text-gray-900 hover:bg-gray-200' }} focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('settings')">
                                {{ __('Settings') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="{{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white' : 'text-gray-700 hover:text-gray-900' }} px-3 py-2 rounded-md text-sm font-medium transition">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="ml-2 bg-purple-600 hover:bg-purple-700 text-white px-3 py-2 rounded-md text-sm font-medium transition">
                        Sign Up
                    </a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md {{ session('theme', 'dark') === 'dark' ? 'text-gray-400 hover:text-white hover:bg-gray-700 focus:bg-gray-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:bg-gray-100' }} focus:outline-none focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('games.index') }}" class="block px-4 py-2 {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white hover:bg-gray-700' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-100' }} rounded-md text-base font-medium transition">
                Games
            </a>
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white hover:bg-gray-700' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-100' }} rounded-md text-base font-medium transition">
                        Admin
                    </a>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
            <div class="pt-4 pb-1 {{ session('theme', 'dark') === 'dark' ? 'border-gray-700' : 'border-gray-200' }} border-t">
                <div class="px-4">
                    <div class="font-medium text-base {{ session('theme', 'dark') === 'dark' ? 'text-white' : 'text-gray-900' }}">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm {{ session('theme', 'dark') === 'dark' ? 'text-gray-400' : 'text-gray-600' }}">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white hover:bg-gray-700' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-100' }} rounded-md text-base font-medium transition">
                        Profile
                    </a>
                    <a href="{{ route('settings') }}" class="block px-4 py-2 {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white hover:bg-gray-700' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-100' }} rounded-md text-base font-medium transition">
                        Settings
                    </a>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                    this.closest('form').submit();"
                            class="block px-4 py-2 {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white hover:bg-gray-700' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-100' }} rounded-md text-base font-medium transition">
                            {{ __('Log Out') }}
                        </a>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-3 space-y-1">
                <a href="{{ route('login') }}" class="block px-4 py-2 {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white hover:bg-gray-700' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-100' }} rounded-md text-base font-medium transition">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="block px-4 py-2 {{ session('theme', 'dark') === 'dark' ? 'text-gray-300 hover:text-white hover:bg-gray-700' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-100' }} rounded-md text-base font-medium transition">
                    Sign Up
                </a>
            </div>
        @endauth
    </div>
</nav>
