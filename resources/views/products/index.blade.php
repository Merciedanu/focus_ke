@extends('layouts.app')

@section('title', 'Shop - FOCUS Kenya')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Our Products</h1>
        
        @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition">
                <div class="aspect-square bg-gray-100 flex items-center justify-center">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-image text-4xl text-gray-400"></i>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900">{{ $product->name }}</h3>
                    @php
                        $price = $product->getPrice(auth()->check() ? auth()->user()->user_type : 'student');
                    @endphp
                    <p class="text-lg font-bold text-primary-600 mt-2">KSh {{ number_format($price, 2) }}</p>
                    <a href="{{ route('products.show', $product->id) }}" class="mt-3 inline-block text-primary-600 hover:text-primary-700">
                        View Details →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $products->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">No products found.</p>
        </div>
        @endif
    </div>
</div>
@endsection
