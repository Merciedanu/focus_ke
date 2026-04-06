<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FOCUS Kenya - Equipping the Next Generation Through Faith & Knowledge</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles -->
    <style>
        /* ! tailwindcss v3.4.1 | MIT License | https://tailwindcss.com */
        *,
        ::after,
        ::before {
            box-sizing: border-box;
            border-width: 0;
            border-style: solid;
            border-color: #e5e7eb
        }

        ::after,
        ::before {
            --tw-content: ''
        }

        html {
            line-height: 1.5;
            -webkit-text-size-adjust: 100%;
            -moz-tab-size: 4;
            tab-size: 4;
            font-family: Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji;
            font-feature-settings: normal;
            font-variation-settings: normal;
            -webkit-tap-highlight-color: transparent
        }

        body {
            margin: 0;
            line-height: inherit
        }

        /* Custom Theme Colors */
        :root {
            --primary-dark: #0f172a;
            --primary: #1e3a8a;
            --primary-light: #3b82f6;
            --accent: #f97316;
            --accent-dark: #ea580c;
            --accent-light: #fdba74;
        }

        /* Custom Styles */
        .gradient-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        }

        .hover-scale {
            transition: transform 0.3s ease;
        }

        .hover-scale:hover {
            transform: translateY(-5px);
        }

        .bg-primary-100 {
            background-color: rgba(30, 58, 138, 0.1);
        }

        .bg-accent-500 {
            background-color: #f97316;
        }

        .hover\:bg-accent-600:hover {
            background-color: #ea580c;
        }

        .text-accent-500 {
            color: #f97316;
        }

        .hover\:text-accent-600:hover {
            color: #ea580c;
        }

        .text-primary-600 {
            color: #1e3a8a;
        }

        .hover\:text-primary-600:hover {
            color: #1e3a8a;
        }

        .border-accent-500 {
            border-color: #f97316;
        }

        .ring-accent-500 {
            --tw-ring-color: #f97316;
        }

        .focus-visible\:ring-accent-500:focus-visible {
            --tw-ring-opacity: 1;
            --tw-ring-color: rgb(249 115 22 / var(--tw-ring-opacity));
        }
    </style>

    <style>
        .absolute {
            position: absolute
        }

        .relative {
            position: relative
        }

        .inset-0 {
            inset: 0px
        }

        .top-0 {
            top: 0px
        }

        .top-2 {
            top: 0.5rem
        }

        .left-2 {
            left: 0.5rem
        }

        .mx-auto {
            margin-left: auto;
            margin-right: auto
        }

        .mt-2 {
            margin-top: 0.5rem
        }

        .mt-4 {
            margin-top: 1rem
        }

        .mt-6 {
            margin-top: 1.5rem
        }

        .mt-8 {
            margin-top: 2rem
        }

        .mb-2 {
            margin-bottom: 0.5rem
        }

        .mb-4 {
            margin-bottom: 1rem
        }

        .mb-8 {
            margin-bottom: 2rem
        }

        .mb-12 {
            margin-bottom: 3rem
        }

        .ml-1 {
            margin-left: 0.25rem
        }

        .ml-2 {
            margin-left: 0.5rem
        }

        .mr-2 {
            margin-right: 0.5rem
        }

        .block {
            display: block
        }

        .inline-flex {
            display: inline-flex
        }

        .grid {
            display: grid
        }

        .hidden {
            display: none
        }

        .h-full {
            height: 100%
        }

        .min-h-screen {
            min-height: 100vh
        }

        .w-full {
            width: 100%
        }

        .max-w-7xl {
            max-width: 80rem
        }

        .max-w-md {
            max-width: 28rem
        }

        .max-w-3xl {
            max-width: 48rem
        }

        .flex-1 {
            flex: 1 1 0%
        }

        .transform {
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .grid-cols-1 {
            grid-template-columns: repeat(1, minmax(0, 1fr))
        }

        .flex-col {
            flex-direction: column
        }

        .items-center {
            align-items: center
        }

        .justify-center {
            justify-content: center
        }

        .justify-between {
            justify-content: space-between
        }

        .gap-6 {
            gap: 1.5rem
        }

        .gap-8 {
            gap: 2rem
        }

        .space-x-4> :not([hidden])~ :not([hidden]) {
            --tw-space-x-reverse: 0;
            margin-right: calc(1rem * var(--tw-space-x-reverse));
            margin-left: calc(1rem * calc(1 - var(--tw-space-x-reverse)))
        }

        .overflow-hidden {
            overflow: hidden
        }

        .rounded-full {
            border-radius: 9999px
        }

        .rounded-lg {
            border-radius: 0.5rem
        }

        .rounded-md {
            border-radius: 0.375rem
        }

        .border {
            border-width: 1px
        }

        .border-transparent {
            border-color: transparent
        }

        .border-white {
            --tw-border-opacity: 1;
            border-color: rgb(255 255 255 / var(--tw-border-opacity))
        }

        .bg-accent-500 {
            background-color: #f97316;
        }

        .bg-gray-50 {
            --tw-bg-opacity: 1;
            background-color: rgb(249 250 251 / var(--tw-bg-opacity))
        }

        .bg-gray-200 {
            --tw-bg-opacity: 1;
            background-color: rgb(229 231 235 / var(--tw-bg-opacity))
        }

        .bg-primary-100 {
            background-color: rgba(30, 58, 138, 0.1);
        }

        .bg-primary-600 {
            --tw-bg-opacity: 1;
            background-color: rgb(30 58 138 / var(--tw-bg-opacity))
        }

        .bg-white {
            --tw-bg-opacity: 1;
            background-color: rgb(255 255 255 / var(--tw-bg-opacity))
        }

        .object-cover {
            object-fit: cover
        }

        .p-3 {
            padding: 0.75rem
        }

        .p-4 {
            padding: 1rem
        }

        .p-6 {
            padding: 1.5rem
        }

        .px-4 {
            padding-left: 1rem;
            padding-right: 1rem
        }

        .px-6 {
            padding-left: 1.5rem;
            padding-right: 1.5rem
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem
        }

        .py-3 {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem
        }

        .py-16 {
            padding-top: 4rem;
            padding-bottom: 4rem
        }

        .py-24 {
            padding-top: 6rem;
            padding-bottom: 6rem
        }

        .text-center {
            text-align: center
        }

        .text-2xl {
            font-size: 1.5rem;
            line-height: 2rem
        }

        .text-3xl {
            font-size: 1.875rem;
            line-height: 2.25rem
        }

        .text-4xl {
            font-size: 2.25rem;
            line-height: 2.5rem
        }

        .text-base {
            font-size: 1rem;
            line-height: 1.5rem
        }

        .text-lg {
            font-size: 1.125rem;
            line-height: 1.75rem
        }

        .text-sm {
            font-size: 0.875rem;
            line-height: 1.25rem
        }

        .text-xl {
            font-size: 1.25rem;
            line-height: 1.75rem
        }

        .font-bold {
            font-weight: 700
        }

        .font-extrabold {
            font-weight: 800
        }

        .font-medium {
            font-weight: 500
        }

        .font-semibold {
            font-weight: 600
        }

        .tracking-tight {
            letter-spacing: -0.025em
        }

        .text-accent-500 {
            color: #f97316;
        }

        .text-gray-200 {
            --tw-text-opacity: 1;
            color: rgb(229 231 235 / var(--tw-text-opacity))
        }

        .text-gray-300 {
            --tw-text-opacity: 1;
            color: rgb(209 213 219 / var(--tw-text-opacity))
        }

        .text-gray-600 {
            --tw-text-opacity: 1;
            color: rgb(75 85 99 / var(--tw-text-opacity))
        }

        .text-gray-700 {
            --tw-text-opacity: 1;
            color: rgb(55 65 81 / var(--tw-text-opacity))
        }

        .text-gray-900 {
            --tw-text-opacity: 1;
            color: rgb(17 24 39 / var(--tw-text-opacity))
        }

        .text-primary-600 {
            color: #1e3a8a;
        }

        .text-white {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity))
        }

        .shadow-md {
            --tw-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --tw-shadow-colored: 0 4px 6px -1px var(--tw-shadow-color), 0 2px 4px -2px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .transition {
            transition-property: color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .duration-300 {
            transition-duration: 300ms
        }

        .hover\:scale-110:hover {
            --tw-scale-x: 1.1;
            --tw-scale-y: 1.1;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .hover\:bg-accent-600:hover {
            background-color: #ea580c;
        }

        .hover\:bg-gray-100:hover {
            --tw-bg-opacity: 1;
            background-color: rgb(243 244 246 / var(--tw-bg-opacity))
        }

        .hover\:bg-white:hover {
            --tw-bg-opacity: 1;
            background-color: rgb(255 255 255 / var(--tw-bg-opacity))
        }

        .hover\:text-accent-600:hover {
            color: #ea580c;
        }

        .hover\:text-primary-600:hover {
            color: #1e3a8a;
        }

        .focus\:outline-none:focus {
            outline: 2px solid transparent;
            outline-offset: 2px
        }

        .focus-visible\:ring-1:focus-visible {
            --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
            --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);
            box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)
        }

        .focus-visible\:ring-accent-500:focus-visible {
            --tw-ring-opacity: 1;
            --tw-ring-color: rgb(249 115 22 / var(--tw-ring-opacity))
        }

        @media (min-width: 640px) {
            .sm\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .sm\:px-6 {
                padding-left: 1.5rem;
                padding-right: 1.5rem
            }

            .sm\:text-5xl {
                font-size: 3rem;
                line-height: 1
            }

            .sm\:text-lg {
                font-size: 1.125rem;
                line-height: 1.75rem
            }
        }

        @media (min-width: 768px) {
            .md\:mt-8 {
                margin-top: 2rem
            }

            .md\:grid-cols-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr))
            }

            .md\:text-6xl {
                font-size: 3.75rem;
                line-height: 1
            }

            .md\:text-xl {
                font-size: 1.25rem;
                line-height: 1.75rem
            }

            .md\:text-lg {
                font-size: 1.125rem;
                line-height: 1.75rem
            }
        }

        @media (min-width: 1024px) {
            .lg\:grid-cols-4 {
                grid-template-columns: repeat(4, minmax(0, 1fr))
            }

            .lg\:px-8 {
                padding-left: 2rem;
                padding-right: 2rem
            }
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50">
        <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-[#FF2D20] selection:text-white">
            <div class="relative w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Navigation -->
                <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">
                    <div class="flex lg:justify-center lg:col-start-2">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-cross text-accent-500 text-3xl"></i>
                            <span class="font-bold text-2xl tracking-tight text-white dark:text-white">FOCUS Kenya</span>
                        </div>
                    </div>

                    @if (Route::has('login'))
                    <nav class="-mx-3 flex flex-1 justify-end">
                        @auth
                        <a href="{{ route(auth()->user()->user_type . '.dashboard') }}"
                            class="rounded-md px-3 py-2 text-white ring-1 ring-transparent transition hover:text-white/70 focus:outline-none focus-visible:ring-accent-500 dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                            Dashboard
                        </a>
                        @else
                        <a href="{{ route('login') }}"
                            class="rounded-md px-3 py-2 text-white ring-1 ring-transparent transition hover:text-white/70 focus:outline-none focus-visible:ring-accent-500 dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                            Log in
                        </a>

                        <a href="{{ route('register.student') }}"
                            class="rounded-md px-3 py-2 text-white ring-1 ring-transparent transition hover:text-white/70 focus:outline-none focus-visible:ring-accent-500 dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                            Register
                        </a>
                        @endauth
                    </nav>
                    @endif
                </header>

                <!-- Hero Section -->
                <div class="gradient-bg rounded-2xl overflow-hidden mb-16">
                    <div class="max-w-7xl mx-auto px-4 py-24 sm:px-6 lg:px-8">
                        <div class="text-center">
                            <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl">
                                <span class="block">Equipping the Next Generation</span>
                                <span class="block text-accent-500">Through Faith & Knowledge</span>
                            </h1>
                            <p class="mt-6 max-w-md mx-auto text-base text-gray-200 sm:text-lg md:mt-8 md:text-xl md:max-w-3xl">
                                Discover quality Christian literature and branded merchandise designed to inspire, equip, and empower students and associates across Kenya.
                            </p>
                            <div class="mt-8 flex justify-center space-x-4">
                                <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-accent-500 hover:bg-accent-600 transition md:text-lg">
                                    Shop Now
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                                <a href="{{ route('register.student') }}" class="inline-flex items-center px-6 py-3 border border-white text-base font-medium rounded-md text-white hover:bg-white hover:text-primary-600 transition md:text-lg">
                                    Join as Student
                                    <i class="fas fa-graduation-cap ml-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="py-16">
                    <div class="text-center mb-12">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Why Choose FOCUS Kenya?</h2>
                        <p class="mt-4 text-lg text-gray-600 dark:text-white/70">We're committed to serving the Christian community with excellence</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="text-center p-6 bg-white dark:bg-zinc-900 rounded-lg shadow-md">
                            <div class="inline-flex items-center justify-center p-3 bg-primary-100 dark:bg-primary-900/20 rounded-full mb-4">
                                <i class="fas fa-book-open text-3xl text-primary-600 dark:text-accent-500"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Quality Literature</h3>
                            <p class="text-gray-600 dark:text-white/70">Curated selection of Bibles, devotionals, and Christian books from trusted publishers</p>
                        </div>

                        <div class="text-center p-6 bg-white dark:bg-zinc-900 rounded-lg shadow-md">
                            <div class="inline-flex items-center justify-center p-3 bg-primary-100 dark:bg-primary-900/20 rounded-full mb-4">
                                <i class="fas fa-tshirt text-3xl text-primary-600 dark:text-accent-500"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Branded Merchandise</h3>
                            <p class="text-gray-600 dark:text-white/70">High-quality T-shirts, hoodies, caps, and more with FOCUS branding</p>
                        </div>

                        <div class="text-center p-6 bg-white dark:bg-zinc-900 rounded-lg shadow-md">
                            <div class="inline-flex items-center justify-center p-3 bg-primary-100 dark:bg-primary-900/20 rounded-full mb-4">
                                <i class="fas fa-hand-holding-usd text-3xl text-primary-600 dark:text-accent-500"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Lipa Mdogo Mdogo</h3>
                            <p class="text-gray-600 dark:text-white/70">Students can pay in installments - pay 50% to receive items with STEM/CMF approval</p>
                        </div>
                    </div>
                </div>

                <!-- Featured Products -->
                <div class="py-16">
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Featured Products</h2>
                        <a href="{{ route('products.index') }}" class="text-accent-500 hover:text-accent-600 font-semibold">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($featuredProducts as $product)
                        <div class="group relative bg-white dark:bg-zinc-900 rounded-lg shadow-md overflow-hidden hover-scale transition-all">
                            <div class="aspect-square w-full overflow-hidden bg-gray-200 dark:bg-zinc-800">
                                @if($product->image)
                                <img src="{{ Storage::url($product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-300">
                                @else
                                <div class="h-full w-full flex items-center justify-center">
                                    <i class="fas fa-image text-4xl text-gray-400"></i>
                                </div>
                                @endif
                                <div class="absolute top-2 left-2">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $product->source === 'tatua' ? 'bg-primary-600' : 'bg-accent-500' }} text-white">
                                        {{ $product->source === 'tatua' ? 'TATUA' : 'Bookstalls' }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-1">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                @php
                                $price = $product->getPrice(auth()->check() ? auth()->user()->user_type : 'student');
                                @endphp
                                <p class="text-lg font-bold text-primary-600 dark:text-accent-500">KSh {{ number_format($price, 2) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- TATUA Section -->
                <div class="py-16">
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">TATUA Merchandise</h2>
                            <p class="mt-2 text-gray-600 dark:text-white/70">Premium quality apparel and accessories with FOCUS branding</p>
                        </div>
                        <a href="{{ route('products.index', ['source' => 'tatua']) }}" class="text-accent-500 hover:text-accent-600 font-semibold">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($tatuaProducts as $product)
                        <div class="group relative bg-white dark:bg-zinc-900 rounded-lg shadow-md overflow-hidden hover-scale transition-all">
                            <div class="aspect-square w-full overflow-hidden bg-gray-200 dark:bg-zinc-800">
                                @if($product->image)
                                <img src="{{ Storage::url($product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-300">
                                @else
                                <div class="h-full w-full flex items-center justify-center">
                                    <i class="fas fa-image text-4xl text-gray-400"></i>
                                </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-1">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                @php
                                $price = $product->getPrice(auth()->check() ? auth()->user()->user_type : 'student');
                                @endphp
                                <p class="text-lg font-bold text-primary-600 dark:text-accent-500">KSh {{ number_format($price, 2) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Bookstalls Section -->
                <div class="py-16">
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Bookstalls Collection</h2>
                            <p class="mt-2 text-gray-600 dark:text-white/70">Nourish your faith with our curated selection of Christian literature</p>
                        </div>
                        <a href="{{ route('products.index', ['source' => 'bookstalls']) }}" class="text-accent-500 hover:text-accent-600 font-semibold">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($bookstallsProducts as $product)
                        <div class="group relative bg-white dark:bg-zinc-900 rounded-lg shadow-md overflow-hidden hover-scale transition-all">
                            <div class="aspect-square w-full overflow-hidden bg-gray-200 dark:bg-zinc-800">
                                @if($product->image)
                                <img src="{{ Storage::url($product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="h-full w-full object-cover group-hover:scale-110 transition-transform duration-300">
                                @else
                                <div class="h-full w-full flex items-center justify-center">
                                    <i class="fas fa-image text-4xl text-gray-400"></i>
                                </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-1">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                @php
                                $price = $product->getPrice(auth()->check() ? auth()->user()->user_type : 'student');
                                @endphp
                                <p class="text-lg font-bold text-primary-600 dark:text-accent-500">KSh {{ number_format($price, 2) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="gradient-bg rounded-2xl py-16 mb-16">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <h2 class="text-3xl font-bold text-white mb-4">Ready to Grow Your Faith?</h2>
                        <p class="text-xl text-gray-200 mb-8">Join thousands of students and associates across Kenya</p>
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('register.student') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-primary-600 bg-white hover:bg-gray-100 transition">
                                <i class="fas fa-graduation-cap mr-2"></i> Register as Student
                            </a>
                            <a href="{{ route('register.associate') }}" class="inline-flex items-center px-6 py-3 border border-white text-base font-medium rounded-md text-white hover:bg-white hover:text-primary-600 transition">
                                <i class="fas fa-briefcase mr-2"></i> Join as Associate
                            </a>
                        </div>
                    </div>
                </div>

                <footer class="py-16 text-center text-sm text-black dark:text-white/70">
                    FOCUS Kenya © {{ date('Y') }} - Equipping the Next Generation Through Faith & Knowledge
                </footer>
            </div>
        </div>
    </div>
</body>

</html>