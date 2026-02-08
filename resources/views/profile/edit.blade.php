@extends('layouts.app')

@section('content')
@php $isDark = session('theme', 'dark') === 'dark'; @endphp
<div class="min-h-screen {{ $isDark ? 'bg-gray-900' : 'bg-gray-50' }}">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="mb-8">
            <h1 class="text-3xl font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }}">Profile & Settings</h1>
            <p class="{{ $isDark ? 'text-gray-400' : 'text-gray-600' }} mt-2">Manage your account details, password, and security preferences.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="rounded-lg border p-6 {{ $isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200' }}">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-purple-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">{{ auth()->user()->name }}</p>
                        <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <div class="mt-6 space-y-4">
                    <div class="rounded-lg p-4 border {{ $isDark ? 'bg-gray-900 border-gray-700' : 'bg-gray-50 border-gray-200' }}">
                        <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Reviews Posted</p>
                        <p class="text-xl font-bold text-purple-400">{{ auth()->user()->comments()->count() }}</p>
                    </div>
                    <div class="rounded-lg p-4 border {{ $isDark ? 'bg-gray-900 border-gray-700' : 'bg-gray-50 border-gray-200' }}">
                        <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Member Since</p>
                        <p class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                    </div>
                    <a href="{{ route('settings') }}" class="inline-flex items-center justify-center w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg font-semibold transition">
                        Account Settings
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="p-6 rounded-lg border {{ $isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200' }}">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="p-6 rounded-lg border {{ $isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200' }}">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="p-6 rounded-lg border {{ $isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200' }}">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
