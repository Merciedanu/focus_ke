@extends('layouts.app')

@section('title', 'Shop - FOCUS Kenya')

@section('content')
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Our Products</h1>
            <p class="text-gray-600 mt-2">Discover quality Christian literature and branded merchandise</p>
        </div>

        <!-- Filters Bar -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('products.index') }}"
                        class="px-4 py-2 rounded-full text-sm font-medium transition
                       {{ !request()->has('source') ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        All Products
                    </a>
                    <a href="{{ route('products.index', ['source' => 'tatua']) }}"
                        class="px-4 py-2 rounded-full text-sm font-medium transition
                       {{ request('source') == 'tatua' ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        <i class="fas fa-tshirt mr-1"></i> TATUA
                    </a>
                    <a href="{{ route('products.index', ['source' => 'bookstalls']) }}"
                        class="px-4 py-2 rounded-full text-sm font-medium transition
                       {{ request('source') == 'bookstalls' ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        <i class="fas fa-book mr-1"></i> Bookstalls
                    </a>
                </div>

                <div class="flex items-center gap-3">
                    <label class="text-sm text-gray-600">Sort by:</label>
                    <select id="sort" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z to A</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
            <div class="group bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <!-- Product Image -->
                <div class="aspect-square w-full overflow-hidden bg-gray-100 relative">
                    @if($product->image)
                    <img src="{{ Storage::url($product->image) }}"
                        alt="{{ $product->name }}"
                        class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="h-full w-full flex items-center justify-center">
                        <i class="fas fa-image text-5xl text-gray-300"></i>
                    </div>
                    @endif

                    <!-- Source Badge -->
                    <div class="absolute top-3 left-3">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $product->source === 'tatua' ? 'bg-primary-600' : 'bg-accent-500' }} text-white">
                            {{ $product->source === 'tatua' ? 'TATUA' : 'Bookstalls' }}
                        </span>
                    </div>

                    <!-- Stock Badge -->
                    @if($product->stock && $product->stock->quantity <= $product->low_stock_threshold && $product->stock->quantity > 0)
                        <div class="absolute top-3 right-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-500 text-white animate-pulse">
                                Low Stock
                            </span>
                        </div>
                        @elseif($product->stock && $product->stock->quantity == 0)
                        <div class="absolute top-3 right-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-500 text-white">
                                Out of Stock
                            </span>
                        </div>
                        @endif
                </div>

                <!-- Product Info -->
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">
                        <a href="{{ route('products.show', $product->id) }}" class="hover:text-primary-600 transition">
                            {{ $product->name }}
                        </a>
                    </h3>

                    @if($product->category)
                    <p class="text-xs text-gray-500 mb-2">{{ $product->category->name }}</p>
                    @endif

                    @php
                    $userType = auth()->check() ? auth()->user()->user_type : 'student';
                    $price = $product->getPrice($userType);
                    @endphp

                    <div class="flex justify-between items-center mt-2">
                        <div>
                            <p class="text-xl font-bold text-primary-600">KSh {{ number_format($price, 2) }}</p>
                            @if(auth()->check() && auth()->user()->user_type == 'student')
                            <p class="text-xs text-green-600">
                                <i class="fas fa-graduation-cap"></i> Student Price
                            </p>
                            @endif
                        </div>

                        @auth
                        @if(in_array(auth()->user()->user_type, ['student', 'associate']) && $product->stock && $product->stock->quantity > 0)
                        <form action="{{ route(auth()->user()->user_type . '.cart.add') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="bg-accent-500 hover:bg-accent-600 text-white px-3 py-2 rounded-lg transition text-sm">
                                <i class="fas fa-cart-plus"></i>
                                <span class="hidden sm:inline ml-1">Add</span>
                            </button>
                        </form>
                        @elseif($product->stock && $product->stock->quantity == 0)
                        <button disabled class="bg-gray-300 text-gray-500 px-3 py-2 rounded-lg text-sm cursor-not-allowed">
                            <i class="fas fa-times-circle"></i> Out of Stock
                        </button>
                        @endif
                        @else
                        <a href="{{ route('login') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-lg transition text-sm">
                            <i class="fas fa-lock"></i> Login
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->links() }}
        </div>

        @else
        <!-- No Products -->
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Products Found</h3>
            <p class="text-gray-500">Check back later for new arrivals!</p>
        </div>
        @endif

    </div>
</div>

<script>
    document.getElementById('sort')?.addEventListener('change', function() {
        const url = new URL(window.location.href);
        url.searchParams.set('sort', this.value);
        window.location.href = url.toString();
    });
</script>
@endsection