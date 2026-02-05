@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">Profile & Settings</h1>
            <p class="text-gray-400 mt-2">Manage your account details, password, and security preferences.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-gray-800 rounded-lg border border-gray-700 p-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-purple-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-white font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-sm text-gray-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <div class="mt-6 space-y-4">
                    <div class="bg-gray-900 rounded-lg p-4 border border-gray-700">
                        <p class="text-sm text-gray-400">Reviews Posted</p>
                        <p class="text-xl font-bold text-purple-400">{{ auth()->user()->comments()->count() }}</p>
                    </div>
                    <div class="bg-gray-900 rounded-lg p-4 border border-gray-700">
                        <p class="text-sm text-gray-400">Member Since</p>
                        <p class="text-white font-semibold">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                    </div>
                    <a href="{{ route('settings') }}" class="inline-flex items-center justify-center w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg font-semibold transition">
                        Account Settings
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="p-6 bg-gray-800 border border-gray-700 rounded-lg">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="p-6 bg-gray-800 border border-gray-700 rounded-lg">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="p-6 bg-gray-800 border border-gray-700 rounded-lg">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
