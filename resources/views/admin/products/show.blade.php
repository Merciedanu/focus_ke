@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6">
            @if($product->image)
            <img src="{{ Helpers::getProductImage($product) }}"
                alt="{{ $product->name }}"
                class="img-fluid rounded">
            @endif
        </div>
        <div class="col-md-6">
            <h2>{{ $product->name }}</h2>
            <p class="text-muted">SKU: {{ $product->sku }}</p>

            {{-- Using product model helper --}}
            <h3 class="text-primary">{{ $product->getFormattedPrice(auth()->check() ? auth()->user()->user_type : 'student') }}</h3>

            @if($product->description)
            <p>{{ Helpers::truncate($product->description, 200) }}</p>
            @endif

            <div class="alert alert-info">
                <i class="{{ Helpers::getProductSourceIcon($product->source) }}"></i>
                {{ Helpers::getProductSourceLabel($product->source) }}
            </div>

            @if($product->stock && $product->stock->quantity > 0)
            <div class="alert alert-success">
                In Stock: {{ $product->stock->quantity }} units
                @if($product->isLowStock())
                <span class="badge badge-warning">Low Stock!</span>
                @endif
            </div>
            @else
            <div class="alert alert-danger">Out of Stock</div>
            @endif

            @auth
            @if(in_array(auth()->user()->user_type, ['student', 'associate']))
            <form action="{{ route(auth()->user()->user_type . '.cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" value="1" min="1"
                        max="{{ $product->stock ? $product->stock->quantity : 0 }}"
                        class="form-control" style="width: 100px">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
            </form>
            @endif
            @else
            <a href="{{ route('login') }}" class="btn btn-primary">Login to Purchase</a>
            @endauth
        </div>
    </div>
</div>
@endsection