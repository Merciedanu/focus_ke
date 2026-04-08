@extends('layouts.app')

@section('title', 'My Profile - Associate Portal')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">My Profile</h1>
        <p class="text-gray-400">Manage your account information</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Info -->
        <div class="lg:col-span-2">
            <div class="glass-card p-6">
                <h2 class="text-xl font-bold text-white mb-4">Personal Information</h2>

                @if(session('success'))
                <div class="bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('associate.profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-300 mb-2">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-purple-500 focus:outline-none" required>
                        </div>

                        <div>
                            <label class="block text-gray-300 mb-2">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-purple-500 focus:outline-none" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 mb-2">Email Address</label>
                        <input type="email" value="{{ $user->email }}" class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-400" disabled>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 mb-2">Phone Number</label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                            class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-purple-500 focus:outline-none">
                    </div>

                    <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                        Update Profile
                    </button>
                </form>
            </div>
        </div>

        <!-- Account Stats -->
        <div class="lg:col-span-1">
            <div class="glass-card p-6 mb-6">
                <h2 class="text-xl font-bold text-white mb-4">Account Statistics</h2>

                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Member Since</span>
                        <span class="text-white">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Account Type</span>
                        <span class="text-purple-500 capitalize">{{ $user->user_type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Status</span>
                        <span class="text-green-500">Active</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .glass-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(168, 85, 247, 0.2);
        border-radius: 1rem;
    }
</style>
@endsection