@extends('layouts.app')

@section('title', 'My Profile - Student Portal')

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

                @if($errors->any())
                <div class="bg-red-500/10 border border-red-500/50 text-red-400 px-4 py-3 rounded-lg mb-4">
                    @foreach($errors->all() as $error)
                    <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('student.profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-300 mb-2">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none" required>
                        </div>

                        <div>
                            <label class="block text-gray-300 mb-2">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-300 mb-2">Email Address</label>
                            <input type="email" value="{{ $user->email }}" class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-400" disabled>
                        </div>

                        <div>
                            <label class="block text-gray-300 mb-2">Phone Number</label>
                            <input type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 mb-2">Registration Number</label>
                        <input type="text" value="{{ $user->registration_number ?? 'Not assigned' }}"
                            class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-400" disabled>
                    </div>

                    <button type="submit" class="bg-gradient-to-r from-orange-500 to-orange-600 text-white px-6 py-2 rounded-lg hover:scale-105 transition-transform">
                        Update Profile
                    </button>
                </form>
            </div>
        </div>

        <!-- Profile Picture & Stats -->
        <div class="lg:col-span-1">
            <!-- Profile Picture -->
            <div class="glass-card p-6 mb-6">
                <h2 class="text-xl font-bold text-white mb-4">Profile Picture</h2>

                <div class="flex flex-col items-center">
                    <div class="w-32 h-32 bg-gray-700 rounded-full flex items-center justify-center mb-4 overflow-hidden">
                        @php
                        $profilePicturePath = $user->profile_picture ?? null;
                        $hasPicture = $profilePicturePath && file_exists(public_path($profilePicturePath));
                        @endphp

                        @if($hasPicture)
                        <img src="{{ asset($profilePicturePath) }}" class="w-full h-full object-cover" alt="Profile Picture">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-orange-500 to-orange-600">
                            <span class="text-white text-3xl font-bold">{{ strtoupper(substr($user->first_name, 0, 1)) }}{{ strtoupper(substr($user->last_name, 0, 1)) }}</span>
                        </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('student.profile.upload-picture') }}" enctype="multipart/form-data" class="w-full">
                        @csrf
                        <div class="mb-3">
                            <label class="block w-full">
                                <span class="sr-only">Choose profile photo</span>
                                <input type="file" name="profile_picture" accept="image/*"
                                    class="block w-full text-sm text-gray-400
                                              file:mr-2 file:py-2 file:px-4
                                              file:rounded-lg file:border-0
                                              file:text-sm file:font-semibold
                                              file:bg-orange-500 file:text-white
                                              hover:file:bg-orange-600
                                              cursor-pointer">
                            </label>
                            <p class="text-xs text-gray-500 mt-1">Max 2MB. Allowed: JPG, PNG, GIF</p>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-2 rounded-lg hover:scale-105 transition-transform">
                            <i class="fas fa-upload mr-2"></i> Upload Picture
                        </button>
                    </form>
                </div>
            </div>

            <!-- Account Statistics -->
            <div class="glass-card p-6">
                <h2 class="text-xl font-bold text-white mb-4">Account Statistics</h2>

                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Member Since</span>
                        <span class="text-white">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Account Type</span>
                        <span class="text-orange-500 capitalize">{{ $user->user_type }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Campus</span>
                        <span class="text-white">{{ $user->campus->name ?? 'Not assigned' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Total Orders</span>
                        <span class="text-white">{{ $totalOrders ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Total Spent</span>
                        <span class="text-orange-500">KSh {{ number_format($totalSpent ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Ready for Pickup</span>
                        <span class="text-green-500">{{ $readyForPickup ?? 0 }}</span>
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
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        border-color: rgba(249, 115, 22, 0.5);
    }
</style>
@endsection