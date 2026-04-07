<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>FOCUS Kenya | Student Dashboard</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,100;14..32,200;14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#0f172a',
                            100: '#1e293b',
                            200: '#334155',
                            300: '#475569',
                            400: '#64748b',
                            500: '#0f172a',
                            600: '#0a0f1f',
                            700: '#070b15',
                            800: '#03050a',
                            900: '#010105',
                        },
                        accent: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            200: '#fed7aa',
                            300: '#fdba74',
                            400: '#fb923c',
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                            800: '#9a3412',
                            900: '#7c2d12',
                        }
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'heading': ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'slide-in-right': 'slideInRight 0.5s ease-out',
                        'pulse-slow': 'pulse 3s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-20px)'
                            },
                        },
                        glow: {
                            '0%, 100%': {
                                boxShadow: '0 0 5px rgba(249, 115, 22, 0.5)'
                            },
                            '50%': {
                                boxShadow: '0 0 20px rgba(249, 115, 22, 0.8)'
                            },
                        },
                        slideUp: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(30px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            },
                        },
                        slideInRight: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateX(50px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateX(0)'
                            },
                        },
                    },
                }
            }
        }
    </script>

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
            overflow-x: hidden;
        }

        /* Glass Morphism Effect */
        .glass {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(249, 115, 22, 0.2);
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(249, 115, 22, 0.2);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(249, 115, 22, 0.5);
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 50%, #fed7aa 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Animated Background Particles */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            background: rgba(249, 115, 22, 0.1);
            border-radius: 50%;
            animation: floatBg 20s infinite linear;
        }

        @keyframes floatBg {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }

            50% {
                opacity: 0.3;
            }

            100% {
                transform: translateY(-1000px) rotate(720deg);
                opacity: 0;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.5);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
            border-radius: 10px;
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.4);
        }

        .btn-outline {
            border: 2px solid #f97316;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: rgba(249, 115, 22, 0.1);
            transform: translateY(-2px);
        }

        /* Sidebar Navigation */
        .nav-item {
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-item:hover {
            background: rgba(249, 115, 22, 0.1);
            transform: translateX(5px);
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.2) 0%, rgba(251, 146, 60, 0.1) 100%);
            border-left: 3px solid #f97316;
            color: #f97316;
        }

        /* Stat Card Icons */
        .stat-icon {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.2) 0%, rgba(251, 146, 60, 0.1) 100%);
        }

        /* Pulse Animation */
        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.2);
                opacity: 0.7;
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Chart Container */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        /* Badge Styles */
        .badge-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }

        .badge-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
        }

        .badge-danger {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        }

        .badge-info {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
        }
    </style>
</head>

<body class="antialiased">
    <!-- Animated Background Particles -->
    <div class="animated-bg">
        <?php for($i = 0; $i < 30; $i++): ?>
            <div class="particle" style="width: <?php echo e(rand(20, 150)); ?>px; height: <?php echo e(rand(20, 150)); ?>px; bottom: -<?php echo e(rand(50, 150)); ?>px; left: <?php echo e(rand(0, 100)); ?>%; animation-duration: <?php echo e(rand(15, 30)); ?>s; animation-delay: <?php echo e(rand(0, 10)); ?>s;">
    </div>
    <?php endfor; ?>
    </div>

    <!-- Dashboard Container -->
    <div class="min-h-screen">
        <!-- Top Navigation Bar -->
        <nav class="glass fixed top-0 left-0 right-0 z-50 shadow-2xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center space-x-3" data-aos="fade-right">
                        <div class="w-10 h-10 bg-gradient-to-br from-accent-500 to-accent-600 rounded-xl flex items-center justify-center transform rotate-45 shadow-lg">
                            <i class="fas fa-cross text-white text-xl transform -rotate-45"></i>
                        </div>
                        <div>
                            <span class="text-xl font-bold text-white tracking-tight">FOCUS <span class="text-accent-500">Kenya</span></span>
                            <span class="text-[10px] text-gray-400 block -mt-1">Student Portal</span>
                        </div>
                    </div>

                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="<?php echo e(route('student.dashboard')); ?>" class="text-accent-500 font-semibold relative">
                            Dashboard
                            <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-accent-500 rounded-full"></span>
                        </a>
                        <a href="<?php echo e(route('products.index')); ?>" class="text-gray-300 hover:text-white transition font-medium">Shop</a>
                        <a href="<?php echo e(route('student.orders')); ?>" class="text-gray-300 hover:text-white transition font-medium">Orders</a>
                        <a href="<?php echo e(route('student.profile')); ?>" class="text-gray-300 hover:text-white transition font-medium">Profile</a>
                    </div>

                    <!-- User Menu -->
                    <div class="flex items-center space-x-4" data-aos="fade-left">
                        <button class="relative p-2 rounded-full bg-white/5 hover:bg-white/10 transition">
                            <i class="fas fa-bell text-gray-300"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-accent-500 rounded-full pulse"></span>
                        </button>

                        <div class="flex items-center space-x-3 cursor-pointer group">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-accent-500 to-accent-600 flex items-center justify-center shadow-lg">
                                <span class="text-white text-sm font-bold"><?php echo e(substr(auth()->user()->first_name, 0, 1)); ?><?php echo e(substr(auth()->user()->last_name, 0, 1)); ?></span>
                            </div>
                            <div class="hidden sm:block">
                                <p class="text-white text-sm font-semibold group-hover:text-accent-500 transition"><?php echo e(auth()->user()->first_name); ?> <?php echo e(auth()->user()->last_name); ?></p>
                                <p class="text-gray-400 text-xs">Student</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="pt-20 pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Welcome Banner -->
                <div class="glass rounded-2xl p-8 mb-8 relative overflow-hidden group" data-aos="fade-up">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-accent-500/10 rounded-full filter blur-3xl group-hover:bg-accent-500/20 transition"></div>
                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center">
                        <div>
                            <div class="flex items-center space-x-2 mb-2">
                                <i class="fas fa-graduation-cap text-accent-500"></i>
                                <span class="text-gray-400 text-sm">Student Dashboard</span>
                            </div>
                            <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                                Welcome back, <span class="gradient-text"><?php echo e(auth()->user()->first_name); ?></span>! 👋
                            </h1>
                            <p class="text-gray-400">
                                <i class="fas fa-map-marker-alt text-accent-500 mr-1"></i>
                                <?php echo e(auth()->user()->campus ? auth()->user()->campus->name : 'No campus assigned'); ?> • Reg: <?php echo e(auth()->user()->registration_number); ?>

                            </p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <a href="<?php echo e(route('products.index')); ?>" class="btn-primary text-white px-6 py-3 rounded-xl font-semibold inline-flex items-center space-x-2 shadow-lg">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Start Shopping</span>
                                <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="glass-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="flex items-center justify-between mb-4">
                            <div class="stat-icon w-12 h-12 rounded-xl flex items-center justify-center">
                                <i class="fas fa-shopping-bag text-2xl text-accent-500"></i>
                            </div>
                            <span class="text-3xl font-bold text-white"><?php echo e($totalOrders ?? 0); ?></span>
                        </div>
                        <h3 class="text-gray-400 font-medium">Total Orders</h3>
                        <p class="text-gray-500 text-sm mt-1">All time purchases</p>
                    </div>

                    <div class="glass-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex items-center justify-between mb-4">
                            <div class="stat-icon w-12 h-12 rounded-xl flex items-center justify-center">
                                <i class="fas fa-chart-line text-2xl text-accent-500"></i>
                            </div>
                            <span class="text-3xl font-bold text-white">KES <?php echo e(number_format($totalSpent ?? 0, 0)); ?></span>
                        </div>
                        <h3 class="text-gray-400 font-medium">Total Spent</h3>
                        <p class="text-gray-500 text-sm mt-1">Lifetime value</p>
                    </div>

                    <div class="glass-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="flex items-center justify-between mb-4">
                            <div class="stat-icon w-12 h-12 rounded-xl flex items-center justify-center">
                                <i class="fas fa-clock text-2xl text-accent-500"></i>
                            </div>
                            <span class="text-3xl font-bold text-white"><?php echo e($pendingOrders ?? 0); ?></span>
                        </div>
                        <h3 class="text-gray-400 font-medium">Pending Orders</h3>
                        <p class="text-gray-500 text-sm mt-1">Awaiting processing</p>
                    </div>

                    <div class="glass-card rounded-2xl p-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="flex items-center justify-between mb-4">
                            <div class="stat-icon w-12 h-12 rounded-xl flex items-center justify-center">
                                <i class="fas fa-box-open text-2xl text-accent-500"></i>
                            </div>
                            <span class="text-3xl font-bold text-white"><?php echo e($readyForPickup ?? 0); ?></span>
                        </div>
                        <h3 class="text-gray-400 font-medium">Ready for Pickup</h3>
                        <p class="text-gray-500 text-sm mt-1">Available at campus</p>
                    </div>
                </div>

                <!-- Outstanding Balance Alert -->
                <?php if(($outstandingBalance ?? 0) > 0): ?>
                <div class="bg-gradient-to-r from-accent-500/10 to-accent-600/10 border-l-4 border-accent-500 rounded-xl p-6 mb-8 backdrop-blur-sm" data-aos="fade-up">
                    <div class="flex items-start md:items-center justify-between flex-col md:flex-row">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-exclamation-triangle text-accent-500 text-xl mt-1"></i>
                            <div>
                                <h4 class="font-bold text-white">Outstanding Balance</h4>
                                <p class="text-accent-400 text-lg font-bold">KES <?php echo e(number_format($outstandingBalance ?? 0, 2)); ?></p>
                                <p class="text-gray-400 text-sm mt-1">Complete your payments to receive items. 50% payment required for delivery!</p>
                            </div>
                        </div>
                        <a href="<?php echo e(route('student.orders')); ?>" class="mt-3 md:mt-0 btn-primary text-white px-6 py-2 rounded-lg transition">
                            Make Payment Now
                        </a>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column - Featured Products & Charts -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Featured Products -->
                        <div class="glass-card rounded-2xl p-6" data-aos="fade-up">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-xl font-bold text-white">
                                    <i class="fas fa-star text-accent-500 mr-2"></i>
                                    Featured Items
                                </h2>
                                <a href="<?php echo e(route('products.index')); ?>" class="text-accent-500 hover:text-accent-400 text-sm font-semibold transition">
                                    View All <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <?php $__currentLoopData = $featuredProducts ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="group bg-primary-800/50 rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 border border-gray-700">
                                    <div class="relative h-48 overflow-hidden">
                                        <?php if($product->image): ?>
                                        <img src="<?php echo e(Storage::url($product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                        <?php else: ?>
                                        <div class="w-full h-full bg-gradient-to-br from-primary-700 to-primary-900 flex items-center justify-center">
                                            <i class="fas fa-image text-4xl text-gray-500"></i>
                                        </div>
                                        <?php endif; ?>
                                        <div class="absolute top-2 left-2">
                                            <span class="px-2 py-1 bg-gradient-to-r from-accent-500 to-accent-600 text-white text-xs rounded-full font-semibold">
                                                <?php echo e($product->source === 'tatua' ? 'TATUA' : 'Bookstalls'); ?>

                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-4">
                                        <h3 class="font-bold text-white mb-1"><?php echo e($product->name); ?></h3>
                                        <p class="text-gray-400 text-sm mb-3"><?php echo e(substr($product->description ?? 'No description', 0, 60)); ?><?php echo e(strlen($product->description ?? '') > 60 ? '...' : ''); ?></p>
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <span class="text-2xl font-bold text-accent-500">KES <?php echo e(number_format($product->getPrice('student'), 2)); ?></span>
                                                <span class="text-xs text-gray-500 line-through ml-2">KES <?php echo e(number_format($product->getPrice('associate'), 2)); ?></span>
                                            </div>
                                            <form action="<?php echo e(route('student.cart.add')); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="w-10 h-10 rounded-full bg-gradient-to-r from-accent-500 to-accent-600 text-white flex items-center justify-center hover:scale-110 transition shadow-lg">
                                                    <i class="fas fa-cart-plus"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        <!-- Spending Chart -->
                        <div class="glass-card rounded-2xl p-6" data-aos="fade-up">
                            <h2 class="text-xl font-bold text-white mb-4">
                                <i class="fas fa-chart-line text-accent-500 mr-2"></i>
                                Spending Overview
                            </h2>
                            <div class="chart-container">
                                <canvas id="spendingChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Cart & Payment Tracker -->
                    <div class="space-y-8">
                        <!-- Cart Summary -->
                        <div class="glass-card rounded-2xl p-6 sticky top-24" data-aos="fade-left">
                            <h2 class="text-xl font-bold text-white mb-4">
                                <i class="fas fa-shopping-cart text-accent-500 mr-2"></i>
                                Your Cart
                            </h2>
                            <?php $cart = session()->get('cart', []); ?>
                            <?php if(count($cart) > 0): ?>
                            <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                                <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex justify-between items-center py-2 border-b border-gray-700">
                                    <div>
                                        <p class="font-medium text-white text-sm"><?php echo e($item['name']); ?></p>
                                        <p class="text-gray-500 text-xs">Qty: <?php echo e($item['quantity']); ?></p>
                                    </div>
                                    <p class="font-semibold text-accent-500">KES <?php echo e(number_format($item['price'] * $item['quantity'], 2)); ?></p>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <div class="border-t border-gray-700 pt-4 mb-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">Subtotal</span>
                                    <span class="font-bold text-white">KES <?php echo e(number_format($cartTotal ?? 0, 2)); ?></span>
                                </div>
                                <div class="flex justify-between items-center mt-2">
                                    <span class="text-gray-400">Student Discount (10%)</span>
                                    <span class="text-accent-500">- KES <?php echo e(number_format(($cartTotal ?? 0) * 0.1, 2)); ?></span>
                                </div>
                                <div class="flex justify-between items-center mt-2 pt-2 border-t border-gray-700">
                                    <span class="font-bold text-white">Total</span>
                                    <span class="font-bold text-accent-500 text-xl">KES <?php echo e(number_format(($cartTotal ?? 0) * 0.9, 2)); ?></span>
                                </div>
                            </div>
                            <a href="<?php echo e(route('student.checkout')); ?>" class="btn-primary text-white w-full py-3 rounded-xl font-semibold text-center inline-block">
                                Proceed to Checkout
                            </a>
                            <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-shopping-cart text-5xl text-gray-600 mb-3"></i>
                                <p class="text-gray-400">Your cart is empty</p>
                                <a href="<?php echo e(route('products.index')); ?>" class="mt-4 inline-block text-accent-500 hover:text-accent-400 text-sm font-semibold transition">
                                    Start Shopping <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Lipa Mdogo Mdogo Tracker -->
                        <?php if(isset($pendingPayments) && $pendingPayments->count() > 0): ?>
                        <div class="glass-card rounded-2xl p-6" data-aos="fade-left" data-aos-delay="100">
                            <h2 class="text-xl font-bold text-white mb-4">
                                <i class="fas fa-hand-holding-usd text-accent-500 mr-2"></i>
                                Lipa Mdogo Mdogo
                            </h2>
                            <div class="space-y-4">
                                <?php $__currentLoopData = $pendingPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $percentage = ($order->paid_amount / $order->total_amount) * 100; ?>
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span class="text-gray-300">Order #<?php echo e($order->order_number); ?></span>
                                        <span class="text-accent-500 font-semibold"><?php echo e(number_format($percentage, 0)); ?>%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-2 overflow-hidden">
                                        <div class="bg-gradient-to-r from-accent-500 to-accent-600 h-full rounded-full transition-all" style="width: <?php echo e($percentage); ?>%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs mt-1">
                                        <span class="text-gray-500">Paid: KES <?php echo e(number_format($order->paid_amount, 2)); ?></span>
                                        <span class="text-gray-500">Due: KES <?php echo e(number_format($order->total_amount - $order->paid_amount, 2)); ?></span>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <a href="<?php echo e(route('student.orders')); ?>" class="mt-4 text-center text-accent-500 hover:text-accent-400 text-sm font-semibold inline-block w-full transition">
                                View All Payments <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        <?php endif; ?>

                        <!-- Quick Tips Card -->
                        <div class="glass rounded-2xl p-6 text-center border border-accent-500/30" data-aos="fade-left" data-aos-delay="200">
                            <div class="w-16 h-16 bg-accent-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-lightbulb text-accent-500 text-3xl"></i>
                            </div>
                            <h3 class="text-white font-bold mb-2">Did You Know?</h3>
                            <p class="text-gray-400 text-sm">
                                Students get exclusive discounts and flexible payment options through our Lipa Mdogo Mdogo program!
                            </p>
                            <div class="mt-4 pt-4 border-t border-gray-700">
                                <p class="text-accent-400 text-xs">
                                    <i class="fas fa-check-circle mr-1"></i> Pay 50% to receive items
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders Table -->
                <div class="glass-card rounded-2xl p-6 mt-8" data-aos="fade-up">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-white">
                            <i class="fas fa-history text-accent-500 mr-2"></i>
                            Recent Orders
                        </h2>
                        <a href="<?php echo e(route('student.orders')); ?>" class="text-accent-500 hover:text-accent-400 text-sm font-semibold transition">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>

                    <?php if(isset($recentOrders) && $recentOrders->count() > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b border-gray-700">
                                <tr class="text-left">
                                    <th class="pb-3 text-gray-400 font-semibold text-sm">Order #</th>
                                    <th class="pb-3 text-gray-400 font-semibold text-sm">Date</th>
                                    <th class="pb-3 text-gray-400 font-semibold text-sm">Items</th>
                                    <th class="pb-3 text-gray-400 font-semibold text-sm">Total</th>
                                    <th class="pb-3 text-gray-400 font-semibold text-sm">Status</th>
                                    <th class="pb-3 text-gray-400 font-semibold text-sm">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-b border-gray-700/50 hover:bg-white/5 transition">
                                    <td class="py-3 text-white font-medium">#<?php echo e($order->order_number); ?></td>
                                    <td class="py-3 text-gray-400 text-sm"><?php echo e($order->created_at->format('M d, Y')); ?></td>
                                    <td class="py-3 text-gray-400 text-sm"><?php echo e($order->items->count()); ?></td>
                                    <td class="py-3 text-white font-semibold">KES <?php echo e(number_format($order->total_amount, 2)); ?></td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 text-xs rounded-full font-semibold
                                            <?php if($order->order_status == 'delivered'): ?> bg-green-500/20 text-green-400
                                            <?php elseif($order->order_status == 'cancelled'): ?> bg-red-500/20 text-red-400
                                            <?php elseif($order->order_status == 'ready_for_pickup'): ?> bg-blue-500/20 text-blue-400
                                            <?php else: ?> bg-yellow-500/20 text-yellow-400 <?php endif; ?>">
                                            <?php echo e(ucfirst(str_replace('_', ' ', $order->order_status))); ?>

                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <a href="<?php echo e(route('student.orders.show', $order->id)); ?>" class="text-accent-500 hover:text-accent-400 transition">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-shopping-bag text-5xl text-gray-600 mb-3"></i>
                        <p class="text-gray-400">No orders yet</p>
                        <a href="<?php echo e(route('products.index')); ?>" class="mt-3 inline-block text-accent-500 hover:text-accent-400 text-sm font-semibold transition">
                            Start Shopping <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Initialize Chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('spendingChart');
            if (ctx) {
                const monthsData = <?php echo json_encode($months ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']); ?>;
                const spendingData = <?php echo json_encode($monthlySpending ?? [0, 0, 0, 0, 0, 0]); ?>;

                new Chart(ctx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: monthsData,
                        datasets: [{
                            label: 'Monthly Spending (KES)',
                            data: spendingData,
                            borderColor: '#f97316',
                            backgroundColor: 'rgba(249, 115, 22, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#f97316',
                            pointBorderColor: '#0f172a',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#9ca3af'
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'KES ' + context.raw.toLocaleString();
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(75, 85, 99, 0.3)'
                                },
                                ticks: {
                                    color: '#9ca3af',
                                    callback: function(value) {
                                        return 'KES ' + value.toLocaleString();
                                    }
                                }
                            },
                            x: {
                                grid: {
                                    color: 'rgba(75, 85, 99, 0.3)'
                                },
                                ticks: {
                                    color: '#9ca3af'
                                }
                            }
                        }
                    }
                });
            }
        });

        // Generate random particles
        const particles = document.querySelectorAll('.particle');
        particles.forEach((particle, index) => {
            particle.style.animationDelay = index * 0.5 + 's';
        });
    </script>
</body>

</html><?php /**PATH C:\Users\MERCY\focus_ke\resources\views/student/dashboard.blade.php ENDPATH**/ ?>