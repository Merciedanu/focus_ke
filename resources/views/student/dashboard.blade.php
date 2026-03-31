<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Dashboard - FOCUS Kenya</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f3f4f6;
        }

        .dashboard-header {
            background: linear-gradient(135deg, #0b2c5b 0%, #1e3a6f 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            border-color: #f97316;
        }

        .btn-primary {
            background: #f97316;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background: #ea5a0c;
            transform: scale(1.05);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #f97316;
            color: #f97316;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: #f97316;
            color: white;
        }

        .welcome-card {
            background: linear-gradient(135deg, #f97316 0%, #ffb347 100%);
            border-radius: 20px;
            padding: 30px;
            color: white;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-up {
            animation: slideUp 0.6s ease-out forwards;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-bold">
                        FK
                    </div>
                    <div>
                        <span class="text-xl font-bold text-primary">FOCUS Kenya</span>
                        <p class="text-xs text-gray-500">Student Dashboard</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="/cart" class="relative text-gray-600 hover:text-accent transition">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-accent text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                    </a>
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-accent transition">
                            <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                            <span>{{ $user->full_name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 hidden group-hover:block">
                            <a href="/student/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                            <a href="/student/orders" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Orders</a>
                            <hr class="my-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="dashboard-header">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Welcome back, {{ $user->first_name }}!</h1>
                    <p class="text-white/80">Your student dashboard - manage your orders and payments</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center">
                    <p class="text-xs text-white/80">Registration Number</p>
                    <p class="text-lg font-bold">{{ $user->registration_number }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="stat-card animate-slide-up">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Orders</p>
                        <p class="text-2xl font-bold text-primary">0</p>
                    </div>
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-primary text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card animate-slide-up" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Pending Payment</p>
                        <p class="text-2xl font-bold text-primary">KES 0</p>
                    </div>
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-credit-card text-primary text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card animate-slide-up" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Items in Cart</p>
                        <p class="text-2xl font-bold text-primary">0</p>
                    </div>
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-cart-shopping text-primary text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card animate-slide-up" style="animation-delay: 0.3s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Campus</p>
                        <p class="text-lg font-bold text-primary truncate">{{ $user->campus->name ?? 'Not Assigned' }}</p>
                    </div>
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                        <i class="fas fa-university text-primary text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Welcome Card -->
        <div class="welcome-card mb-8 animate-slide-up" style="animation-delay: 0.4s">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold mb-2">Lipa Mdogo Mdogo</h2>
                    <p class="text-white/90 mb-4">Pay in installments - 50% rule with STEM/CMF approval</p>
                    <a href="/products" class="bg-white text-accent px-6 py-2 rounded-xl font-semibold hover:shadow-lg transition inline-flex items-center gap-2">
                        Start Shopping <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="mt-4 md:mt-0">
                    <i class="fas fa-hand-holding-heart text-6xl text-white/30"></i>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition cursor-pointer animate-slide-up" style="animation-delay: 0.5s" onclick="window.location.href='/products/tatua'">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-tshirt text-orange-500 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">TATUA Store</h3>
                        <p class="text-sm text-gray-500">Browse merchandise</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition cursor-pointer animate-slide-up" style="animation-delay: 0.6s" onclick="window.location.href='/products/bookstalls'">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-book text-green-500 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Bookstalls</h3>
                        <p class="text-sm text-gray-500">Browse books & Bibles</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition cursor-pointer animate-slide-up" style="animation-delay: 0.7s" onclick="window.location.href='/student/orders'">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-box-open text-blue-500 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">My Orders</h3>
                        <p class="text-sm text-gray-500">Track your orders</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- How It Works -->
        <div class="bg-white rounded-xl p-6 shadow-sm animate-slide-up" style="animation-delay: 0.8s">
            <h3 class="text-xl font-bold text-primary mb-4">How Lipa Mdogo Mdogo Works</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="text-center p-4">
                    <div class="w-12 h-12 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-shopping-cart text-accent text-xl"></i>
                    </div>
                    <p class="font-semibold text-gray-800">1. Shop</p>
                    <p class="text-xs text-gray-500">Add items to cart</p>
                </div>
                <div class="text-center p-4">
                    <div class="w-12 h-12 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-credit-card text-accent text-xl"></i>
                    </div>
                    <p class="font-semibold text-gray-800">2. Pay Partial</p>
                    <p class="text-xs text-gray-500">Pay any amount anytime</p>
                </div>
                <div class="text-center p-4">
                    <div class="w-12 h-12 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-check-circle text-accent text-xl"></i>
                    </div>
                    <p class="font-semibold text-gray-800">3. 50% Rule</p>
                    <p class="text-xs text-gray-500">STEM/CMF approves at 50%</p>
                </div>
                <div class="text-center p-4">
                    <div class="w-12 h-12 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-truck text-accent text-xl"></i>
                    </div>
                    <p class="font-semibold text-gray-800">4. Pickup</p>
                    <p class="text-xs text-gray-500">Collect your items</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Animate counters when they come into view
        const counters = document.querySelectorAll('.stat-card .text-2xl');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.innerText);
                    let current = 0;
                    const increment = target / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            counter.innerText = target.toLocaleString();
                            clearInterval(timer);
                        } else {
                            counter.innerText = Math.floor(current).toLocaleString();
                        }
                    }, 20);
                    observer.unobserve(counter);
                }
            });
        });

        counters.forEach(counter => observer.observe(counter));
    </script>
</body>

</html>