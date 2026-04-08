<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FOCUS Kenya | Shop</title>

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

        .btn-primary {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.4);
        }

        .toast-success {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            z-index: 1000;
            animation: slideInRight 0.3s ease-out;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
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
                    <a href="{{ route('products.index') }}" class="text-accent-500 font-semibold relative">
                        Shop
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-accent-500 rounded-full"></span>
                    </a>
                    <a href="{{ route('student.orders') }}" class="text-gray-300 hover:text-white transition font-medium">Orders</a>
                    <a href="{{ route('student.profile') }}" class="text-gray-300 hover:text-white transition font-medium">Profile</a>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('student.checkout') }}" class="relative p-2 rounded-full bg-white/5 hover:bg-white/10 transition">
                        <i class="fas fa-shopping-cart text-gray-300"></i>
                        <?php $cartCount = count(session()->get('cart', [])); ?>
                        @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-accent-500 rounded-full text-white text-xs flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>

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
                <div class="relative z-10">
                    <div class="flex items-center space-x-2 mb-2">
                        <i class="fas fa-store text-accent-500"></i>
                        <span class="text-gray-400 text-sm">Student Store</span>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                        Shop <span class="gradient-text">Products</span>
                    </h1>
                    <p class="text-gray-400">Discover quality Christian literature and branded merchandise</p>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="glass-card rounded-2xl p-4 mb-8" data-aos="fade-up">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ !request('source') ? 'btn-primary text-white' : 'text-gray-300 hover:text-white' }}">
                            All Products
                        </a>
                        <a href="{{ route('products.index', ['source' => 'tatua']) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ request('source') == 'tatua' ? 'btn-primary text-white' : 'text-gray-300 hover:text-white' }}">
                            <i class="fas fa-tshirt mr-1"></i> TATUA
                        </a>
                        <a href="{{ route('products.index', ['source' => 'bookstalls']) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ request('source') == 'bookstalls' ? 'btn-primary text-white' : 'text-gray-300 hover:text-white' }}">
                            <i class="fas fa-book mr-1"></i> Bookstalls
                        </a>
                    </div>

                    <div class="flex items-center gap-3">
                        <label class="text-gray-400 text-sm">Sort by:</label>
                        <select id="sort" class="bg-primary-800 border border-gray-700 rounded-xl px-3 py-2 text-white text-sm focus:outline-none focus:border-accent-500">
                            <option value="newest">Newest First</option>
                            <option value="price_low">Price: Low to High</option>
                            <option value="price_high">Price: High to Low</option>
                            <option value="name_asc">Name: A to Z</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                <div class="glass-card rounded-2xl overflow-hidden group transition-all duration-300" data-aos="fade-up">
                    <!-- Product Image -->
                    <div class="relative h-56 overflow-hidden">
                        @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                        <div class="w-full h-full bg-gradient-to-br from-primary-700 to-primary-900 flex items-center justify-center">
                            <i class="fas fa-image text-5xl text-gray-500"></i>
                        </div>
                        @endif
                        <div class="absolute top-3 left-3">
                            <span class="px-2 py-1 bg-gradient-to-r from-accent-500 to-accent-600 text-white text-xs rounded-full font-semibold">
                                {{ $product->source === 'tatua' ? 'TATUA' : 'Bookstalls' }}
                            </span>
                        </div>
                        @if($product->stock && $product->stock->quantity <= $product->low_stock_threshold && $product->stock->quantity > 0)
                            <div class="absolute top-3 right-3">
                                <span class="px-2 py-1 bg-yellow-500 text-white text-xs rounded-full font-semibold animate-pulse">
                                    Low Stock
                                </span>
                            </div>
                            @endif
                    </div>

                    <!-- Product Info -->
                    <div class="p-5">
                        <h3 class="font-bold text-white text-lg mb-1">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-sm mb-3 line-clamp-2">{{ substr($product->description ?? 'No description available', 0, 80) }}{{ strlen($product->description ?? '') > 80 ? '...' : '' }}</p>

                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <span class="text-2xl font-bold text-accent-500">KES {{ number_format($product->getPrice('student'), 2) }}</span>
                                <span class="text-xs text-gray-500 line-through ml-2">KES {{ number_format($product->getPrice('associate'), 2) }}</span>
                                <p class="text-xs text-green-500 mt-1">
                                    <i class="fas fa-graduation-cap"></i> Student Price
                                </p>
                            </div>
                            <div class="text-right">
                                @if($product->stock && $product->stock->quantity > 0)
                                <p class="text-xs text-gray-400">{{ $product->stock->quantity }} in stock</p>
                                @else
                                <p class="text-xs text-red-500">Out of stock</p>
                                @endif
                            </div>
                        </div>

                        <form action="{{ route('student.cart.add') }}" method="POST" class="add-to-cart-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full btn-primary text-white py-3 rounded-xl font-semibold flex items-center justify-center gap-2 transition-all {{ ($product->stock && $product->stock->quantity > 0) ? '' : 'opacity-50 cursor-not-allowed' }}" {{ ($product->stock && $product->stock->quantity > 0) ? '' : 'disabled' }}>
                                <i class="fas fa-cart-plus"></i>
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @else
            <div class="glass-card rounded-3xl p-12 text-center">
                <i class="fas fa-box-open text-6xl text-gray-500 mb-4"></i>
                <h3 class="text-xl font-bold text-white mb-2">No Products Found</h3>
                <p class="text-gray-400">Check back later for new arrivals!</p>
            </div>
            @endif
        </div>
    </div>

    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Handle sort
        document.getElementById('sort')?.addEventListener('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', this.value);
            window.location.href = url.toString();
        });

        // Handle add to cart with AJAX for better UX
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;

                // Show loading state
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
                submitBtn.disabled = true;

                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (response.ok) {
                        // Show success message
                        showToast('Product added to cart!', 'success');

                        // Update cart count
                        updateCartCount();

                        // Change button temporarily
                        submitBtn.innerHTML = '<i class="fas fa-check"></i> Added!';
                        setTimeout(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }, 2000);
                    } else {
                        throw new Error(data.message || 'Failed to add to cart');
                    }
                } catch (error) {
                    showToast(error.message, 'error');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            });
        });

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = type === 'success' ? 'toast-success' : 'toast-error';
            toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i> ${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        function updateCartCount() {
            fetch('{{ route("student.cart.count") }}')
                .then(res => res.json())
                .then(data => {
                    const cartBadge = document.querySelector('.fa-shopping-cart').parentElement.querySelector('span');
                    if (data.count > 0) {
                        if (cartBadge) {
                            cartBadge.textContent = data.count;
                        } else {
                            const badge = document.createElement('span');
                            badge.className = 'absolute -top-1 -right-1 w-5 h-5 bg-accent-500 rounded-full text-white text-xs flex items-center justify-center';
                            badge.textContent = data.count;
                            document.querySelector('.fa-shopping-cart').parentElement.appendChild(badge);
                        }
                    } else if (cartBadge) {
                        cartBadge.remove();
                    }
                });
        }

        // Generate particles
        const particles = document.querySelectorAll('.particle');
        particles.forEach((particle, index) => {
            particle.style.animationDelay = index * 0.5 + 's';
        });
    </script>
</body>

</html>