<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FOCUS Kenya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }

        .btn-primary {
            background: #f97316;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary:hover {
            background: #ea580c;
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 2px solid #f97316;
            color: #f97316;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            background: transparent;
        }

        .btn-outline:hover {
            background: #f97316;
            color: white;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(249, 115, 22, 0.2);
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <nav class="bg-[#0f172a]/90 backdrop-blur-md sticky top-0 z-50 border-b border-orange-500/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-cross text-white text-xl"></i>
                    </div>
                    <span class="text-white font-bold text-xl">FOCUS Kenya</span>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                    <a href="/student/dashboard" class="text-gray-300 hover:text-orange-500 transition">Dashboard</a>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="btn-primary text-sm">Logout</button>
                    </form>
                    @else
                    <a href="/login" class="text-gray-300 hover:text-orange-500 transition">Login</a>
                    <a href="/register/student" class="btn-primary text-sm">Sign Up</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">
                Transform Your
                <span class="text-orange-500">Campus Journey</span>
            </h1>
            <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">
                Discover premium Christian books and TATUA merchandise designed to inspire and equip the next generation of leaders.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                @auth
                <a href="/student/dashboard" class="btn-primary">Go to Dashboard</a>
                @else
                <a href="/login" class="btn-primary">Get Started</a>
                <a href="/register/student" class="btn-outline">Join Now</a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="glass-card">
                    <div class="text-3xl font-bold text-orange-500">150+</div>
                    <div class="text-gray-400 mt-2">Campuses</div>
                </div>
                <div class="glass-card">
                    <div class="text-3xl font-bold text-orange-500">50+</div>
                    <div class="text-gray-400 mt-2">Products</div>
                </div>
                <div class="glass-card">
                    <div class="text-3xl font-bold text-orange-500">5K+</div>
                    <div class="text-gray-400 mt-2">Students</div>
                </div>
                <div class="glass-card">
                    <div class="text-3xl font-bold text-orange-500">98%</div>
                    <div class="text-gray-400 mt-2">Satisfaction</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-16 bg-black/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-white mb-4">Shop by Category</h2>
                <p class="text-gray-400">Explore our collections</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                <div class="glass-card cursor-pointer hover:border-orange-500 transition" onclick="window.location.href='/products?source=tatua'">
                    <i class="fas fa-tshirt text-3xl text-orange-500 mb-3"></i>
                    <h3 class="text-white font-semibold">TATUA</h3>
                </div>
                <div class="glass-card cursor-pointer hover:border-orange-500 transition" onclick="window.location.href='/products?source=bookstalls'">
                    <i class="fas fa-bible text-3xl text-orange-500 mb-3"></i>
                    <h3 class="text-white font-semibold">Bibles</h3>
                </div>
                <div class="glass-card cursor-pointer hover:border-orange-500 transition" onclick="window.location.href='/products?source=bookstalls'">
                    <i class="fas fa-book-open text-3xl text-orange-500 mb-3"></i>
                    <h3 class="text-white font-semibold">Books</h3>
                </div>
                <div class="glass-card cursor-pointer hover:border-orange-500 transition" onclick="window.location.href='/products?source=tatua'">
                    <i class="fas fa-hat-cowboy text-3xl text-orange-500 mb-3"></i>
                    <h3 class="text-white font-semibold">Accessories</h3>
                </div>
                <div class="glass-card cursor-pointer hover:border-orange-500 transition" onclick="window.location.href='/products?source=bookstalls'">
                    <i class="fas fa-pray text-3xl text-orange-500 mb-3"></i>
                    <h3 class="text-white font-semibold">Devotionals</h3>
                </div>
                <div class="glass-card cursor-pointer hover:border-orange-500 transition" onclick="window.location.href='/products?source=bookstalls'">
                    <i class="fas fa-scroll text-3xl text-orange-500 mb-3"></i>
                    <h3 class="text-white font-semibold">Commentaries</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#0f172a] py-12 border-t border-orange-500/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-gray-500 text-sm">© 2024 FOCUS Kenya. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>