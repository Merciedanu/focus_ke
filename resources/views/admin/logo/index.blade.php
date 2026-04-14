@extends('layouts.app')

@section('title', 'Logo Settings - Admin Panel')

@section('content')
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Logo & Branding Settings</h1>
        <p class="text-gray-400">Manage your site logo, favicon, and branding</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Logo Upload -->
        <div class="glass-card p-6">
            <h2 class="text-xl font-bold text-white mb-4">Site Logo</h2>

            <div class="flex flex-col items-center mb-6">
                <div class="mb-4">
                    @if($logo && file_exists(public_path($logo)))
                    <img src="{{ asset($logo) }}" alt="Current Logo" class="h-20 object-contain">
                    @else
                    <div class="w-40 h-20 bg-gray-800 rounded-lg flex items-center justify-center border border-orange-500/20">
                        <i class="fas fa-image text-gray-600 text-3xl"></i>
                    </div>
                    @endif
                </div>
                <p class="text-gray-400 text-sm">Current Logo</p>
            </div>

            <form method="POST" action="{{ route('admin.logo.upload') }}" enctype="multipart/form-data" class="mb-4">
                @csrf
                <div class="mb-3">
                    <label class="block text-gray-300 mb-2">Upload New Logo</label>
                    <input type="file" name="logo" accept="image/*" required
                        class="block w-full text-sm text-gray-400
                                  file:mr-2 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-orange-500 file:text-white
                                  hover:file:bg-orange-600
                                  cursor-pointer">
                    <p class="text-xs text-gray-500 mt-1">Recommended size: 200x60px. Max 2MB. Formats: JPG, PNG, SVG</p>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-2 rounded-lg hover:scale-105 transition-transform">
                    <i class="fas fa-upload mr-2"></i> Upload Logo
                </button>
            </form>

            @if($logo)
            <form method="POST" action="{{ route('admin.logo.remove') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i> Remove Logo
                </button>
            </form>
            @endif
        </div>

        <!-- Favicon Upload -->
        <div class="glass-card p-6">
            <h2 class="text-xl font-bold text-white mb-4">Favicon</h2>

            <div class="flex flex-col items-center mb-6">
                <div class="mb-4">
                    @if($favicon && file_exists(public_path($favicon)))
                    <img src="{{ asset($favicon) }}" alt="Current Favicon" class="w-16 h-16 object-contain">
                    @else
                    <div class="w-16 h-16 bg-gray-800 rounded-lg flex items-center justify-center border border-orange-500/20">
                        <i class="fas fa-globe text-gray-600 text-2xl"></i>
                    </div>
                    @endif
                </div>
                <p class="text-gray-400 text-sm">Current Favicon</p>
            </div>

            <form method="POST" action="{{ route('admin.favicon.upload') }}" enctype="multipart/form-data" class="mb-4">
                @csrf
                <div class="mb-3">
                    <label class="block text-gray-300 mb-2">Upload New Favicon</label>
                    <input type="file" name="favicon" accept="image/*" required
                        class="block w-full text-sm text-gray-400
                                  file:mr-2 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-orange-500 file:text-white
                                  hover:file:bg-orange-600
                                  cursor-pointer">
                    <p class="text-xs text-gray-500 mt-1">Recommended size: 32x32px or 64x64px. Max 1MB. Formats: ICO, PNG</p>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-2 rounded-lg hover:scale-105 transition-transform">
                    <i class="fas fa-upload mr-2"></i> Upload Favicon
                </button>
            </form>

            @if($favicon)
            <form method="POST" action="{{ route('admin.favicon.remove') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i> Remove Favicon
                </button>
            </form>
            @endif
        </div>

        <!-- Site Name -->
        <div class="glass-card p-6">
            <h2 class="text-xl font-bold text-white mb-4">Site Name</h2>

            <form method="POST" action="{{ route('admin.site-name.update') }}">
                @csrf
                <div class="mb-3">
                    <label class="block text-gray-300 mb-2">Site Name</label>
                    <input type="text" name="site_name" value="{{ $siteName }}"
                        class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none" required>
                    <p class="text-xs text-gray-500 mt-1">This appears in the browser tab and header</p>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-2 rounded-lg hover:scale-105 transition-transform">
                    <i class="fas fa-save mr-2"></i> Update Site Name
                </button>
            </form>
        </div>

        <!-- Preview Section -->
        <div class="glass-card p-6">
            <h2 class="text-xl font-bold text-white mb-4">Preview</h2>

            <div class="bg-[#0f172a] rounded-lg p-4 border border-orange-500/20">
                <div class="flex items-center space-x-3 mb-4">
                    @if($logo && file_exists(public_path($logo)))
                    <img src="{{ asset($logo) }}" alt="Logo Preview" class="h-10 object-contain">
                    @else
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-cross text-white text-xl"></i>
                    </div>
                    @endif
                    <span class="text-white font-bold text-lg">{{ $siteName }}</span>
                </div>

                <div class="flex items-center space-x-2 text-sm text-gray-400">
                    @if($favicon && file_exists(public_path($favicon)))
                    <img src="{{ asset($favicon) }}" alt="Favicon Preview" class="w-4 h-4">
                    @else
                    <i class="fas fa-globe"></i>
                    @endif
                    <span>Browser tab preview</span>
                </div>
            </div>

            <div class="mt-4 p-3 bg-orange-500/10 rounded-lg border border-orange-500/20">
                <p class="text-orange-400 text-sm">
                    <i class="fas fa-info-circle mr-2"></i>
                    After uploading, clear your browser cache to see the changes.
                </p>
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