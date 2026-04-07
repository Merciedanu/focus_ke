<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'FOCUS Kenya'); ?> - Christian Literature & Merchandise</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom Theme Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#1e3a8a',
                            100: '#1e40af',
                            200: '#1e3a8a',
                            300: '#1e3a8a',
                            400: '#1e3a8a',
                            500: '#0f172a', // Dark Blue
                            600: '#0a0f1f',
                            700: '#05070f',
                            800: '#03050a',
                            900: '#010105',
                        },
                        accent: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            200: '#fed7aa',
                            300: '#fdba74',
                            400: '#fb923c',
                            500: '#f97316', // Orange
                            600: '#ea580c',
                            700: '#c2410c',
                            800: '#9a3412',
                            900: '#7c2d12',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        }

        .hover-scale {
            transition: transform 0.3s ease;
        }

        .hover-scale:hover {
            transform: translateY(-5px);
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #f97316;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="gradient-bg text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-2">
                        <i class="fas fa-cross text-accent-500 text-2xl"></i>
                        <span class="font-bold text-xl">FOCUS Kenya</span>
                    </a>
                    <div class="hidden md:flex ml-10 space-x-8">
                        <a href="/" class="hover:text-accent-400 transition px-3 py-2 text-sm font-medium">Home</a>
                        <a href="/products" class="hover:text-accent-400 transition px-3 py-2 text-sm font-medium">Shop</a>
                        <a href="/products?source=tatua" class="hover:text-accent-400 transition px-3 py-2 text-sm font-medium">TATUA</a>
                        <a href="/products?source=bookstalls" class="hover:text-accent-400 transition px-3 py-2 text-sm font-medium">Bookstalls</a>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route(auth()->user()->user_type . '.dashboard')); ?>" class="hover:text-accent-400 transition">
                        <i class="fas fa-tachometer-alt"></i>
                        <span class="ml-1 hidden md:inline">Dashboard</span>
                    </a>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 hover:text-accent-400 transition">
                            <i class="fas fa-user-circle text-2xl"></i>
                            <span class="hidden md:inline"><?php echo e(auth()->user()->first_name); ?></span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i> Profile
                            </a>
                            <form method="POST" action="/logout">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php else: ?>
                    <a href="/login" class="bg-accent-500 hover:bg-accent-600 text-white px-4 py-2 rounded-md transition text-sm font-medium">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                    <a href="/register/student" class="border border-white hover:bg-white hover:text-primary-600 px-4 py-2 rounded-md transition text-sm font-medium">
                        <i class="fas fa-user-plus mr-2"></i>Register
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="gradient-bg text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">FOCUS Kenya</h3>
                    <p class="text-sm text-gray-300">Equipping students and associates with quality Christian literature and merchandise.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/products" class="text-gray-300 hover:text-accent-400 transition">Shop Now</a></li>
                        <li><a href="/products?source=tatua" class="text-gray-300 hover:text-accent-400 transition">TATUA Merchandise</a></li>
                        <li><a href="/products?source=bookstalls" class="text-gray-300 hover:text-accent-400 transition">Bookstalls</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Support</h3>
                    <ul class="space-y-2 text-sm">
                        <li><i class="fas fa-phone mr-2 text-accent-500"></i> +254 700 000 000</li>
                        <li><i class="fas fa-envelope mr-2 text-accent-500"></i> info@focuskenya.org</li>
                        <li><i class="fas fa-map-marker-alt mr-2 text-accent-500"></i> Nairobi, Kenya</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Follow Us</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-accent-400 transition text-xl"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-300 hover:text-accent-400 transition text-xl"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-300 hover:text-accent-400 transition text-xl"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-300 hover:text-accent-400 transition text-xl"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-400">
                <p>&copy; <?php echo e(date('Y')); ?> FOCUS Kenya. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html><?php /**PATH C:\Users\MERCY\focus_ke\resources\views/layouts/app.blade.php ENDPATH**/ ?>