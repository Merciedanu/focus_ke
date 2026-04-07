

<?php $__env->startSection('title', 'Shop - FOCUS Kenya'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Our Products</h1>
        
        <?php if($products->count() > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition">
                <div class="aspect-square bg-gray-100 flex items-center justify-center">
                    <?php if($product->image): ?>
                        <img src="<?php echo e(Storage::url($product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <i class="fas fa-image text-4xl text-gray-400"></i>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900"><?php echo e($product->name); ?></h3>
                    <?php
                        $price = $product->getPrice(auth()->check() ? auth()->user()->user_type : 'student');
                    ?>
                    <p class="text-lg font-bold text-primary-600 mt-2">KSh <?php echo e(number_format($price, 2)); ?></p>
                    <a href="<?php echo e(route('products.show', $product->id)); ?>" class="mt-3 inline-block text-primary-600 hover:text-primary-700">
                        View Details →
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-8">
            <?php echo e($products->links()); ?>

        </div>
        <?php else: ?>
        <div class="text-center py-12">
            <p class="text-gray-500">No products found.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MERCY\focus_ke\resources\views/products/index.blade.php ENDPATH**/ ?>