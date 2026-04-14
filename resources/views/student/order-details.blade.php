<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FOCUS Kenya | Order Details</title>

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
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            background-attachment: fixed;
            overflow-x: hidden;
        }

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

        .gradient-text {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 50%, #fed7aa 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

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
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        <?php for ($i = 0; $i < 30; $i++): ?>
            <div class="particle" style="width: <?php echo rand(20, 150); ?>px; height: <?php echo rand(20, 150); ?>px; bottom: -<?php echo rand(50, 150); ?>px; left: <?php echo rand(0, 100); ?>%; animation-duration: <?php echo rand(15, 30); ?>s; animation-delay: <?php echo rand(0, 10); ?>s;"></div>
        <?php endfor; ?>
    </div>

    <!-- Navigation -->
    <nav class="glass fixed top-0 left-0 right-0 z-50 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-accent-500 to-accent-600 rounded-xl flex items-center justify-center transform rotate-45 shadow-lg">
                        <i class="fas fa-cross text-white text-xl transform -rotate-45"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold text-white tracking-tight">FOCUS <span class="text-accent-500">Kenya</span></span>
                        <span class="text-[10px] text-gray-400 block -mt-1">Student Portal</span>
                    </div>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('student.dashboard') }}" class="text-gray-300 hover:text-white transition font-medium">Dashboard</a>
                    <a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white transition font-medium">Shop</a>
                    <a href="{{ route('student.orders') }}" class="text-accent-500 font-semibold relative">
                        Orders
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-accent-500 rounded-full"></span>
                    </a>
                    <a href="{{ route('student.profile') }}" class="text-gray-300 hover:text-white transition font-medium">Profile</a>
                </div>

                <div class="flex items-center space-x-4">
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
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8" data-aos="fade-up">
                <div class="flex items-center gap-4 mb-4">
                    <a href="{{ route('student.orders') }}" class="text-accent-500 hover:text-accent-400 transition">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Orders
                    </a>
                </div>
                <div class="flex flex-wrap justify-between items-start gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Order <span class="gradient-text">Details</span></h1>
                        <p class="text-gray-400">Order #{{ $order->order_number }}</p>
                    </div>
                    <span class="status-badge status-{{ $order->order_status == 'ready_for_pickup' ? 'ready' : ($order->order_status == 'delivered' ? 'delivered' : ($order->order_status == 'cancelled' ? 'cancelled' : ($order->order_status == 'approved' ? 'approved' : ($order->order_status == 'processing' ? 'processing' : 'pending')))) }}">
                        <i class="fas {{ $order->order_status == 'delivered' ? 'fa-check-circle' : ($order->order_status == 'pending' ? 'fa-clock' : ($order->order_status == 'ready_for_pickup' ? 'fa-box-open' : 'fa-spinner')) }} mr-1"></i>
                        {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Order Items - Left Column -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Order Items Card -->
                    <div class="glass-card rounded-2xl p-6" data-aos="fade-right">
                        <h2 class="text-xl font-bold text-white mb-4">
                            <i class="fas fa-boxes text-accent-500 mr-2"></i>
                            Order Items
                        </h2>
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                            <div class="flex justify-between items-center pb-4 border-b border-gray-700 last:border-0">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-primary-800 flex items-center justify-center">
                                        <i class="fas fa-{{ $item->product->source == 'tatua' ? 'tshirt' : 'book' }} text-accent-500 text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">{{ $item->product->name }}</p>
                                        <p class="text-gray-400 text-sm">Qty: {{ $item->quantity }} × KES {{ number_format($item->price_at_time, 2) }}</p>
                                    </div>
                                </div>
                                <p class="text-accent-500 font-bold">KES {{ number_format($item->quantity * $item->price_at_time, 2) }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Payment History -->
                    @if($order->payments->count() > 0)
                    <div class="glass-card rounded-2xl p-6" data-aos="fade-right" data-aos-delay="100">
                        <h2 class="text-xl font-bold text-white mb-4">
                            <i class="fas fa-credit-card text-accent-500 mr-2"></i>
                            Payment History
                        </h2>
                        <div class="space-y-3">
                            @foreach($order->payments as $payment)
                            <div class="flex justify-between items-center pb-3 border-b border-gray-700 last:border-0">
                                <div>
                                    <p class="text-white font-medium">Payment #{{ $payment->payment_number }}</p>
                                    <p class="text-gray-400 text-sm">{{ $payment->created_at->format('M d, Y h:i A') }}</p>
                                    <p class="text-xs text-gray-500">{{ ucfirst($payment->payment_method) }}</p>
                                </div>
                                <p class="text-green-400 font-bold">+ KES {{ number_format($payment->amount, 2) }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @if($order->payment_status != 'fully_paid')
                <div class="mt-4 flex gap-3">
                    <button onclick="showMpesaModal({{ $order->id }}, {{ $order->total_amount - $order->paid_amount }})"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-mobile-alt mr-2"></i>Pay with M-PESA
                    </button>

                    <button onclick="showCashPaymentForm({{ $order->id }})"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-money-bill mr-2"></i>Pay with Cash
                    </button>
                </div>
                @endif

                @include('student.partials.mpesa-modal')

                <!-- Order Summary - Right Column -->
                <div class="space-y-6">
                    <!-- Order Summary Card -->
                    <div class="glass-card rounded-2xl p-6 sticky top-24" data-aos="fade-left">
                        <h2 class="text-xl font-bold text-white mb-4">
                            <i class="fas fa-receipt text-accent-500 mr-2"></i>
                            Order Summary
                        </h2>

                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Order Date</span>
                                <span class="text-white">{{ $order->created_at->format('F d, Y h:i A') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Total Items</span>
                                <span class="text-white">{{ $order->items->sum('quantity') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Subtotal</span>
                                <span class="text-white">KES {{ number_format($order->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Student Discount</span>
                                <span class="text-green-400">- KES {{ number_format($order->total_amount * 0.1, 2) }}</span>
                            </div>
                            <div class="border-t border-gray-700 pt-3 mt-3">
                                <div class="flex justify-between">
                                    <span class="text-white font-bold">Total Amount</span>
                                    <span class="text-accent-500 font-bold text-xl">KES {{ number_format($order->total_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Progress -->
                        @php $percentage = $order->total_amount > 0 ? ($order->paid_amount / $order->total_amount) * 100 : 0; @endphp
                        <div class="mt-6 pt-4 border-t border-gray-700">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-400">Payment Progress</span>
                                <span class="text-accent-500 font-semibold">{{ number_format($percentage, 0) }}% Paid</span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-2 overflow-hidden">
                                <div class="bg-gradient-to-r from-accent-500 to-accent-600 h-full rounded-full transition-all" style="width: {{ $percentage }}%"></div>
                            </div>
                            <div class="flex justify-between mt-3">
                                <span class="text-gray-400">Paid</span>
                                <span class="text-green-400">KES {{ number_format($order->paid_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Balance</span>
                                <span class="text-accent-500 font-semibold">KES {{ number_format($order->total_amount - $order->paid_amount, 2) }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-6 space-y-3">
                            @if($order->total_amount - $order->paid_amount > 0 && $order->order_status != 'cancelled')
                            <a href="#" class="w-full btn-primary text-white py-3 rounded-xl font-semibold text-center inline-block">
                                <i class="fas fa-credit-card mr-2"></i> Make Payment
                            </a>
                            @endif

                            @if($order->order_status == 'ready_for_pickup')
                            <button class="w-full bg-green-600/20 text-green-400 py-3 rounded-xl font-semibold border border-green-500/30">
                                <i class="fas fa-check-circle mr-2"></i> Ready for Pickup
                            </button>
                            @endif

                            <a href="{{ route('products.index') }}" class="w-full btn-outline text-accent-500 py-3 rounded-xl font-semibold text-center inline-block">
                                <i class="fas fa-shopping-cart mr-2"></i> Continue Shopping
                            </a>
                        </div>
                    </div>

                    <!-- Support Card -->
                    <div class="glass rounded-2xl p-6 text-center border border-accent-500/30" data-aos="fade-left" data-aos-delay="100">
                        <i class="fas fa-headset text-accent-500 text-3xl mb-3"></i>
                        <h3 class="text-white font-bold mb-2">Need Help?</h3>
                        <p class="text-gray-400 text-sm mb-3">Contact our support team for assistance</p>
                        <a href="#" class="text-accent-500 hover:text-accent-400 text-sm font-semibold">
                            Contact Support <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Generate particles
        const particles = document.querySelectorAll('.particle');
        particles.forEach((particle, index) => {
            particle.style.animationDelay = index * 0.5 + 's';
        });
    </script>

</body>

</html>