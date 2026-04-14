@extends('layouts.app')

@section('title', 'Add Bookstalls Product')

@section('content')
<div class="fade-in">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Add New Bookstalls Product</h1>
            <p class="text-gray-400 text-sm mt-1">Add a new book or Christian resource to your collection</p>
        </div>
        <a href="{{ route('bookstalls.products.index') }}" class="text-gray-400 hover:text-white">
            <i class="fas fa-arrow-left mr-2"></i>Back to Products
        </a>
    </div>

    <div class="glass-card p-6">
        <form action="{{ route('bookstalls.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Category *</label>
                        <select name="category_id" required class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">SKU (Optional)</label>
                        <input type="text" name="sku" value="{{ old('sku') }}" class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        <p class="text-gray-500 text-sm mt-1">Leave empty to auto-generate</p>
                        @error('sku') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Product Image</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-700 border-dashed rounded-lg hover:border-orange-500 transition cursor-pointer" id="imageUploadArea">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-cloud-upload-alt text-gray-500 text-3xl"></i>
                                <div class="text-sm text-gray-400">
                                    <label class="relative cursor-pointer rounded-md font-medium text-orange-500 hover:text-orange-400">
                                        <span>Upload an image</span>
                                        <input type="file" name="image" accept="image/*" class="sr-only" onchange="previewImage(this)">
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                            </div>
                        </div>
                        <div id="imagePreview" class="mt-3 hidden">
                            <img id="previewImg" class="w-32 h-32 object-cover rounded-lg">
                            <button type="button" onclick="clearImage()" class="text-red-500 text-sm mt-1">Remove</button>
                        </div>
                        @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Associate Price * (Full Price)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-400">KSh</span>
                            <input type="number" name="associate_price" id="associate_price" value="{{ old('associate_price') }}" step="0.01" required class="w-full pl-12 pr-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        </div>
                        <p class="text-gray-500 text-sm mt-1">Student price will be auto-calculated as 70% of this amount (30% discount)</p>
                        @error('associate_price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Student Price (Auto-calculated - 30% OFF)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-400">KSh</span>
                            <input type="text" id="student_price_display" readonly class="w-full pl-12 pr-4 py-2 bg-gray-800/50 border border-orange-500 rounded-lg text-orange-400 font-semibold">
                            <input type="hidden" name="student_price" id="student_price_hidden">
                        </div>
                        <p class="text-green-500 text-sm mt-1"><i class="fas fa-info-circle mr-1"></i>Auto-calculated: 30% discount from Associate Price</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Initial Stock *</label>
                        <input type="number" name="initial_stock" value="{{ old('initial_stock', 0) }}" min="0" required class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        @error('initial_stock') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-white mb-2">Low Stock Threshold *</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', 10) }}" min="1" required class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none">
                        <p class="text-gray-500 text-sm mt-1">Alert when stock reaches this number</p>
                        @error('low_stock_threshold') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                            <span class="text-white">Active (visible to customers)</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-gray-700">
                <a href="{{ route('bookstalls.products.index') }}" class="px-6 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:scale-105 transition-transform">
                    <i class="fas fa-save mr-2"></i>Create Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const associatePriceInput = document.getElementById('associate_price');
    const studentPriceDisplay = document.getElementById('student_price_display');
    const studentPriceHidden = document.getElementById('student_price_hidden');

    function calculateStudentPrice() {
        let associatePrice = parseFloat(associatePriceInput.value) || 0;
        let studentPrice = associatePrice * 0.7;
        studentPriceDisplay.value = 'KSh ' + studentPrice.toFixed(2);
        studentPriceHidden.value = studentPrice.toFixed(2);
    }

    associatePriceInput.addEventListener('input', calculateStudentPrice);
    calculateStudentPrice();

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').classList.remove('hidden');
                document.getElementById('imageUploadArea').style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function clearImage() {
        document.querySelector('input[name="image"]').value = '';
        document.getElementById('imagePreview').classList.add('hidden');
        document.getElementById('imageUploadArea').style.display = 'block';
    }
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