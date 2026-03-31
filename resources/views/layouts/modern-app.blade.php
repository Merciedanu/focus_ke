<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FOCUS Kenya | Christian Books & TATUA Merchandise')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            cursor: none;
        }

        body {
            font-family: 'Inter', sans-serif;
            opacity: 0;
            transition: opacity 0.5s ease;
            overflow-x: hidden;
        }

        body.loaded {
            opacity: 1;
        }

        /* Custom Cursor */
        .custom-cursor {
            width: 20px;
            height: 20px;
            border: 2px solid #f97316;
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            transform: translate(-50%, -50%);
            transition: transform 0.1s, width 0.2s, height 0.2s;
            z-index: 9999;
            backdrop-filter: blur(4px);
        }

        .custom-cursor.hover {
            width: 40px;
            height: 40px;
            background: rgba(249, 115, 22, 0.2);
            border-color: #f97316;
        }

        /* Glass Navigation */
        .glass-nav {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.85);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .glass-nav.scrolled {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        /* Modern Product Card */
        .product-card {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            background: white;
            padding: 20px;
            transition: all 0.4s ease;
            border: 1px solid #e5e7eb;
        }

        .product-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f97316, #ffb347);
            opacity: 0;
            transition: 0.4s;
            z-index: 0;
        }

        .product-card:hover::before {
            opacity: 0.08;
        }

        .product-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        /* Hero Parallax */
        .hero-section {
            position: relative;
            overflow: hidden;
            transition: transform 0.1s ease-out;
        }

        /* Floating Cart Button */
        .floating-cart {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            animation: bounce 2s ease infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Wishlist Button Animation */
        .wishlist-btn {
            transition: all 0.3s ease;
        }

        .wishlist-btn.active {
            color: #ef4444;
        }

        .wishlist-btn.active i {
            animation: heartBeat 0.3s ease;
        }

        @keyframes heartBeat {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.3);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Add to Cart Animation */
        .add-to-cart-animation {
            animation: addToCart 0.5s ease;
        }

        @keyframes addToCart {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Category Card Hover */
        .category-card {
            transition: all 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 30px -10px rgba(249, 115, 22, 0.2);
        }

        /* Loading Spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, .3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Toast Notification */
        .toast-notification {
            position: fixed;
            bottom: 100px;
            right: 30px;
            z-index: 1001;
            animation: slideInRight 0.3s ease;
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

        /* Responsive */
        @media (max-width: 768px) {
            .custom-cursor {
                display: none;
            }

            * {
                cursor: auto;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Custom Cursor -->
    <div class="custom-cursor"></div>

    <!-- Floating Cart Button -->
    <a href="/cart" class="floating-cart">
        <div class="bg-accent text-white w-14 h-14 flex items-center justify-center rounded-full shadow-xl hover:scale-110 transition-all duration-300 relative">
            <i class="fas fa-shopping-cart text-xl"></i>
            <span class="absolute -top-2 -right-2 bg-primary text-white text-xs rounded-full h-6 w-6 flex items-center justify-center cart-count pulse-animation">
                {{ session('cart_count', 0) }}
            </span>
        </div>
    </a>

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed bottom-24 right-6 z-50"></div>

    <!-- Navigation -->
    <header id="mainHeader" class="glass-nav sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3 hover:scale-105 transition-transform">
                    <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-white font-bold text-xl">
                        FK
                    </div>
                    <div>
                        <span class="text-2xl font-black text-primary">FOCUS</span>
                        <span class="text-xl font-light text-gray-600">Kenya</span>
                        <p class="text-[10px] text-gray-500 -mt-1">Christian Books & TATUA</p>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-accent transition font-medium">Home</a>
                    <a href="/products/tatua" class="text-gray-700 hover:text-accent transition font-medium">TATUA</a>
                    <a href="/products/bookstalls" class="text-gray-700 hover:text-accent transition font-medium">Bookstalls</a>
                    <a href="/products" class="text-gray-700 hover:text-accent transition font-medium">All Products</a>

                    <div id="authButtons" class="flex items-center space-x-4">
                        <!-- Dynamic Auth Buttons -->
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button class="lg:hidden text-gray-700 text-2xl" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden lg:hidden pb-4">
                <div class="flex flex-col space-y-3 pt-2 border-t border-gray-200">
                    <a href="/" class="text-gray-700 hover:text-accent transition py-2">Home</a>
                    <a href="/products/tatua" class="text-gray-700 hover:text-accent transition py-2">TATUA</a>
                    <a href="/products/bookstalls" class="text-gray-700 hover:text-accent transition py-2">Bookstalls</a>
                    <a href="/products" class="text-gray-700 hover:text-accent transition py-2">All Products</a>
                    <div id="mobileAuthButtons" class="pt-2"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <div data-aos="fade-up">
                    <h3 class="text-xl font-bold mb-4 flex items-center">
                        <span class="w-1 h-6 bg-accent rounded-full mr-3"></span>
                        FOCUS Kenya
                    </h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">Fellowship of Christian Unions in institutions of higher learning in Kenya. Transforming lives since 1985.</p>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition transform hover:scale-110">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition transform hover:scale-110">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition transform hover:scale-110">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition transform hover:scale-110">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/products/tatua" class="hover:text-accent transition">TATUA Collection</a></li>
                        <li><a href="/products/bookstalls" class="hover:text-accent transition">Bookstalls</a></li>
                        <li><a href="/products/bibles" class="hover:text-accent transition">Bibles</a></li>
                        <li><a href="/products/devotionals" class="hover:text-accent transition">Devotionals</a></li>
                    </ul>
                </div>

                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-xl font-bold mb-4">Support</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/faq" class="hover:text-accent transition">FAQ</a></li>
                        <li><a href="/shipping" class="hover:text-accent transition">Shipping Info</a></li>
                        <li><a href="/returns" class="hover:text-accent transition">Returns</a></li>
                        <li><a href="/contact" class="hover:text-accent transition">Contact Us</a></li>
                    </ul>
                </div>

                <div data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-xl font-bold mb-4">Contact</h3>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-accent mt-1 mr-3"></i>
                            <span>Nairobi, Kenya</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope text-accent mt-1 mr-3"></i>
                            <span>info@focuskenya.org</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone text-accent mt-1 mr-3"></i>
                            <span>+254 722 000 000</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-xs text-gray-500">
                <p>© {{ date('Y') }} FOCUS Kenya. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Custom Cursor
        const cursor = document.querySelector('.custom-cursor');
        const hoverElements = document.querySelectorAll('a, button, .product-card, .category-card');

        document.addEventListener('mousemove', (e) => {
            if (cursor) {
                cursor.style.left = e.clientX + 'px';
                cursor.style.top = e.clientY + 'px';
            }
        });

        hoverElements.forEach(el => {
            el.addEventListener('mouseenter', () => {
                if (cursor) cursor.classList.add('hover');
            });
            el.addEventListener('mouseleave', () => {
                if (cursor) cursor.classList.remove('hover');
            });
        });

        // Glass Navigation Scroll Effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('mainHeader');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Page Load Animation
        window.addEventListener('load', () => {
            document.body.classList.add('loaded');
        });

        // Mobile Menu Toggle
        document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });

        // Toast Notification Function
        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast-notification bg-${type === 'success' ? 'green' : 'red'}-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-3`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            toastContainer.appendChild(toast);
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // Add to Cart Function with Animation
        async function addToCart(productId) {
            const token = localStorage.getItem('token');
            if (!token) {
                showToast('Please login first', 'error');
                setTimeout(() => {
                    window.location.href = '/login';
                }, 1500);
                return;
            }

            const button = event.currentTarget;
            button.classList.add('add-to-cart-animation');

            try {
                const response = await fetch('/api/cart/add', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                });

                const data = await response.json();
                if (data.success) {
                    showToast('Added to cart!', 'success');
                    // Update cart count
                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount) {
                        cartCount.textContent = parseInt(cartCount.textContent) + 1;
                    }
                } else {
                    showToast(data.message || 'Failed to add to cart', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Error adding to cart', 'error');
            }

            setTimeout(() => {
                button.classList.remove('add-to-cart-animation');
            }, 500);
        }

        // Wishlist Function
        async function toggleWishlist(productId, button) {
            const token = localStorage.getItem('token');
            if (!token) {
                showToast('Please login first', 'error');
                window.location.href = '/login';
                return;
            }

            try {
                const response = await fetch('/api/wishlist/toggle', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        product_id: productId
                    })
                });

                const data = await response.json();
                if (data.success) {
                    if (data.added) {
                        button.classList.add('active');
                        showToast('Added to wishlist!', 'success');
                    } else {
                        button.classList.remove('active');
                        showToast('Removed from wishlist', 'success');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Error updating wishlist', 'error');
            }
        }

        // Update Auth Buttons
        function updateAuthButtons() {
            const token = localStorage.getItem('token');
            const user = JSON.parse(localStorage.getItem('user') || 'null');
            const authButtons = document.getElementById('authButtons');
            const mobileAuthButtons = document.getElementById('mobileAuthButtons');

            if (authButtons) {
                if (token && user) {
                    authButtons.innerHTML = `
                        <a href="/cart" class="relative">
                            <i class="fas fa-shopping-bag text-gray-700 text-xl"></i>
                            <span class="absolute -top-2 -right-2 bg-accent text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                        </a>
                        <a href="/dashboard" class="text-gray-700 hover:text-accent transition">Dashboard</a>
                        <button onclick="logout()" class="bg-accent text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-opacity-90 transition">
                            Logout
                        </button>
                    `;

                    if (mobileAuthButtons) {
                        mobileAuthButtons.innerHTML = `
                            <a href="/cart" class="text-gray-700 hover:text-accent transition py-2 block">Cart</a>
                            <a href="/dashboard" class="text-gray-700 hover:text-accent transition py-2 block">Dashboard</a>
                            <button onclick="logout()" class="bg-accent text-white px-4 py-2 rounded-lg text-sm font-medium w-full mt-2">Logout</button>
                        `;
                    }
                } else {
                    authButtons.innerHTML = `
                        <a href="/login" class="text-gray-700 hover:text-accent transition">Login</a>
                        <a href="/register/student" class="bg-accent text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-opacity-90 transition">
                            Get Started
                        </a>
                    `;

                    if (mobileAuthButtons) {
                        mobileAuthButtons.innerHTML = `
                            <a href="/login" class="text-gray-700 hover:text-accent transition py-2 block">Login</a>
                            <a href="/register/student" class="bg-accent text-white px-4 py-2 rounded-lg text-sm font-medium block text-center mt-2">Get Started</a>
                        `;
                    }
                }
            }
        }

        // Logout Function
        async function logout() {
            const token = localStorage.getItem('token');
            if (token) {
                try {
                    await fetch('/api/logout', {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + token,
                            'Content-Type': 'application/json'
                        }
                    });
                } catch (error) {
                    console.error('Logout error:', error);
                }
            }
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.reload();
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            updateAuthButtons();

            // Setup add to cart buttons
            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const productId = btn.dataset.productId;
                    if (productId) addToCart(productId);
                });
            });

            // Setup wishlist buttons
            document.querySelectorAll('.wishlist-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const productId = btn.dataset.productId;
                    if (productId) toggleWishlist(productId, btn);
                });
            });
        });
    </script>

    @stack('scripts')
</body>

</html>