@extends('layouts.app')

@section('content')
@php $isDark = session('theme', 'dark') === 'dark'; @endphp
<div class="min-h-screen {{ $isDark ? 'bg-gray-900' : 'bg-gray-50' }}">
    <div class="max-w-5xl mx-auto px-4 py-12">
        <div class="mb-8">
            <h1 class="text-3xl font-bold {{ $isDark ? 'text-white' : 'text-gray-900' }}">Settings</h1>
            <p class="mt-2 {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Customize your experience and control your notifications.</p>
        </div>

        @if(session('status') === 'settings-updated')
            <div class="px-4 py-3 rounded-lg mb-6 {{ $isDark ? 'bg-green-900 border border-green-700 text-green-300' : 'bg-green-50 border border-green-200 text-green-700' }}">
                Settings updated successfully.
            </div>
        @endif

        <form action="{{ route('settings.update') }}" method="POST" class="space-y-8">
            @csrf

            <div class="rounded-lg p-6 {{ $isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white border border-gray-200' }}">
                <h2 class="text-xl font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }} mb-4">Theme</h2>
                <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }} mb-6">Choose your preferred appearance.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="flex items-center gap-3 rounded-lg p-4 cursor-pointer transition {{ $isDark ? 'bg-gray-900 border border-gray-700 hover:border-purple-500' : 'bg-gray-50 border border-gray-200 hover:border-purple-400' }}">
                        <input type="radio" name="theme" value="dark" class="text-purple-500" {{ session('theme', 'dark') === 'dark' ? 'checked' : '' }}>
                        <div>
                            <p class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">Dark Mode</p>
                            <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Recommended for late-night sessions.</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 rounded-lg p-4 cursor-pointer transition {{ $isDark ? 'bg-gray-900 border border-gray-700 hover:border-purple-500' : 'bg-gray-50 border border-gray-200 hover:border-purple-400' }}">
                        <input type="radio" name="theme" value="light" class="text-purple-500" {{ session('theme', 'dark') === 'light' ? 'checked' : '' }}>
                        <div>
                            <p class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">Light Mode</p>
                            <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Bright and clear for daytime use.</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="rounded-lg p-6 {{ $isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white border border-gray-200' }}">
                <h2 class="text-xl font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }} mb-4">Notifications</h2>
                <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }} mb-6">Control which updates you receive.</p>

                <div class="space-y-4">
                    <label class="flex items-center justify-between rounded-lg p-4 {{ $isDark ? 'bg-gray-900 border border-gray-700' : 'bg-gray-50 border border-gray-200' }}">
                        <div>
                            <p class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">Email Announcements</p>
                            <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Product news, game releases, and promotions.</p>
                        </div>
                        <input type="checkbox" name="email_notifications" value="1" class="h-5 w-5 text-purple-500" {{ session('email_notifications') ? 'checked' : '' }}>
                    </label>

                    <label class="flex items-center justify-between rounded-lg p-4 {{ $isDark ? 'bg-gray-900 border border-gray-700' : 'bg-gray-50 border border-gray-200' }}">
                        <div>
                            <p class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">Review Updates</p>
                            <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Notifications when your reviews get responses.</p>
                        </div>
                        <input type="checkbox" name="review_updates" value="1" class="h-5 w-5 text-purple-500" {{ session('review_updates') ? 'checked' : '' }}>
                    </label>
                </div>
            </div>

            <div class="rounded-lg p-6 {{ $isDark ? 'bg-gray-800 border border-gray-700' : 'bg-white border border-gray-200' }}">
                <h2 class="text-xl font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }} mb-4">Security</h2>
                <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }} mb-6">Manage your account security options.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-lg p-4 {{ $isDark ? 'bg-gray-900 border border-gray-700' : 'bg-gray-50 border border-gray-200' }}">
                        <p class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">Password</p>
                        <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Keep your password secure and updated.</p>
                        <a href="{{ route('profile.edit') }}" class="inline-flex mt-3 text-purple-500 hover:text-purple-600">Update password →</a>
                    </div>
                    <div class="rounded-lg p-4 {{ $isDark ? 'bg-gray-900 border border-gray-700' : 'bg-gray-50 border border-gray-200' }}">
                        <p class="font-semibold {{ $isDark ? 'text-white' : 'text-gray-900' }}">Account Activity</p>
                        <p class="text-sm {{ $isDark ? 'text-gray-400' : 'text-gray-600' }}">Review recent activity on your account.</p>
                        <a href="{{ route('dashboard') }}" class="inline-flex mt-3 text-purple-500 hover:text-purple-600">View dashboard →</a>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
