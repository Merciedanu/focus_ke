<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FOCUS Kenya - Equipping the Next Generation Through Faith & Knowledge</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Glass Morphism Effects */
        .glass-card {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(249, 115, 22, 0.2);
            border-radius: 1rem;
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            border-color: rgba(249, 115, 22, 0.5);
            transform: translateY(-5px);
        }

        /* Buttons */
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
            background: transparent;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: rgba(249, 115, 22, 0.1);
            transform: translateY(-2px);
        }

        /* Product Card */
        .product-card {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(249, 115, 22, 0.2);
            border-radius: 1rem;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(249, 115, 22, 0.6);
            box-shadow: 0 25px 40px rgba(0, 0, 0, 0.3);
        }

        /* Stats Counter */
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #f97316, #fb923c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 50%, #fed7aa 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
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
            background: linear-gradient(135deg, #f97316, #fb923c);
            border-radius: 10px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes floatBg {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 0.3;
            }

            90% {
                opacity: 0.3;
            }

            100% {
                transform: translateY(-100vh) rotate(720deg);
                opacity: 0;
            }
        }

        .particle {
            position: absolute;
            background: rgba(249, 115, 22, 0.1);
            border-radius: 50%;
            animation: floatBg 20s infinite linear;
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
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        @for($i = 0; $i < 20; $i++)
            <div class="particle" style="
            width: {{ rand(50, 200) }}px;
            height: {{ rand(50, 200) }}px;
            left: {{ rand(0, 100) }}%;
            animation-duration: {{ rand(15, 30) }}s;
            animation-delay: {{ rand(0, 15) }}s;
        ">
    </div>
    @endfor
    </div>

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#0f172a]/80 backdrop-blur-md border-b border-orange-500/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-cross text-white text-xl"></i>
                    </div>
                    <span class="text-white font-bold text-xl">FOCUS Kenya</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-300 hover:text-orange-500 transition">Home</a>
                    <a href="#products" class="text-gray-300 hover:text-orange-500 transition">Products</a>
                    <a href="#tatua" class="text-gray-300 hover:text-orange-500 transition">TATUA</a>
                    <a href="#bookstalls" class="text-gray-300 hover:text-orange-500 transition">Bookstalls</a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                    <a href="{{ route(auth()->user()->user_type . '.dashboard') }}"
                        class="btn-primary px-5 py-2 rounded-lg text-white font-semibold">
                        Dashboard
                    </a>
                    @else
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition">Log in</a>
                    <a href="{{ route('register.student') }}" class="btn-primary px-5 py-2 rounded-lg text-white font-semibold">
                        Register
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center pt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center" data-aos="fade-up">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-orange-500/20 border border-orange-500/30 mb-6">
                    <i class="fas fa-cross text-orange-500 text-xs mr-2"></i>
                    <span class="text-orange-400 text-sm">Since 2024</span>
                </div>

                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6">
                    Equipping the Next
                    <span class="gradient-text">Generation</span>
                </h1>

                <p class="text-xl text-gray-300 max-w-2xl mx-auto mb-10">
                    Discover quality Christian literature and branded merchandise designed to inspire,
                    equip, and empower students and associates across Kenya.
                </p>

                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('products.index') }}" class="btn-primary px-8 py-3 rounded-lg text-white font-semibold inline-flex items-center justify-center">
                        Shop Now <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="{{ route('register.student') }}" class="btn-outline px-8 py-3 rounded-lg text-orange-500 font-semibold inline-flex items-center justify-center">
                        Join as Student <i class="fas fa-graduation-cap ml-2"></i>
                    </a>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-20" data-aos="fade-up" data-aos-delay="200">
                <div class="glass-card p-6 text-center">
                    <i class="fas fa-store text-orange-500 text-3xl mb-3"></i>
                    <h3 class="stat-number mb-1">{{ $stats['products'] }}</h3>
                    <p class="text-gray-400 text-sm">Products</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <i class="fas fa-users text-orange-500 text-3xl mb-3"></i>
                    <h3 class="stat-number mb-1">{{ number_format($stats['students']) }}</h3>
                    <p class="text-gray-400 text-sm">Students</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <i class="fas fa-university text-orange-500 text-3xl mb-3"></i>
                    <h3 class="stat-number mb-1">{{ $stats['campuses'] }}</h3>
                    <p class="text-gray-400 text-sm">Campuses</p>
                </div>
                <div class="glass-card p-6 text-center">
                    <i class="fas fa-shopping-cart text-orange-500 text-3xl mb-3"></i>
                    <h3 class="stat-number mb-1">{{ number_format($stats['orders']) }}</h3>
                    <p class="text-gray-400 text-sm">Orders</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Why Choose FOCUS Kenya?</h2>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">We're committed to serving the Christian community with excellence</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-card p-8 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-orange-500/20 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-book-open text-orange-500 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Quality Literature</h3>
                    <p class="text-gray-400">Curated selection of Bibles, devotionals, and Christian books from trusted publishers</p>
                </div>

                <div class="glass-card p-8 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-orange-500/20 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-tshirt text-orange-500 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Branded Merchandise</h3>
                    <p class="text-gray-400">High-quality T-shirts, hoodies, caps, and more with FOCUS branding</p>
                </div>

                <div class="glass-card p-8 text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-20 h-20 bg-orange-500/20 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-hand-holding-usd text-orange-500 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Lipa Mdogo Mdogo</h3>
                    <p class="text-gray-400">Students pay in installments - 50% to receive items with STEM/CMF approval</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="products" class="py-20 bg-black/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12" data-aos="fade-up">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Featured Products</h2>
                    <p class="text-gray-400">Discover our most popular items</p>
                </div>
                <a href="{{ route('products.index') }}" class="text-orange-500 hover:text-orange-400 font-semibold inline-flex items-center">
                    View All <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                @php
                $desc = $product->description ?? 'No description available';
                $shortDesc = strlen($desc) > 60 ? substr($desc, 0, 60) . '...' : $desc;
                @endphp
                <div class="product-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="relative h-64 overflow-hidden">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-800">
                            <i class="fas fa-image text-gray-600 text-5xl"></i>
                        </div>
                        @endif
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $product->source === 'tatua' ? 'bg-blue-600' : 'bg-orange-600' }} text-white">
                                {{ $product->source === 'tatua' ? 'TATUA' : 'Bookstalls' }}
                            </span>
                        </div>
                        @if($product->stock_quantity <= 5 && $product->stock_quantity > 0)
                            <div class="absolute top-3 right-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-500 text-white">
                                    Low Stock
                                </span>
                            </div>
                            @endif
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-white mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-sm mb-3">{{ $shortDesc }}</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-orange-500 font-bold text-xl">KSh {{ number_format($product->display_price, 2) }}</span>
                                <p class="text-xs text-gray-500 mt-1">Stock: {{ $product->stock_quantity }}</p>
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- TATUA Section -->
    <section id="tatua" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12" data-aos="fade-up">
                <div>
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-500/20 border border-blue-500/30 mb-4">
                        <i class="fas fa-tshirt text-blue-400 text-xs mr-2"></i>
                        <span class="text-blue-400 text-sm">Premium Merchandise</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">TATUA Collection</h2>
                    <p class="text-gray-400">Premium quality apparel and accessories with FOCUS branding</p>
                </div>
                <a href="{{ route('products.index', ['source' => 'tatua']) }}" class="text-orange-500 hover:text-orange-400 font-semibold inline-flex items-center">
                    View All <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($tatuaProducts as $product)
                @php
                $desc = $product->description ?? 'No description available';
                $shortDesc = strlen($desc) > 60 ? substr($desc, 0, 60) . '...' : $desc;
                @endphp
                <div class="product-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="relative h-64 overflow-hidden">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-800">
                            <i class="fas fa-tshirt text-gray-600 text-5xl"></i>
                        </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-white mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-sm mb-3">{{ $shortDesc }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-orange-500 font-bold text-xl">KSh {{ number_format($product->display_price, 2) }}</span>
                            <a href="{{ route('products.show', $product->id) }}" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
                                Shop Now
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Bookstalls Section -->
    <section id="bookstalls" class="py-20 bg-black/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12" data-aos="fade-up">
                <div>
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-orange-500/20 border border-orange-500/30 mb-4">
                        <i class="fas fa-book text-orange-400 text-xs mr-2"></i>
                        <span class="text-orange-400 text-sm">Christian Literature</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Bookstalls Collection</h2>
                    <p class="text-gray-400">Nourish your faith with our curated selection of Christian literature</p>
                </div>
                <a href="{{ route('products.index', ['source' => 'bookstalls']) }}" class="text-orange-500 hover:text-orange-400 font-semibold inline-flex items-center">
                    View All <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($bookstallsProducts as $product)
                @php
                $desc = $product->description ?? 'No description available';
                $shortDesc = strlen($desc) > 60 ? substr($desc, 0, 60) . '...' : $desc;
                @endphp
                <div class="product-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="relative h-64 overflow-hidden">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-800">
                            <i class="fas fa-book text-gray-600 text-5xl"></i>
                        </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-white mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-400 text-sm mb-3">{{ $shortDesc }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-orange-500 font-bold text-xl">KSh {{ number_format($product->display_price, 2) }}</span>
                            <a href="{{ route('products.show', $product->id) }}" class="btn-primary px-4 py-2 rounded-lg text-white text-sm">
                                Shop Now
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-card p-12 text-center" data-aos="fade-up">
                <i class="fas fa-church text-orange-500 text-5xl mb-6"></i>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to Grow Your Faith?</h2>
                <p class="text-gray-400 text-lg mb-8 max-w-2xl mx-auto">
                    Join thousands of students and associates across Kenya in transforming lives through faith and knowledge
                </p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('register.student') }}" class="btn-primary px-8 py-3 rounded-lg text-white font-semibold inline-flex items-center justify-center">
                        <i class="fas fa-graduation-cap mr-2"></i> Register as Student
                    </a>
                    <a href="{{ route('register.associate') }}" class="btn-outline px-8 py-3 rounded-lg text-orange-500 font-semibold inline-flex items-center justify-center">
                        <i class="fas fa-briefcase mr-2"></i> Join as Associate
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-orange-500/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="flex justify-center space-x-6 mb-6">
                    <a href="#" class="text-gray-400 hover:text-orange-500 transition">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-orange-500 transition">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-orange-500 transition">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-orange-500 transition">
                        <i class="fab fa-youtube text-xl"></i>
                    </a>
                </div>
                <p class="text-gray-500 text-sm">
                    &copy; {{ date('Y') }} FOCUS Kenya. All rights reserved.
                </p>
                <p class="text-gray-600 text-xs mt-2">
                    Equipping the Next Generation Through Faith & Knowledge
                </p>
            </div>
        </div>
    </footer>

    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    </script>
</body>

</html>