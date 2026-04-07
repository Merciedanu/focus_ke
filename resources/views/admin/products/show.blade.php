@extends('layouts.app')

@section('title', $product->name . ' - FOCUS Kenya')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <nav class="flex mb-6 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-primary-600">Home</a>
            <i class="fas fa-chevron-right mx-2 text-xs mt-1"></i>
            <a href="{{ route('products.index') }}" class="hover:text-primary-600">Shop</a>
            <i class="fas fa-chevron-right mx-2 text-xs mt-1"></i>
            <span class="text-gray-700">{{ $product->name }}</span>
        </nav>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-6 lg:p-8">

                <!-- Product Image -->
                <div class="aspect-square rounded-lg overflow-hidden bg-gray-100">
                    @if($product->image)
                    <img src="{{ Storage::url($product->image) }}"
                        alt="{{ $product->name }}"
                        class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-image text-6xl text-gray-400"></i>
                    </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div>
                    <div class="mb-4">
                        <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full 
                            {{ $product->source === 'tatua' ? 'bg-primary-600' : 'bg-accent-500' }} text-white mb-3">
                            {{ $product->source === 'tatua' ? 'TATUA Merchandise' : 'Bookstalls Collection' }}
                        </span>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                        @if($product->category)
                        <p class="text-gray-600">{{ $product->category->name }}</p>
                        @endif
                    </div>

                    @php
                    $userType = auth()->check() ? auth()->user()->user_type : 'student';
                    $price = $product->getPrice($userType);
                    @endphp

                    <div class="mb-6">
                        <p class="text-4xl font-bold text-primary-600">KSh {{ number_format($price, 2) }}</p>
                        @if(auth()->check() && auth()->user()->user_type == 'student')
                        <p class="text-sm text-green-600 mt-1">
                            <i class="fas fa-graduation-cap"></i> Student Special Price
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            * Pay 50% to receive items (Lipa Mdogo Mdogo)
                        </p>
                        @elseif(auth()->check() && auth()->user()->user_type == 'associate')
                        <p class="text-sm text-blue-600 mt-1">
                            <i class="fas fa-briefcase"></i> Associate Price
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            * Full payment required before delivery
                        </p>
                        @endif
                    </div>

                    <!-- Stock Status -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-semibold text-gray-700">Availability:</span>
                            @if($product->stock && $product->stock->quantity > 0)
                            <span class="text-green-600 font-semibold">
                                <i class="fas fa-check-circle"></i> In Stock
                            </span>
                            @else
                            <span class="text-red-600 font-semibold">
                                <i class="fas fa-times-circle"></i> Out of Stock
                            </span>
                            @endif
                        </div>
                        @if($product->stock && $product->stock->quantity > 0)
                        <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                            <div class="bg-accent-500 rounded-full h-2" style="width: {{ min(100, ($product->stock->quantity / $product->low_stock_threshold) * 100) }}%"></div>
                        </div>
                        <p class="text-sm text-gray-600">{{ $product->stock->quantity }} units available</p>
                        @endif
                    </div>

                    <!-- Description -->
                    @if($product->description)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>
                    @endif

                    <!-- Add to Cart -->
                    @auth
                    @if(in_array(auth()->user()->user_type, ['student', 'associate']) && $product->stock && $product->stock->quantity > 0)
                    <form action="{{ route(auth()->user()->user_type . '.cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="flex gap-4">
                            <div class="flex items-center border border-gray-300 rounded-lg">
                                <button type="button" class="px-3 py-2 hover:bg-gray-100 transition" onclick="decrement()">
                                    <i class="fas fa-minus text-sm"></i>
                                </button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1"
                                    max="{{ $product->stock->quantity }}"
                                    class="w-16 text-center border-0 focus:ring-0" readonly>
                                <button type="button" class="px-3 py-2 hover:bg-gray-100 transition" onclick="increment()">
                                    <i class="fas fa-plus text-sm"></i>
                                </button>
                            </div>
                            <button type="submit" class="flex-1 bg-accent-500 hover:bg-accent-600 text-white px-6 py-3 rounded-lg transition font-semibold">
                                <i class="fas fa-cart-plus mr-2"></i> Add to Cart
                            </button>
                        </div>
                    </form>

                    @if(auth()->user()->user_type == 'student')
                    <div class="mt-4 p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg">
                        <p class="text-sm text-gray-700">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                            <strong>Lipa Mdogo Mdogo:</strong> You can pay in installments!
                            Items are released after paying 50% and STEM/CMF approval.
                        </p>
                    </div>
                    @endif
                    @elseif($product->stock && $product->stock->quantity == 0)
                    <button disabled class="w-full bg-gray-300 text-gray-500 px-6 py-3 rounded-lg cursor-not-allowed font-semibold">
                        <i class="fas fa-times-circle mr-2"></i> Out of Stock
                    </button>
                    @endif
                    @else
                    <div class="p-6 bg-gray-50 rounded-lg text-center">
                        <i class="fas fa-lock text-3xl text-gray-400 mb-3"></i>
                        <p class="text-gray-700 mb-4">Please login to purchase this item</p>
                        <div class="flex gap-3 justify-center">
                            <a href="{{ route('login') }}" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700 transition">
                                Login
                            </a>
                            <a href="{{ route('register.student') }}" class="border border-primary-600 text-primary-600 px-6 py-2 rounded-lg hover:bg-primary-50 transition">
                                Register as Student
                            </a>
                        </div>
                    </div>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">You May Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                <div class="group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-lg transition">
                    <div class="aspect-square w-full overflow-hidden bg-gray-100">
                        @if($related->image)
                        <img src="{{ Storage::url($related->image) }}"
                            alt="{{ $related->name }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-image text-4xl text-gray-400"></i>
                        </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1">{{ $related->name }}</h3>
                        @php $relatedPrice = $related->getPrice($userType ?? 'student'); @endphp
                        <p class="text-lg font-bold text-primary-600">KSh {{ number_format($relatedPrice, 2) }}</p>
                        <a href="{{ route('products.show', $related->id) }}" class="mt-2 inline-block text-sm text-primary-600 hover:text-primary-700">
                            View Details →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

<script>
    const quantityInput = document.getElementById('quantity');
    const maxStock = {
        {
            $product - > stock ? $product - > stock - > quantity : 0
        }
    };

    function increment() {
        let current = parseInt(quantityInput.value);
        if (current < maxStock) {
            quantityInput.value = current + 1;
        }
    }

    function decrement() {
        let current = parseInt(quantityInput.value);
        if (current > 1) {
            quantityInput.value = current - 1;
        }
    }
</script>
@endsection