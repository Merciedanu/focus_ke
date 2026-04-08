<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FOCUS Kenya | My Orders</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,100;14..32,200;14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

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
                        'slide-up': 'slideUp 0.5s ease-out',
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

        /* Status Badges */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-delivered {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .status-processing {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .status-approved {
            background: rgba(139, 92, 246, 0.2);
            color: #a78bfa;
            border: 1px solid rgba(139, 92, 246, 0.3);
        }

        .status-ready {
            background: rgba(249, 115, 22, 0.2);
            color: #fb923c;
            border: 1px solid rgba(249, 115, 22, 0.3);
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        /* Payment Badges */
        .payment-paid {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }

        .payment-partial {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }

        .payment-unpaid {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }
    </style>
</head>

<body class="antialiased">
    <!-- Animated Background Particles -->
    <div class="animated-bg">
        <?php for ($i = 0; $i < 30; $i++): ?>
            <div class="particle" style="width: <?php echo rand(20, 150); ?>px; height: <?php echo rand(20, 150); ?>px; bottom: -<?php echo rand(50, 150); ?>px; left: <?php echo rand(0, 100); ?>%; animation-duration: <?php echo rand(15, 30); ?>s; animation-delay: <?php echo rand(0, 10); ?>s;"></div>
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
                        <a href="{{ route('student.dashboard') }}" class="text-gray-300 hover:text-white transition font-medium">Dashboard</a>
                        <a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white transition font-medium">Shop</a>
                        <a href="{{ route('student.orders') }}" class="text-accent-500 font-semibold relative">
                            Orders
                            <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-accent-500 rounded-full"></span>
                        </a>
                        <a href="{{ route('student.profile') }}" class="text-gray-300 hover:text-white transition font-medium">Profile</a>
                    </div>

                    <!-- User Menu -->
                    <div class="flex items-center space-x-4" data-aos="fade-left">
                        <button class="relative p-2 rounded-full bg-white/5 hover:bg-white/10 transition">
                            <i class="fas fa-bell text-gray-300"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-accent-500 rounded-full animate-pulse"></span>
                        </button>

                        <div class="flex items-center space-x-3 cursor-pointer group">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-accent-500 to-accent-600 flex items-center justify-center shadow-lg">
                                <span class="text-white text-sm font-bold">{{ substr(auth()->user()->first_name, 0, 1) }}{{ substr(auth()->user()->last_name, 0, 1) }}</span>
                            </div>
                            <div class="hidden sm:block">
                                <p class="text-white text-sm font-semibold group-hover:text-accent-500 transition">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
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
                <!-- Page Header -->
                <div class="glass rounded-2xl p-8 mb-8 relative overflow-hidden" data-aos="fade-up">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-accent-500/10 rounded-full filter blur-3xl"></div>
                    <div class="relative z-10">
                        <div class="flex items-center space-x-2 mb-2">
                            <i class="fas fa-receipt text-accent-500"></i>
                            <span class="text-gray-400 text-sm">Order Management</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                            My <span class="gradient-text">Orders</span>
                        </h1>
                        <p class="text-gray-400">Track and manage all your purchases</p>
                    </div>
                </div>

                <!-- Filter Tabs -->
                <div class="flex flex-wrap gap-3 mb-8" data-aos="fade-up">
                    <a href="{{ route('student.orders') }}" class="px-5 py-2 rounded-xl {{ !request('status') ? 'btn-primary text-white' : 'glass text-gray-300 hover:text-white' }} transition font-medium">
                        All Orders
                    </a>
                    <a href="{{ route('student.orders', ['status' => 'pending']) }}" class="px-5 py-2 rounded-xl {{ request('status') == 'pending' ? 'btn-primary text-white' : 'glass text-gray-300 hover:text-white' }} transition font-medium">
                        <i class="fas fa-clock mr-1"></i> Pending
                    </a>
                    <a href="{{ route('student.orders', ['status' => 'approved']) }}" class="px-5 py-2 rounded-xl {{ request('status') == 'approved' ? 'btn-primary text-white' : 'glass text-gray-300 hover:text-white' }} transition font-medium">
                        <i class="fas fa-check-circle mr-1"></i> Approved
                    </a>
                    <a href="{{ route('student.orders', ['status' => 'processing']) }}" class="px-5 py-2 rounded-xl {{ request('status') == 'processing' ? 'btn-primary text-white' : 'glass text-gray-300 hover:text-white' }} transition font-medium">
                        <i class="fas fa-spinner mr-1"></i> Processing
                    </a>
                    <a href="{{ route('student.orders', ['status' => 'ready_for_pickup']) }}" class="px-5 py-2 rounded-xl {{ request('status') == 'ready_for_pickup' ? 'btn-primary text-white' : 'glass text-gray-300 hover:text-white' }} transition font-medium">
                        <i class="fas fa-box-open mr-1"></i> Ready for Pickup
                    </a>
                    <a href="{{ route('student.orders', ['status' => 'delivered']) }}" class="px-5 py-2 rounded-xl {{ request('status') == 'delivered' ? 'btn-primary text-white' : 'glass text-gray-300 hover:text-white' }} transition font-medium">
                        <i class="fas fa-truck mr-1"></i> Delivered
                    </a>
                    <a href="{{ route('student.orders', ['status' => 'cancelled']) }}" class="px-5 py-2 rounded-xl {{ request('status') == 'cancelled' ? 'btn-primary text-white' : 'glass text-gray-300 hover:text-white' }} transition font-medium">
                        <i class="fas fa-times-circle mr-1"></i> Cancelled
                    </a>
                </div>

                <!-- Orders List -->
                @if($orders->count() > 0)
                <div class="space-y-6">
                    @foreach($orders as $order)
                    <div class="glass-card rounded-2xl overflow-hidden transition-all duration-300" data-aos="fade-up">
                        <!-- Order Header -->
                        <div class="p-6 border-b border-gray-700/50 bg-primary-800/30">
                            <div class="flex flex-wrap justify-between items-start gap-4">
                                <div>
                                    <div class="flex items-center gap-3 mb-2">
                                        <i class="fas fa-receipt text-accent-500"></i>
                                        <h3 class="text-lg font-bold text-white">Order #{{ $order->order_number }}</h3>
                                        <span class="status-badge status-{{ $order->order_status == 'ready_for_pickup' ? 'ready' : ($order->order_status == 'delivered' ? 'delivered' : ($order->order_status == 'cancelled' ? 'cancelled' : ($order->order_status == 'approved' ? 'approved' : ($order->order_status == 'processing' ? 'processing' : 'pending')))) }}">
                                            <i class="fas {{ $order->order_status == 'delivered' ? 'fa-check-circle' : ($order->order_status == 'pending' ? 'fa-clock' : ($order->order_status == 'ready_for_pickup' ? 'fa-box-open' : 'fa-spinner')) }} mr-1"></i>
                                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                        </span>
                                    </div>
                                    <p class="text-gray-400 text-sm">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        Placed on {{ $order->created_at->format('F d, Y h:i A') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-accent-500">KES {{ number_format($order->total_amount, 2) }}</p>
                                    <p class="text-sm text-gray-400 mt-1">
                                        <i class="fas fa-credit-card mr-1"></i>
                                        Paid: KES {{ number_format($order->paid_amount, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="p-6">
                            <h4 class="text-sm font-semibold text-gray-400 mb-3">
                                <i class="fas fa-boxes mr-2"></i> Order Items
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach($order->items as $item)
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-primary-900/30 border border-gray-700/30">
                                    <div class="w-10 h-10 rounded-lg bg-primary-800 flex items-center justify-center">
                                        <i class="fas fa-{{ $item->product->source == 'tatua' ? 'tshirt' : 'book' }} text-accent-500"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-white text-sm font-medium">{{ $item->product->name }}</p>
                                        <p class="text-gray-500 text-xs">Qty: {{ $item->quantity }} × KES {{ number_format($item->price_at_time, 2) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-accent-500 font-semibold text-sm">KES {{ number_format($item->quantity * $item->price_at_time, 2) }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Payment Progress (for pending payments) -->
                        @if($order->order_status != 'delivered' && $order->order_status != 'cancelled')
                        @php $percentage = $order->total_amount > 0 ? ($order->paid_amount / $order->total_amount) * 100 : 0; @endphp
                        <div class="px-6 pb-4">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-400">Payment Progress</span>
                                <span class="text-accent-500 font-semibold">{{ number_format($percentage, 0) }}% Paid</span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-2 overflow-hidden">
                                <div class="bg-gradient-to-r from-accent-500 to-accent-600 h-full rounded-full transition-all" style="width: {{ $percentage }}%"></div>
                            </div>
                            @if($percentage < 50)
                                <p class="text-xs text-yellow-500 mt-2">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Need 50% payment to receive items. Balance: KES {{ number_format($order->total_amount - $order->paid_amount, 2) }}
                                </p>
                                @endif
                        </div>
                        @endif

                        <!-- Order Footer -->
                        <div class="px-6 pb-6 pt-2 border-t border-gray-700/50 flex flex-wrap justify-between items-center gap-4">
                            <div class="flex gap-3">
                                <a href="{{ route('student.orders.show', $order->id) }}" class="btn-outline text-accent-500 px-5 py-2 rounded-xl font-medium text-sm hover:bg-accent-500/10 transition">
                                    <i class="fas fa-eye mr-2"></i> View Details
                                </a>
                                @if($order->order_status == 'ready_for_pickup')
                                <button class="bg-green-600/20 text-green-400 px-5 py-2 rounded-xl font-medium text-sm border border-green-500/30">
                                    <i class="fas fa-check-circle mr-2"></i> Ready for Pickup
                                </button>
                                @endif
                            </div>
                            @if($order->total_amount - $order->paid_amount > 0 && $order->order_status != 'cancelled')
                            <a href="#" class="btn-primary text-white px-6 py-2 rounded-xl font-medium text-sm">
                                <i class="fas fa-credit-card mr-2"></i> Make Payment
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>

                @else
                <!-- Empty State -->
                <div class="glass-card rounded-3xl p-12 text-center" data-aos="fade-up">
                    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-accent-500/10 flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-5xl text-accent-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">No Orders Yet</h3>
                    <p class="text-gray-400 mb-6">You haven't placed any orders yet. Start shopping to see your orders here!</p>
                    <a href="{{ route('products.index') }}" class="btn-primary text-white px-8 py-3 rounded-xl font-semibold inline-flex items-center gap-2">
                        <i class="fas fa-shopping-cart"></i>
                        Start Shopping
                        <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="w-full py-8 px-6 mt-auto flex flex-col md:flex-row justify-between items-center max-w-7xl mx-auto border-t border-gray-800 bg-primary-900/30">
        <div class="mb-4 md:mb-0">
            <span class="text-gray-500 text-sm">FOCUS Kenya © {{ date('Y') }}. Reaching Students, Changing Nations.</span>
        </div>
        <div class="flex gap-8">
            <a class="text-gray-500 text-sm hover:text-accent-500 transition-colors" href="#">Privacy Policy</a>
            <a class="text-gray-500 text-sm hover:text-accent-500 transition-colors" href="#">Terms of Service</a>
            <a class="text-gray-500 text-sm hover:text-accent-500 transition-colors" href="#">Support</a>
        </div>
    </footer>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Generate random particles
        const particles = document.querySelectorAll('.particle');
        particles.forEach((particle, index) => {
            particle.style.animationDelay = index * 0.5 + 's';
        });
    </script>
</body>

</html>