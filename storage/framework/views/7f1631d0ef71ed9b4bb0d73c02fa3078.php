<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>FOCUS Kenya | Christian Books & TATUA Merchandise</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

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
            background: #ffffff;
            overflow-x: hidden;
        }

        /* Container */
        .container-custom {
            max-width: 1280px;
            margin: 0 auto;
            padding-left: 32px;
            padding-right: 32px;
        }

        @media (max-width: 768px) {
            .container-custom {
                padding-left: 20px;
                padding-right: 20px;
            }
        }

        /* Section Spacing */
        .section {
            padding-top: 100px;
            padding-bottom: 100px;
        }

        @media (max-width: 768px) {
            .section {
                padding-top: 60px;
                padding-bottom: 60px;
            }
        }

        /* Typography */
        .hero-title {
            font-size: 72px;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.03em;
        }

        .section-title {
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .subtitle {
            font-size: 18px;
            font-weight: 400;
            line-height: 1.6;
            color: #6b7280;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 48px;
            }

            .section-title {
                font-size: 36px;
            }
        }

        /* Colors */
        .text-primary {
            color: #0a2540;
        }

        .bg-primary {
            background-color: #0a2540;
        }

        .text-accent {
            color: #f67e2d;
        }

        .bg-accent {
            background-color: #f67e2d;
        }

        .bg-accent-light {
            background-color: #fff5ed;
        }

        /* Buttons */
        .btn-primary {
            background: #f67e2d;
            color: white;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 14px rgba(246, 126, 45, 0.25);
        }

        .btn-primary:hover {
            background: #e56a1a;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(246, 126, 45, 0.35);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            border-color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #f67e2d;
            color: #f67e2d;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline:hover {
            background: #f67e2d;
            color: white;
            transform: translateY(-2px);
        }

        /* Navbar */
        .nav-link {
            position: relative;
            color: #4b5563;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #f67e2d;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #f67e2d;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #0a2540 0%, #1a3a5a 50%, #f67e2d 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.3;
        }

        /* Category Cards */
        .category-card {
            background: white;
            border-radius: 24px;
            padding: 32px 24px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 1px solid #f3f4f6;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.15);
            border-color: #f67e2d;
        }

        /* Product Cards */
        .product-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #f3f4f6;
            position: relative;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1);
            border-color: #f67e2d;
        }

        /* CTA Button on Product Card */
        .product-cta {
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover .product-cta {
            opacity: 1;
            transform: translateY(0);
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 32px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #f3f4f6;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 56px;
            font-weight: 800;
            color: #f67e2d;
            line-height: 1;
        }

        /* Banner Cards */
        .banner-card {
            border-radius: 24px;
            padding: 48px 40px;
            background-size: cover;
            background-position: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .banner-card:hover {
            transform: scale(1.02);
        }

        /* Testimonial Cards */
        .testimonial-card {
            background: white;
            border-radius: 24px;
            padding: 32px;
            transition: all 0.3s ease;
            border: 1px solid #f3f4f6;
        }

        .testimonial-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1);
        }

        /* Rating Stars */
        .rating-stars {
            color: #fbbf24;
            font-size: 14px;
        }

        /* Animations */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scalePulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }

            100% {
                background-position: 1000px 0;
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #f67e2d 0%, #ffa559 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Floating Animation */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .float-animation {
            animation: float 4s ease-in-out infinite;
        }

        /* Pulse Animation */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }

        /* Shine Effect */
        .shine-effect {
            position: relative;
            overflow: hidden;
        }

        .shine-effect::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 200%;
            height: 200%;
            background: linear-gradient(115deg, rgba(255, 255, 255, 0) 10%, rgba(255, 255, 255, 0.3) 50%, rgba(255, 255, 255, 0) 90%);
            transform: rotate(25deg);
            animation: shimmer 3s infinite;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stat-number {
                font-size: 40px;
            }

            .banner-card {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="container-custom h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="/" class="flex items-center space-x-2 group">
                <div class="w-10 h-10 bg-gradient-to-br from-primary to-accent rounded-xl flex items-center justify-center text-white font-bold text-xl transition-transform group-hover:scale-105">
                    FK
                </div>
                <div>
                    <span class="text-2xl font-black text-primary">FOCUS</span>
                    <span class="text-xl font-light text-gray-500">Kenya</span>
                </div>
            </a>

            <!-- Desktop Menu Links -->
            <div class="hidden lg:flex items-center space-x-10">
                <a href="/" class="nav-link">Home</a>
                <a href="/products" class="nav-link">Shop</a>
                <a href="/products/tatua" class="nav-link">TATUA</a>
                <a href="/products/bookstalls" class="nav-link">Bookstalls</a>
                <a href="/about" class="nav-link">About</a>
                <a href="/contact" class="nav-link">Contact</a>
            </div>

            <!-- Actions -->
            <div class="flex items-center space-x-6">
                <button class="text-gray-600 hover:text-accent transition">
                    <i class="fas fa-search text-xl"></i>
                </button>
                <a href="/cart" class="relative text-gray-600 hover:text-accent transition">
                    <i class="fas fa-shopping-bag text-xl"></i>
                    <span class="absolute -top-2 -right-2 bg-accent text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                </a>
                <div id="authButtons"></div>
                <button class="lg:hidden text-gray-600 text-2xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="hero-section min-h-screen flex items-center relative">
            <div class="container-custom relative z-10">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <!-- Left Side -->
                    <div data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-out">
                        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-8 pulse-animation">
                            <span class="w-2 h-2 bg-accent rounded-full animate-pulse"></span>
                            <span class="text-white text-sm font-medium">Est. 1985 | Transforming Lives</span>
                        </div>
                        <h1 class="hero-title text-white mb-6">
                            Transform Your
                            <span class="gradient-text">Campus Journey</span>
                        </h1>
                        <p class="text-xl text-white/80 mb-10 max-w-lg leading-relaxed">
                            Discover premium Christian books and TATUA merchandise designed to inspire and equip the next generation of leaders.
                        </p>
                        <div class="flex flex-wrap gap-4 mb-12">
                            <a href="/login" class="btn-primary shine-effect">
                                <i class="fas fa-arrow-right"></i> Get Started
                            </a>
                            <a href="/register/student" class="btn-secondary">
                                <i class="fas fa-user-plus"></i> Join Now
                            </a>
                        </div>
                        <div class="flex gap-8">
                            <div class="stat-card bg-white/10 backdrop-blur-sm border-0 p-4">
                                <div class="text-3xl font-bold text-white">40+</div>
                                <div class="text-sm text-white/60">Years Impact</div>
                            </div>
                            <div class="w-px h-10 bg-white/20"></div>
                            <div class="stat-card bg-white/10 backdrop-blur-sm border-0 p-4">
                                <div class="text-3xl font-bold text-white">150+</div>
                                <div class="text-sm text-white/60">Campuses</div>
                            </div>
                            <div class="w-px h-10 bg-white/20"></div>
                            <div class="stat-card bg-white/10 backdrop-blur-sm border-0 p-4">
                                <div class="text-3xl font-bold text-white">50+</div>
                                <div class="text-sm text-white/60">Products</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Floating Cards -->
                    <div data-aos="fade-left" data-aos-duration="1000" class="relative">
                        <div class="relative float-animation">
                            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="Hero"
                                class="rounded-3xl shadow-2xl w-full h-[500px] object-cover">
                            <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl shadow-xl p-4 animate-bounce">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-accent-light rounded-full flex items-center justify-center">
                                        <i class="fas fa-star text-accent text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800">Join 5,000+</div>
                                        <div class="text-sm text-gray-500">Active Students</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="py-16 bg-white border-b border-gray-100">
            <div class="container-custom">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="stat-card" data-aos="zoom-in" data-aos-duration="800">
                        <div class="stat-number">150+</div>
                        <div class="text-gray-600 font-medium mt-2">Campuses Nationwide</div>
                    </div>
                    <div class="stat-card" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="100">
                        <div class="stat-number">50+</div>
                        <div class="text-gray-600 font-medium mt-2">Premium Products</div>
                    </div>
                    <div class="stat-card" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="200">
                        <div class="stat-number">5K+</div>
                        <div class="text-gray-600 font-medium mt-2">Active Students</div>
                    </div>
                    <div class="stat-card" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="300">
                        <div class="stat-number">98%</div>
                        <div class="text-gray-600 font-medium mt-2">Satisfaction Rate</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Categories -->
        <section class="section bg-gray-50">
            <div class="container-custom">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="text-accent font-semibold text-sm tracking-wider uppercase">Shop by Category</span>
                    <h2 class="section-title text-primary mt-3">Explore Collections</h2>
                    <p class="subtitle max-w-2xl mx-auto mt-4">Find the perfect products for your spiritual journey and campus style</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    <div class="category-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="100" onclick="window.location.href='/login'">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-4 transition-transform group-hover:scale-110">
                            <i class="fas fa-tshirt text-3xl text-primary"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800">TATUA</h3>
                        <p class="text-xs text-gray-500 mt-1">Premium Merchandise</p>
                    </div>
                    <div class="category-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="150" onclick="window.location.href='/login'">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-bible text-3xl text-primary"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800">Bibles</h3>
                        <p class="text-xs text-gray-500 mt-1">Study & Devotional</p>
                    </div>
                    <div class="category-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200" onclick="window.location.href='/login'">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-book-open text-3xl text-primary"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800">Christian Books</h3>
                        <p class="text-xs text-gray-500 mt-1">Inspirational Reads</p>
                    </div>
                    <div class="category-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="250" onclick="window.location.href='/login'">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-hat-cowboy text-3xl text-primary"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800">Accessories</h3>
                        <p class="text-xs text-gray-500 mt-1">Caps & Bags</p>
                    </div>
                    <div class="category-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300" onclick="window.location.href='/login'">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-pray text-3xl text-primary"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800">Devotionals</h3>
                        <p class="text-xs text-gray-500 mt-1">Daily Growth</p>
                    </div>
                    <div class="category-card" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="350" onclick="window.location.href='/login'">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-scroll text-3xl text-primary"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800">Commentaries</h3>
                        <p class="text-xs text-gray-500 mt-1">Deep Study</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Promotion Banners -->
        <section class="section">
            <div class="container-custom">
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="banner-card bg-gradient-to-br from-primary to-primary/80 text-white" data-aos="flip-left" data-aos-duration="800" onclick="window.location.href='/login'">
                        <div class="relative z-10">
                            <i class="fas fa-tshirt text-5xl mb-4 float-animation"></i>
                            <h3 class="text-3xl font-bold mb-2">TATUA Collection</h3>
                            <p class="text-white/80 mb-4">Premium merchandise for the modern believer</p>
                            <div class="flex items-center gap-2 mb-6">
                                <span class="text-4xl font-bold pulse-animation">30%</span>
                                <span>Off for Students</span>
                            </div>
                            <div class="inline-flex items-center bg-white text-primary px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition transform hover:scale-105">
                                Unlock Offer <i class="fas fa-arrow-right ml-2"></i>
                            </div>
                        </div>
                    </div>

                    <div class="banner-card bg-gradient-to-br from-accent to-accent/80 text-white" data-aos="flip-right" data-aos-duration="800" onclick="window.location.href='/login'">
                        <div class="relative z-10">
                            <i class="fas fa-book-open text-5xl mb-4 float-animation"></i>
                            <h3 class="text-3xl font-bold mb-2">Bookstalls</h3>
                            <p class="text-white/80 mb-4">Transform your mind through reading</p>
                            <div class="flex items-center gap-2 mb-6">
                                <span class="text-4xl font-bold pulse-animation">25%</span>
                                <span>Off for Students</span>
                            </div>
                            <div class="inline-flex items-center bg-white text-accent px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition transform hover:scale-105">
                                Unlock Offer <i class="fas fa-arrow-right ml-2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Popular Products (No Prices Visible) -->
        <section class="section bg-gray-50">
            <div class="container-custom">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="text-accent font-semibold text-sm tracking-wider uppercase">Bestsellers</span>
                    <h2 class="section-title text-primary mt-3">Most Popular</h2>
                    <p class="subtitle max-w-2xl mx-auto mt-4">Join thousands of satisfied students across Kenya</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    <?php
                    $sampleProducts = [
                    ['name' => 'Classic T-Shirt', 'category' => 'TATUA', 'rating' => 4.5, 'reviews' => 234, 'icon' => 'fa-tshirt'],
                    ['name' => 'NIV Study Bible', 'category' => 'Bibles', 'rating' => 5, 'reviews' => 567, 'icon' => 'fa-bible'],
                    ['name' => 'Baseball Cap', 'category' => 'Accessories', 'rating' => 4, 'reviews' => 89, 'icon' => 'fa-hat-cowboy'],
                    ['name' => 'Purpose Driven Life', 'category' => 'Books', 'rating' => 4.5, 'reviews' => 412, 'icon' => 'fa-book-open'],
                    ['name' => 'Premium Hoodie', 'category' => 'TATUA', 'rating' => 5, 'reviews' => 156, 'icon' => 'fa-tshirt'],
                    ];
                    ?>

                    <?php $__currentLoopData = $sampleProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="product-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?php echo e($loop->iteration * 100); ?>" onclick="window.location.href='/login'">
                        <div class="h-40 flex items-center justify-center mb-4 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl transition-transform group-hover:scale-105">
                            <i class="fas <?php echo e($product['icon']); ?> text-5xl text-gray-400"></i>
                        </div>
                        <p class="text-xs text-gray-500 mb-1"><?php echo e($product['category']); ?></p>
                        <h3 class="font-semibold text-gray-800 mb-2"><?php echo e($product['name']); ?></h3>
                        <div class="rating-stars mb-3">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <=floor($product['rating'])): ?>
                                <i class="fas fa-star"></i>
                                <?php elseif($i - 0.5 <= $product['rating']): ?>
                                    <i class="fas fa-star-half-alt"></i>
                                    <?php else: ?>
                                    <i class="far fa-star"></i>
                                    <?php endif; ?>
                                    <?php endfor; ?>
                                    <span class="text-gray-400 text-xs ml-1">(<?php echo e($product['reviews']); ?>)</span>
                        </div>
                        <div class="product-cta">
                            <div class="bg-accent text-white rounded-xl py-3 text-center font-semibold hover:bg-accent-dark transition flex items-center justify-center gap-2">
                                <i class="fas fa-lock"></i> Login to View Price
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="text-center mt-12">
                    <a href="/login" class="btn-outline shine-effect">
                        Login to Explore All <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Mission Section -->
        <section class="section">
            <div class="container-custom">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div data-aos="fade-right" data-aos-duration="800">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                            alt="Students"
                            class="rounded-3xl shadow-2xl w-full h-[450px] object-cover hover:scale-105 transition-transform duration-700">
                    </div>
                    <div data-aos="fade-left" data-aos-duration="800">
                        <span class="text-accent font-semibold text-sm tracking-wider uppercase">Our Mission</span>
                        <h2 class="section-title text-primary mt-3 mb-6">Transforming Campuses Through Faith & Leadership</h2>
                        <p class="body-text mb-6">
                            Since 1985, FOCUS Kenya has been empowering students across the nation with resources, mentorship, and community to grow in faith and leadership.
                        </p>
                        <p class="body-text mb-8">
                            Through our Bookstalls and TATUA merchandise, we provide quality products that inspire and equip the next generation of Christian leaders.
                        </p>
                        <a href="/login" class="btn-primary inline-flex">
                            Join Our Community <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="section bg-gray-50">
            <div class="container-custom">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="text-accent font-semibold text-sm tracking-wider uppercase">Testimonials</span>
                    <h2 class="section-title text-primary mt-3">Student Stories</h2>
                    <p class="subtitle max-w-2xl mx-auto mt-4">What our community says about us</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="testimonial-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-accent-light rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-accent text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="font-semibold text-gray-800">John Mwangi</h4>
                                <p class="text-xs text-gray-500">University of Nairobi</p>
                            </div>
                        </div>
                        <div class="rating-stars mb-3">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic">"FOCUS Kenya transformed my campus experience. The resources and community have been invaluable to my spiritual growth."</p>
                    </div>

                    <div class="testimonial-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-accent-light rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-accent text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="font-semibold text-gray-800">Sarah Otieno</h4>
                                <p class="text-xs text-gray-500">Kenyatta University</p>
                            </div>
                        </div>
                        <div class="rating-stars mb-3">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic">"The TATUA hoodie is my favorite! Great quality and the Lipa Mdogo Mdogo option made it affordable for me."</p>
                    </div>

                    <div class="testimonial-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-accent-light rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-accent text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="font-semibold text-gray-800">David Kimathi</h4>
                                <p class="text-xs text-gray-500">Strathmore University</p>
                            </div>
                        </div>
                        <div class="rating-stars mb-3">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="text-gray-600 italic">"The study Bible I purchased has transformed my quiet time. Highly recommended for every student."</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter -->
        <section class="bg-gradient-to-r from-primary to-accent py-20 relative overflow-hidden">
            <div class="absolute inset-0 bg-black opacity-30"></div>
            <div class="container-custom text-center relative z-10">
                <div data-aos="fade-up" data-aos-duration="800">
                    <i class="fas fa-envelope-open-text text-white text-5xl mb-6 animate-bounce"></i>
                    <h2 class="text-4xl font-bold text-white mb-3">Stay Connected</h2>
                    <p class="text-xl text-white/80 mb-8 max-w-2xl mx-auto">Get exclusive offers, new releases, and spiritual resources delivered to your inbox.</p>
                    <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                        <input type="email"
                            placeholder="Enter your email"
                            class="flex-1 px-6 py-4 rounded-xl border-0 focus:outline-none focus:ring-2 focus:ring-white bg-white/90">
                        <button onclick="window.location.href='/login'" class="bg-white text-primary px-8 py-4 rounded-xl font-semibold hover:shadow-lg transition transform hover:scale-105">
                            Subscribe
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-20 pb-10">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <div data-aos="fade-up">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 bg-accent rounded-xl flex items-center justify-center font-bold text-xl">FK</div>
                        <span class="text-2xl font-black">FOCUS Kenya</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">Transforming lives through faith, leadership, and community since 1985.</p>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition transform hover:scale-110"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition transform hover:scale-110"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition transform hover:scale-110"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition transform hover:scale-110"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-xl font-bold mb-4">Shop</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/login" class="hover:text-accent transition">TATUA Collection</a></li>
                        <li><a href="/login" class="hover:text-accent transition">Bookstalls</a></li>
                        <li><a href="/login" class="hover:text-accent transition">Bibles</a></li>
                        <li><a href="/login" class="hover:text-accent transition">Christian Books</a></li>
                        <li><a href="/login" class="hover:text-accent transition">Devotionals</a></li>
                    </ul>
                </div>

                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-xl font-bold mb-4">Support</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/login" class="hover:text-accent transition">Help Center</a></li>
                        <li><a href="/login" class="hover:text-accent transition">Shipping Info</a></li>
                        <li><a href="/login" class="hover:text-accent transition">Returns Policy</a></li>
                        <li><a href="/login" class="hover:text-accent transition">Payment Options</a></li>
                        <li><a href="/login" class="hover:text-accent transition">Contact Us</a></li>
                    </ul>
                </div>

                <div data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-xl font-bold mb-4">Contact</h3>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start"><i class="fas fa-map-marker-alt text-accent mt-1 mr-3"></i>Nairobi, Kenya</li>
                        <li class="flex items-start"><i class="fas fa-envelope text-accent mt-1 mr-3"></i>info@focuskenya.org</li>
                        <li class="flex items-start"><i class="fas fa-phone text-accent mt-1 mr-3"></i>+254 722 000 000</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-xs text-gray-500">
                <p>© <?php echo e(date('Y')); ?> FOCUS Kenya. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        function updateAuthButtons() {
            const token = localStorage.getItem('token');
            const authButtons = document.getElementById('authButtons');
            if (authButtons) {
                if (token) {
                    authButtons.innerHTML = `<a href="/dashboard" class="text-gray-600 hover:text-accent">Dashboard</a>
                        <button onclick="logout()" class="bg-accent text-white px-5 py-2 rounded-lg text-sm font-medium">Logout</button>`;
                } else {
                    authButtons.innerHTML = `<a href="/login" class="text-gray-600 hover:text-accent">Login</a>
                        <a href="/register/student" class="bg-accent text-white px-5 py-2 rounded-lg text-sm font-medium">Sign Up</a>`;
                }
            }
        }

        async function logout() {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.reload();
        }

        document.addEventListener('DOMContentLoaded', updateAuthButtons);
    </script>
</body>

</html><?php /**PATH C:\Users\MERCY\focus_ke\resources\views/home.blade.php ENDPATH**/ ?>