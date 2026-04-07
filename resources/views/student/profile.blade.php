<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Focus Kenya | My Profile</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container-highest": "#e2e2e2",
                        "error-container": "#ffdad6",
                        "surface": "#f9f9f9",
                        "secondary-fixed-dim": "#bdc8d3",
                        "surface-container": "#eeeeee",
                        "primary-fixed-dim": "#8aceff",
                        "on-secondary": "#ffffff",
                        "on-tertiary-fixed": "#2c1600",
                        "outline-variant": "#bec8d1",
                        "secondary-container": "#d7e1ed",
                        "on-tertiary-container": "#fffbff",
                        "on-error": "#ffffff",
                        "surface-dim": "#dadada",
                        "secondary": "#555f69",
                        "tertiary": "#874f00",
                        "surface-container-high": "#e8e8e8",
                        "on-surface-variant": "#3f4850",
                        "on-secondary-fixed": "#131d25",
                        "primary": "#00628d",
                        "on-primary": "#ffffff",
                        "inverse-primary": "#8aceff",
                        "on-surface": "#1a1c1c",
                        "surface-container-low": "#f3f3f3",
                        "surface-tint": "#006491",
                        "error": "#ba1a1a",
                        "on-secondary-fixed-variant": "#3e4851",
                        "inverse-surface": "#2f3131",
                        "on-background": "#1a1c1c",
                        "on-tertiary-fixed-variant": "#693c00",
                        "on-primary-container": "#fcfcff",
                        "inverse-on-surface": "#f1f1f1",
                        "on-error-container": "#93000a",
                        "secondary-fixed": "#d9e4ef",
                        "primary-container": "#007cb2",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "surface-variant": "#e2e2e2",
                        "outline": "#6f7881",
                        "tertiary-container": "#a96400",
                        "on-secondary-container": "#5a646e",
                        "primary-fixed": "#c9e6ff",
                        "surface-bright": "#f9f9f9",
                        "tertiary-fixed": "#ffdcbd",
                        "background": "#f9f9f9",
                        "on-primary-fixed": "#001e2f",
                        "on-primary-fixed-variant": "#004c6e",
                        "tertiary-fixed-dim": "#ffb86f"
                    },
                    borderRadius: {
                        DEFAULT: "0.125rem",
                        lg: "0.25rem",
                        xl: "0.5rem",
                        full: "0.75rem"
                    },
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        .font-headline {
            font-family: 'Manrope', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .cta-gradient {
            background: linear-gradient(135deg, #00628d 0%, #007cb2 100%);
        }
    </style>
</head>

<body class="bg-surface text-on-surface selection:bg-primary-fixed-dim selection:text-on-primary-fixed">
    <!-- Header -->
    <header class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md shadow-[0_20px_40px_rgba(0,30,47,0.06)]">
        <div class="flex justify-between items-center w-full px-6 py-4 max-w-7xl mx-auto">
            <div class="flex flex-col">
                <span class="text-xl font-bold text-[#00628d] tracking-tight">Focus Kenya</span>
                <span class="text-[0.65rem] font-semibold text-secondary uppercase tracking-[0.1em]">Reaching Students, Changing Nations</span>
            </div>
            <nav class="hidden md:flex items-center space-x-8">
                <a class="text-slate-600 hover:text-[#00628d] transition-colors" href="{{ route('student.dashboard') }}">Dashboard</a>
                <a class="text-slate-600 hover:text-[#00628d] transition-colors" href="{{ route('products.index') }}">Shop</a>
                <a class="text-slate-600 hover:text-[#00628d] transition-colors" href="{{ route('student.orders') }}">Orders</a>
                <a class="text-[#00628d] font-semibold relative after:content-[''] after:absolute after:-bottom-1 after:left-1/2 after:-translate-x-1/2 after:w-1 after:h-1 after:bg-[#00628d] after:rounded-full" href="{{ route('student.profile') }}">Profile</a>
            </nav>
            <div class="flex items-center gap-4">
                <button class="p-2 rounded-full hover:bg-slate-50 transition-colors text-secondary">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="p-2 rounded-full hover:bg-slate-50 transition-colors text-secondary">
                        <span class="material-symbols-outlined">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex pt-20 min-h-screen">
        <!-- Sidebar -->
        <aside class="hidden lg:flex flex-col h-[calc(100vh-80px)] sticky top-20 p-4 w-64 bg-[#f3f3f3] shrink-0">
            <div class="mb-8 px-2">
                <h3 class="text-lg font-bold text-[#00628d] font-headline">Student Portal</h3>
                <p class="text-xs text-secondary">Welcome, {{ auth()->user()->first_name }}!</p>
                <p class="text-xs text-secondary mt-1">Reg: {{ auth()->user()->registration_number }}</p>
            </div>
            <nav class="space-y-1">
                <a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-200/50 hover:translate-x-1 transition-transform duration-200 rounded-lg" href="{{ route('student.dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-200/50 hover:translate-x-1 transition-transform duration-200 rounded-lg" href="{{ route('products.index') }}">
                    <span class="material-symbols-outlined">menu_book</span>
                    <span class="text-sm font-medium">Bookstalls</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-200/50 hover:translate-x-1 transition-transform duration-200 rounded-lg" href="{{ route('products.index', ['source' => 'tatua']) }}">
                    <span class="material-symbols-outlined">apparel</span>
                    <span class="text-sm font-medium">TATUA</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-200/50 hover:translate-x-1 transition-transform duration-200 rounded-lg" href="{{ route('student.orders') }}">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <span class="text-sm font-medium">My Orders</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 bg-white text-[#00628d] font-bold rounded-lg shadow-sm" href="{{ route('student.profile') }}">
                    <span class="material-symbols-outlined">account_circle</span>
                    <span class="text-sm">Profile</span>
                </a>
            </nav>
            <div class="mt-auto p-4 bg-primary/5 rounded-xl border border-primary/10">
                <p class="text-[0.7rem] font-bold text-primary uppercase mb-2">Lipa Mdogo Mdogo</p>
                <p class="text-xs text-on-surface-variant leading-relaxed">Pay 50% to receive items. Contact your STEM/CMF representative for approval.</p>
            </div>
        </aside>

        <main class="flex-1 p-6 lg:p-10 max-w-4xl mx-auto">
            <!-- Page Header -->
            <div class="mb-10">
                <h1 class="text-3xl font-extrabold text-on-surface font-headline tracking-tight mb-2">My Profile</h1>
                <p class="text-secondary">Manage your personal information</p>
            </div>

            <!-- Profile Card -->
            <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-sm border border-outline-variant/10">
                <!-- Profile Header -->
                <div class="cta-gradient px-8 py-12 text-center">
                    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <span class="material-symbols-outlined text-5xl text-[#00628d]">account_circle</span>
                    </div>
                    <h2 class="text-2xl font-bold text-white">{{ $user->first_name }} {{ $user->last_name }}</h2>
                    <p class="text-white/80 text-sm mt-1">{{ $user->registration_number }}</p>
                </div>

                <!-- Profile Info Form -->
                <form action="{{ route('student.profile.update') }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- First Name -->
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-2">First Name</label>
                            <input type="text" name="first_name" value="{{ $user->first_name }}"
                                class="w-full px-4 py-3 rounded-xl border border-outline-variant/30 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary bg-surface-container-lowest">
                        </div>

                        <!-- Last Name -->
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-2">Last Name</label>
                            <input type="text" name="last_name" value="{{ $user->last_name }}"
                                class="w-full px-4 py-3 rounded-xl border border-outline-variant/30 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary bg-surface-container-lowest">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-2">Email Address</label>
                            <input type="email" value="{{ $user->email }}" disabled
                                class="w-full px-4 py-3 rounded-xl border border-outline-variant/30 bg-gray-100 text-secondary cursor-not-allowed">
                            <p class="text-xs text-secondary mt-1">Email cannot be changed</p>
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-2">Phone Number</label>
                            <input type="tel" name="phone_number" value="{{ $user->phone_number }}"
                                class="w-full px-4 py-3 rounded-xl border border-outline-variant/30 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary bg-surface-container-lowest">
                        </div>

                        <!-- Campus -->
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-2">Campus</label>
                            <input type="text" value="{{ $user->campus ? $user->campus->name : 'Not assigned' }}" disabled
                                class="w-full px-4 py-3 rounded-xl border border-outline-variant/30 bg-gray-100 text-secondary cursor-not-allowed">
                        </div>

                        <!-- Registration Number -->
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-2">Registration Number</label>
                            <input type="text" value="{{ $user->registration_number }}" disabled
                                class="w-full px-4 py-3 rounded-xl border border-outline-variant/30 bg-gray-100 text-secondary cursor-not-allowed">
                        </div>

                        <!-- Member Since -->
                        <div>
                            <label class="block text-sm font-medium text-on-surface mb-2">Member Since</label>
                            <input type="text" value="{{ $user->created_at->format('F d, Y') }}" disabled
                                class="w-full px-4 py-3 rounded-xl border border-outline-variant/30 bg-gray-100 text-secondary cursor-not-allowed">
                        </div>
                    </div>

                    <!-- Update Button -->
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="cta-gradient text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transition-all">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>

            <!-- Account Stats Card -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-surface-container-lowest rounded-xl p-6 text-center border border-outline-variant/10">
                    <span class="material-symbols-outlined text-3xl text-primary">shopping_bag</span>
                    <p class="text-2xl font-bold text-on-surface mt-2">{{ $totalOrders ?? 0 }}</p>
                    <p class="text-sm text-secondary">Total Orders</p>
                </div>
                <div class="bg-surface-container-lowest rounded-xl p-6 text-center border border-outline-variant/10">
                    <span class="material-symbols-outlined text-3xl text-primary">payments</span>
                    <p class="text-2xl font-bold text-on-surface mt-2">KES {{ number_format($totalSpent ?? 0, 2) }}</p>
                    <p class="text-sm text-secondary">Total Spent</p>
                </div>
                <div class="bg-surface-container-lowest rounded-xl p-6 text-center border border-outline-variant/10">
                    <span class="material-symbols-outlined text-3xl text-primary">inventory_2</span>
                    <p class="text-2xl font-bold text-on-surface mt-2">{{ $readyForPickup ?? 0 }}</p>
                    <p class="text-sm text-secondary">Ready for Pickup</p>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="w-full py-8 px-6 mt-auto flex flex-col md:flex-row justify-between items-center max-w-7xl mx-auto border-t border-slate-200/15 bg-[#f9f9f9]">
        <div class="mb-4 md:mb-0">
            <span class="font-bold text-slate-400">Focus Kenya © {{ date('Y') }}. Reaching Students, Changing Nations.</span>
        </div>
        <div class="flex gap-8">
            <a class="text-[0.75rem] text-slate-500 font-medium hover:text-[#007cb2] transition-colors" href="#">Privacy Policy</a>
            <a class="text-[0.75rem] text-slate-500 font-medium hover:text-[#007cb2] transition-colors" href="#">Terms of Service</a>
            <a class="text-[0.75rem] text-slate-500 font-medium hover:text-[#007cb2] transition-colors" href="#">Support</a>
        </div>
    </footer>
</body>

</html>