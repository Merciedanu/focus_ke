<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Focus Kenya | My Orders</title>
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

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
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
                <a class="text-[#00628d] font-semibold relative after:content-[''] after:absolute after:-bottom-1 after:left-1/2 after:-translate-x-1/2 after:w-1 after:h-1 after:bg-[#00628d] after:rounded-full" href="{{ route('student.orders') }}">Orders</a>
                <a class="text-slate-600 hover:text-[#00628d] transition-colors" href="{{ route('student.profile') }}">Profile</a>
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
                <a class="flex items-center gap-3 px-4 py-3 bg-white text-[#00628d] font-bold rounded-lg shadow-sm" href="{{ route('student.orders') }}">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <span class="text-sm">My Orders</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-200/50 hover:translate-x-1 transition-transform duration-200 rounded-lg" href="{{ route('student.profile') }}">
                    <span class="material-symbols-outlined">account_circle</span>
                    <span class="text-sm font-medium">Profile</span>
                </a>
            </nav>
            <div class="mt-auto p-4 bg-primary/5 rounded-xl border border-primary/10">
                <p class="text-[0.7rem] font-bold text-primary uppercase mb-2">Lipa Mdogo Mdogo</p>
                <p class="text-xs text-on-surface-variant leading-relaxed">Pay 50% to receive items. Contact your STEM/CMF representative for approval.</p>
            </div>
        </aside>

        <main class="flex-1 p-6 lg:p-10 max-w-6xl mx-auto">
            <!-- Page Header -->
            <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-extrabold text-on-surface font-headline tracking-tight mb-2">My Orders</h1>
                    <p class="text-secondary max-w-md">Track and manage all your purchases</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('products.index') }}" class="cta-gradient flex items-center gap-2 px-6 py-2.5 rounded-xl text-white text-sm font-semibold shadow-lg shadow-primary/20 scale-95 active:scale-100 transition-transform">
                        <span class="material-symbols-outlined text-lg">shopping_cart_checkout</span>
                        Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Orders List -->
            @if($orders->count() > 0)
            <div class="space-y-6">
                @foreach($orders as $order)
                <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all border border-outline-variant/10">
                    <div class="p-6">
                        <div class="flex flex-wrap justify-between items-start gap-4">
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="font-bold text-lg font-headline">Order #{{ $order->order_number }}</h3>
                                    <span class="inline-block px-2 py-1 text-xs rounded-full
                                        @if($order->order_status == 'delivered') bg-green-100 text-green-800
                                        @elseif($order->order_status == 'cancelled') bg-red-100 text-red-800
                                        @elseif($order->order_status == 'ready_for_pickup') bg-blue-100 text-blue-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                    </span>
                                </div>
                                <p class="text-sm text-secondary">Placed on {{ $order->created_at->format('F d, Y h:i A') }}</p>
                                <p class="text-sm text-secondary mt-1">{{ $order->items->count() }} item(s)</p>
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-bold text-primary">KES {{ number_format($order->total_amount, 2) }}</p>
                                <p class="text-sm text-secondary">Paid: KES {{ number_format($order->paid_amount, 2) }}</p>
                                @if($order->total_amount - $order->paid_amount > 0)
                                <p class="text-xs text-orange-600">Balance: KES {{ number_format($order->total_amount - $order->paid_amount, 2) }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Order Items Preview -->
                        <div class="mt-4 pt-4 border-t border-outline-variant/20">
                            <div class="flex flex-wrap gap-3">
                                @foreach($order->items->take(3) as $item)
                                <div class="flex items-center gap-2 bg-surface-container rounded-lg px-3 py-2">
                                    <span class="material-symbols-outlined text-primary text-sm">check_circle</span>
                                    <span class="text-sm">{{ $item->product->name }}</span>
                                    <span class="text-xs text-secondary">x{{ $item->quantity }}</span>
                                </div>
                                @endforeach
                                @if($order->items->count() > 3)
                                <div class="flex items-center bg-surface-container rounded-lg px-3 py-2">
                                    <span class="text-sm text-secondary">+{{ $order->items->count() - 3 }} more</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Payment Progress Bar (for pending payments) -->
                        @if($order->order_status != 'delivered' && $order->order_status != 'cancelled')
                        @php $percentage = ($order->paid_amount / $order->total_amount) * 100; @endphp
                        <div class="mt-4">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-secondary">Payment Progress</span>
                                <span class="text-primary font-semibold">{{ number_format($percentage, 0) }}% Paid</span>
                            </div>
                            <div class="h-2 w-full bg-primary-fixed rounded-full overflow-hidden">
                                <div class="h-full bg-primary rounded-full" style="width: {{ $percentage }}%;"></div>
                            </div>
                            @if($percentage < 50)
                                <p class="text-xs text-orange-600 mt-1">⚠️ Need 50% payment to receive items</p>
                                @endif
                        </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('student.orders.show', $order->id) }}" class="px-4 py-2 border border-primary/20 rounded-lg text-primary text-sm font-medium hover:bg-primary/5 transition-colors">
                                View Details
                            </a>
                            @if($order->total_amount - $order->paid_amount > 0)
                            <a href="{{ route('student.payments.make', $order->id) }}" class="cta-gradient text-white px-4 py-2 rounded-lg text-sm font-medium">
                                Make Payment
                            </a>
                            @endif
                            @if($order->order_status == 'ready_for_pickup')
                            <button class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium">
                                <span class="material-symbols-outlined text-sm mr-1">inventory_2</span>
                                Ready for Pickup
                            </button>
                            @endif
                        </div>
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
            <div class="bg-surface-container-lowest rounded-3xl p-12 text-center border border-outline-variant/10">
                <span class="material-symbols-outlined text-6xl text-gray-300">receipt_long</span>
                <h3 class="text-xl font-bold text-on-surface mt-4 mb-2">No Orders Yet</h3>
                <p class="text-secondary mb-6">Start shopping to see your orders here</p>
                <a href="{{ route('products.index') }}" class="cta-gradient text-white px-6 py-3 rounded-xl font-semibold inline-flex items-center gap-2">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    Start Shopping
                </a>
            </div>
            @endif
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