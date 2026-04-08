@php
$stockStatus = $product->stock_status;
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $stockStatus['class'] }} bg-opacity-20">
    <i class="fas {{ $stockStatus['icon'] }} mr-1"></i>
    {{ $stockStatus['text'] }}
</span>

@if($product->stock_quantity > 0)
<span class="ml-2 text-xs text-gray-400">
    {{ $product->stock_quantity }} left
</span>
@endif