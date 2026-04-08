

<?php $__env->startSection('title', 'Products - Associate Portal'); ?>

<?php $__env->startSection('content'); ?>
<div class="fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Products</h1>
        <p class="text-gray-400">Browse our collection at associate prices</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="product-card">
            <div class="relative h-48 overflow-hidden bg-gray-800">
                <?php if($product->image): ?>
                <img src="<?php echo e(asset('storage/' . $product->image)); ?>"
                    alt="<?php echo e($product->name); ?>"
                    class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                <?php else: ?>
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fas fa-image text-gray-600 text-5xl"></i>
                </div>
                <?php endif; ?>

                <div class="absolute top-2 right-2">
                    <?php
                    $stockQty = $product->stock_quantity;
                    if ($stockQty <= 0) {
                        $stockClass='bg-red-500' ;
                        $stockIcon='fa-times-circle' ;
                        $stockText='Out of Stock' ;
                        } elseif ($stockQty <=5) {
                        $stockClass='bg-yellow-500' ;
                        $stockIcon='fa-exclamation-triangle' ;
                        $stockText='Low Stock' ;
                        } else {
                        $stockClass='bg-green-500' ;
                        $stockIcon='fa-check-circle' ;
                        $stockText='In Stock' ;
                        }
                        ?>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($stockClass); ?> bg-opacity-20">
                        <i class="fas <?php echo e($stockIcon); ?> mr-1"></i>
                        <?php echo e($stockText); ?>

                        </span>
                </div>
            </div>
            <div class="p-4">
                <h3 class="text-lg font-bold text-white mb-2"><?php echo e($product->name); ?></h3>
                <p class="text-gray-400 text-sm mb-3">
                    <?php
                    $description = $product->description ?? 'No description';
                    echo strlen($description) > 80 ? substr($description, 0, 80) . '...' : $description;
                    ?>
                </p>
                <div class="flex justify-between items-center">
                    <div>
                        <span class="text-orange-500 font-bold text-xl">KSh <?php echo e(number_format($product->display_price, 2)); ?></span>
                        <p class="text-xs text-gray-500 mt-1">Stock: <?php echo e($stockQty); ?></p>
                    </div>
                    <button onclick="addToCart(<?php echo e($product->id); ?>)"
                        class="bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg hover:scale-105 transition-transform"
                        <?php echo e($stockQty <= 0 ? 'disabled' : ''); ?>>
                        <i class="fas fa-cart-plus mr-2"></i> Add to Cart
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-8">
        <?php echo e($products->links()); ?>

    </div>
</div>

<style>
    .product-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        border-color: rgba(249, 115, 22, 0.5);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<script>
    function addToCart(productId) {
        const button = event.currentTarget;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Adding...';

        fetch('<?php echo e(route("associate.cart.add")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    button.innerHTML = '<i class="fas fa-check mr-2"></i> Added!';
                    setTimeout(() => {
                        button.innerHTML = '<i class="fas fa-cart-plus mr-2"></i> Add to Cart';
                        button.disabled = false;
                    }, 2000);
                } else {
                    showToast(data.message, 'error');
                    button.innerHTML = '<i class="fas fa-cart-plus mr-2"></i> Add to Cart';
                    button.disabled = false;
                }
            })
            .catch(error => {
                showToast('Error adding to cart', 'error');
                button.innerHTML = '<i class="fas fa-cart-plus mr-2"></i> Add to Cart';
                button.disabled = false;
            });
    }

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg text-white z-50 ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    }`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MERCY\focus_ke\resources\views/associate/products.blade.php ENDPATH**/ ?>