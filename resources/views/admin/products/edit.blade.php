@extends('layouts.app')

@section('title', 'Edit Product - Admin')

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Edit Product: {{ $product->name }}</h1>
        <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-left mr-2"></i>Back to Products
        </a>
    </div>

    <div class="glass-card p-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Category *</label>
                        <select name="category_id" required class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ ucfirst($category->source) }})
                            </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Source *</label>
                        <select name="source" id="source" required class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                            @foreach($sources as $key => $label)
                            <option value="{{ $key }}" {{ old('source', $product->source) == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('source') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">SKU</label>
                        <input type="text" value="{{ $product->sku }}" disabled class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-gray-400">
                        <p class="text-gray-500 text-sm mt-1">SKU cannot be changed</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">{{ old('description', $product->description) }}</textarea>
                        @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Current Product Image</label>
                        @if($product->image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded-lg">
                        </div>
                        @endif
                        <label class="block text-white mb-2">Change Image</label>
                        <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        <p class="text-gray-500 text-sm mt-1">Max 2MB. JPG, PNG, GIF</p>
                        @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Associate Price * (Full Price)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-400">KSh</span>
                            <input type="number" name="associate_price" id="associate_price" value="{{ old('associate_price', $associatePrice->price ?? 0) }}" step="0.01" required class="w-full pl-12 pr-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        </div>
                        <p class="text-gray-500 text-sm mt-1">Student price will be auto-calculated as 70% of this amount</p>
                        @error('associate_price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Student Price * (Auto-calculated - 30% OFF)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-400">KSh</span>
                            <input type="text" id="student_price_display" readonly class="w-full pl-12 pr-4 py-2 bg-gray-800/50 border border-orange-500 rounded-lg text-orange-400 font-semibold">
                            <input type="hidden" name="student_price" id="student_price_hidden">
                        </div>
                        <p class="text-green-500 text-sm mt-1"><i class="fas fa-info-circle mr-1"></i>Auto-calculated: 30% discount from Associate Price</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Low Stock Threshold *</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" min="1" required class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        @error('low_stock_threshold') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="mr-2">
                            <span class="text-white">Active (visible to customers)</span>
                        </label>
                    </div>

                    <div class="mb-4">
                        <div class="bg-gray-800/30 rounded-lg p-3">
                            <p class="text-gray-400 text-sm">Current Stock: <span class="text-white font-bold">{{ $product->stock_quantity }} units</span></p>
                            <p class="text-gray-500 text-xs mt-1">Use the Stock Management page to adjust inventory</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-gray-700">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:scale-105 transition-transform">
                    <i class="fas fa-save mr-2"></i>Update Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const associatePriceInput = document.getElementById('associate_price');
    const studentPriceDisplay = document.getElementById('student_price_display');
    const studentPriceHidden = document.getElementById('student_price_hidden');
    const currentAssociatePrice = {
        {
            $associatePrice - > price ?? 0
        }
    };

    function calculateStudentPrice() {
        let associatePrice = parseFloat(associatePriceInput.value) || 0;
        let studentPrice = associatePrice * 0.7; // 30% discount
        studentPriceDisplay.value = 'KSh ' + studentPrice.toFixed(2);
        studentPriceHidden.value = studentPrice.toFixed(2);
    }

    associatePriceInput.addEventListener('input', calculateStudentPrice);
    // Set initial values
    studentPriceDisplay.value = 'KSh ' + (currentAssociatePrice * 0.7).toFixed(2);
    studentPriceHidden.value = (currentAssociatePrice * 0.7).toFixed(2);
</script>

<style>
    .glass-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
    }
</style>
@endsection