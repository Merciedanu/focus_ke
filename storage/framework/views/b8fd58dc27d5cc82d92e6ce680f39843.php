

<?php $__env->startSection('title', 'Associate Dashboard - FOCUS Kenya'); ?>

<?php $__env->startSection('content'); ?>
<div class="fade-in">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Welcome back, <?php echo e($user->first_name); ?>! 👋</h1>
        <p class="text-orange-100">Manage your orders, browse products at associate prices.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="stat-card">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-shopping-bag text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white"><?php echo e($totalOrders); ?></h3>
                <p class="text-gray-400 text-sm">Total Orders</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-orange-500/20">
                <i class="fas fa-coins text-orange-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white">KSh <?php echo e(number_format($totalSpent, 2)); ?></h3>
                <p class="text-gray-400 text-sm">Total Spent</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-yellow-500/20">
                <i class="fas fa-clock text-yellow-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white"><?php echo e($pendingOrders); ?></h3>
                <p class="text-gray-400 text-sm">Pending Orders</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-green-500/20">
                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
            </div>
            <div class="mt-4">
                <h3 class="text-2xl font-bold text-white"><?php echo e($deliveredOrders); ?></h3>
                <p class="text-gray-400 text-sm">Delivered</p>
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-white">Featured Products</h2>
            <a href="<?php echo e(route('associate.products')); ?>" class="text-orange-500 hover:text-orange-400 transition">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($product->stock_class); ?> bg-opacity-20">
                            <i class="fas <?php echo e($product->stock_status === 'in_stock' ? 'fa-check-circle' : ($product->stock_status === 'low_stock' ? 'fa-exclamation-triangle' : 'fa-times-circle')); ?> mr-1"></i>
                            <?php echo e($product->stock_text); ?>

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
                            <p class="text-xs text-gray-500 mt-1">Stock: <?php echo e($product->stock_quantity); ?></p>
                        </div>
                        <a href="<?php echo e(route('associate.products')); ?>" class="bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg hover:scale-105 transition-transform">
                            Shop Now
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <!-- Recent Orders -->
    <?php if($recentOrders->count() > 0): ?>
    <div class="glass-card p-6">
        <h2 class="text-2xl font-bold text-white mb-4">Recent Orders</h2>
        <div class="space-y-3">
            <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-gray-800/50 rounded-lg p-4 hover:bg-gray-800/70 transition">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <p class="text-white font-semibold">Order #<?php echo e($order->order_number); ?></p>
                        <p class="text-gray-400 text-sm"><?php echo e($order->created_at->format('M d, Y')); ?></p>
                        <p class="text-orange-500 font-bold mt-1">KSh <?php echo e(number_format($order->total_amount, 2)); ?></p>
                    </div>
                    <div class="text-right">
                        <?php
                        $statusColors = [
                        'pending' => 'bg-yellow-500',
                        'approved' => 'bg-blue-500',
                        'processing' => 'bg-orange-500',
                        'ready_for_pickup' => 'bg-green-500',
                        'delivered' => 'bg-gray-500',
                        'cancelled' => 'bg-red-500'
                        ];
                        $statusColor = $statusColors[$order->order_status] ?? 'bg-gray-500';
                        ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium <?php echo e($statusColor); ?> bg-opacity-20">
                            <?php echo e(ucfirst(str_replace('_', ' ', $order->order_status))); ?>

                        </span>
                        <div class="mt-2">
                            <a href="<?php echo e(route('associate.orders.show', $order->id)); ?>" class="text-orange-500 text-sm hover:text-orange-400 transition">
                                View Details <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-4 text-center">
            <a href="<?php echo e(route('associate.orders')); ?>" class="text-orange-500 hover:text-orange-400 transition">
                View All Orders <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
    .stat-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: rgba(249, 115, 22, 0.5);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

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

    .glass-card {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(249, 115, 22, 0.2);
        border-radius: 1rem;
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        border-color: rgba(249, 115, 22, 0.5);
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MERCY\focus_ke\resources\views/associate/dashboard.blade.php ENDPATH**/ ?>