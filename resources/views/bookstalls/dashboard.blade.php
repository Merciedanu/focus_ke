@extends('layouts.app')

@section('title', 'Bookstalls Staff Dashboard - FOCUS Kenya')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-800/50 backdrop-blur-sm overflow-hidden shadow-sm rounded-lg">
            <div class="p-6 text-white">
                <h1 class="text-2xl font-bold">Welcome, {{ $user->first_name }}!</h1>
                <p class="text-gray-400 mt-1">Bookstalls Staff Dashboard</p>

                <div class="mt-8 p-4 bg-orange-500/10 rounded-lg border border-orange-500/20">
                    <p class="text-sm text-gray-300">
                        <i class="fas fa-info-circle text-orange-500 mr-2"></i>
                        Bookstalls staff dashboard coming soon. You can manage book stock and process pickups.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection