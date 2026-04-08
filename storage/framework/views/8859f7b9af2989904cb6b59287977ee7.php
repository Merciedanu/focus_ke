<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'FOCUS Kenya'); ?></title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.5);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #f97316, #fb923c);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #ea580c, #f97316);
        }

        /* Glass Morphism */
        .glass {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(249, 115, 22, 0.2);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        /* Typography */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Nav Item Styles */
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: #9ca3af;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 0.875rem;
        }

        .nav-item:hover {
            background: rgba(249, 115, 22, 0.1);
            color: white;
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(251, 146, 60, 0.1));
            color: #f97316;
            border-left: 3px solid #f97316;
        }

        .nav-item i {
            width: 20px;
            font-size: 1rem;
        }
    </style>
</head>

<body>
    <!-- Main Layout with Sidebar -->
    <div class="flex">
        <!-- Sidebar -->
        <?php if(auth()->guard()->check()): ?>
        <?php
        $user = auth()->user();
        $userType = $user->user_type;
        ?>
        <div class="fixed left-0 top-0 h-full w-64 bg-[#0f172a] border-r border-orange-500/20 z-30 overflow-y-auto">
            <div class="flex flex-col h-full">
                <!-- Logo Section -->
                <div class="p-6 border-b border-orange-500/20">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-cross text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-white font-bold text-lg">FOCUS Kenya</h2>
                            <p class="text-xs text-gray-400 capitalize"><?php echo e(str_replace('_', ' ', $userType)); ?></p>
                        </div>
                    </div>
                </div>

                <!-- User Info -->
                <div class="p-4 border-b border-orange-500/20">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center">
                            <?php if($user->profile_picture): ?>
                            <img src="<?php echo e(asset($user->profile_picture)); ?>" class="w-full h-full rounded-full object-cover">
                            <?php else: ?>
                            <i class="fas fa-user text-gray-400 text-lg"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="text-white text-sm font-semibold"><?php echo e($user->first_name); ?> <?php echo e($user->last_name); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e($user->email); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                    <?php switch($userType):
                    case ('student'): ?>
                    <a href="<?php echo e(route('student.dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('student.dashboard') ? 'active' : ''); ?>">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('products.index')); ?>" class="nav-item <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>">
                        <i class="fas fa-store w-5"></i>
                        <span>Products</span>
                    </a>
                    <a href="<?php echo e(route('student.cart')); ?>" class="nav-item <?php echo e(request()->routeIs('student.cart') ? 'active' : ''); ?>">
                        <i class="fas fa-shopping-cart w-5"></i>
                        <span>Cart</span>
                        <span id="cartBadge" class="ml-auto bg-orange-500 text-white text-xs rounded-full px-2 py-0.5">0</span>
                    </a>
                    <a href="<?php echo e(route('student.orders')); ?>" class="nav-item <?php echo e(request()->routeIs('student.orders*') ? 'active' : ''); ?>">
                        <i class="fas fa-shopping-bag w-5"></i>
                        <span>My Orders</span>
                    </a>
                    <a href="<?php echo e(route('student.profile')); ?>" class="nav-item <?php echo e(request()->routeIs('student.profile') ? 'active' : ''); ?>">
                        <i class="fas fa-user w-5"></i>
                        <span>Profile</span>
                    </a>
                    <?php break; ?>

                    <?php case ('associate'): ?>
                    <a href="<?php echo e(route('associate.dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('associate.dashboard') ? 'active' : ''); ?>">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('associate.products')); ?>" class="nav-item <?php echo e(request()->routeIs('associate.products') ? 'active' : ''); ?>">
                        <i class="fas fa-store w-5"></i>
                        <span>Products</span>
                    </a>
                    <a href="<?php echo e(route('associate.cart')); ?>" class="nav-item <?php echo e(request()->routeIs('associate.cart') ? 'active' : ''); ?>">
                        <i class="fas fa-shopping-cart w-5"></i>
                        <span>Cart</span>
                    </a>
                    <a href="<?php echo e(route('associate.orders')); ?>" class="nav-item <?php echo e(request()->routeIs('associate.orders*') ? 'active' : ''); ?>">
                        <i class="fas fa-shopping-bag w-5"></i>
                        <span>My Orders</span>
                    </a>
                    <a href="<?php echo e(route('associate.profile')); ?>" class="nav-item <?php echo e(request()->routeIs('associate.profile') ? 'active' : ''); ?>">
                        <i class="fas fa-user w-5"></i>
                        <span>Profile</span>
                    </a>
                    <?php break; ?>

                    <?php case ('stem'): ?>
                    <a href="#" class="nav-item">
                        <i class="fas fa-chalkboard-user w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-clock w-5"></i>
                        <span>Pending Approvals</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-box-open w-5"></i>
                        <span>Pickup List</span>
                    </a>
                    <?php break; ?>

                    <?php case ('cmf'): ?>
                    <a href="#" class="nav-item">
                        <i class="fas fa-chalkboard-user w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-clock w-5"></i>
                        <span>Pending Approvals</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-box-open w-5"></i>
                        <span>Pickup List</span>
                    </a>
                    <?php break; ?>

                    <?php case ('tatua_staff'): ?>
                    <a href="#" class="nav-item">
                        <i class="fas fa-tshirt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-boxes w-5"></i>
                        <span>Stock Management</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-truck w-5"></i>
                        <span>Pickup Requests</span>
                    </a>
                    <?php break; ?>

                    <?php case ('bookstalls_staff'): ?>
                    <a href="#" class="nav-item">
                        <i class="fas fa-book w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-boxes w-5"></i>
                        <span>Stock Management</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-truck w-5"></i>
                        <span>Pickup Requests</span>
                    </a>
                    <?php break; ?>

                    <?php case ('admin'): ?>
                    <?php case ('super_admin'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-item">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="<?php echo e(route('admin.products.index')); ?>" class="nav-item">
                        <i class="fas fa-boxes w-5"></i>
                        <span>Products</span>
                    </a>
                    <a href="<?php echo e(route('admin.orders.index')); ?>" class="nav-item">
                        <i class="fas fa-shopping-cart w-5"></i>
                        <span>Orders</span>
                    </a>
                    <a href="<?php echo e(route('admin.users.index')); ?>" class="nav-item">
                        <i class="fas fa-users w-5"></i>
                        <span>Users</span>
                    </a>
                    <?php break; ?>
                    <?php endswitch; ?>
                </nav>

                <!-- Footer / Logout -->
                <div class="p-4 border-t border-orange-500/20">
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="nav-item w-full text-left text-red-400 hover:bg-red-500/10">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Main Content -->
        <main class="flex-1 min-h-screen transition-all duration-300" style="margin-left: <?php echo e(auth()->check() ? '256px' : '0'); ?>">
            <?php if(auth()->guard()->check()): ?>
            <!-- Top Navbar for Mobile -->
            <div class="lg:hidden fixed top-0 left-0 right-0 bg-[#0f172a]/80 backdrop-blur-md border-b border-orange-500/20 z-20">
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-cross text-white text-sm"></i>
                        </div>
                        <span class="text-white font-bold">FOCUS Kenya</span>
                    </div>
                    <button id="mobileMenuBtn" class="text-white">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu Overlay -->
            <div id="mobileMenu" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden">
                <div class="w-64 bg-[#0f172a] h-full overflow-y-auto">
                    <div class="p-4 border-b border-orange-500/20">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-cross text-white"></i>
                                </div>
                                <span class="text-white font-bold">FOCUS Kenya</span>
                            </div>
                            <button id="closeMenuBtn" class="text-gray-400">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                    </div>
                    <div id="mobileNavContent"></div>
                </div>
            </div>
            <?php endif; ?>

            <div class="p-4 md:p-6 lg:p-8 pt-20 lg:pt-8">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        <?php if(auth()->guard()->check()): ?>
        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMenuBtn = document.getElementById('closeMenuBtn');

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
        }

        if (closeMenuBtn) {
            closeMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                document.body.style.overflow = '';
            });
        }

        // Copy sidebar content to mobile
        function copySidebarToMobile() {
            const sidebar = document.querySelector('.fixed.left-0.top-0');
            const mobileNav = document.getElementById('mobileNavContent');
            if (sidebar && mobileNav) {
                const clone = sidebar.cloneNode(true);
                clone.classList.remove('fixed', 'left-0', 'top-0', 'w-64');
                clone.style.position = 'relative';
                clone.style.width = '100%';
                mobileNav.innerHTML = '';
                mobileNav.appendChild(clone);
            }
        }

        setTimeout(copySidebarToMobile, 100);

        // Update cart badge for student
        <?php if(isset($userType) && $userType === 'student'): ?>

        function updateCartCount(count) {
            const badges = document.querySelectorAll('#cartBadge');
            badges.forEach(badge => {
                if (badge) badge.textContent = count;
            });
        }

        fetch('<?php echo e(route("student.cart.count")); ?>')
            .then(response => response.json())
            .then(data => {
                if (data.count) {
                    updateCartCount(data.count);
                }
            })
            .catch(error => console.log('Cart count error:', error));
        <?php endif; ?>
        <?php endif; ?>
    </script>
</body>

</html><?php /**PATH C:\Users\MERCY\focus_ke\resources\views/layouts/app.blade.php ENDPATH**/ ?>