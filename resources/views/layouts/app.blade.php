<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FOCUS Kenya')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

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
            min-height: 100vh;
        }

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

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: #9ca3af;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 0.875rem;
        }

        .nav-item:hover {
            background: rgba(249, 115, 22, 0.1);
            color: white;
        }

        .nav-item.active {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(251, 146, 60, 0.1));
            color: #f97316;
            border-left: 3px solid #f97316;
        }

        /* Product Image Styles */
        .product-image-container {
            position: relative;
            width: 100%;
            height: 14rem;
            overflow: hidden;
            background-color: rgb(31, 41, 55);
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.5s ease;
        }

        .product-image:hover {
            transform: scale(1.1);
        }

        /* Fallback for no image */
        .no-image {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: #4b5563;
            font-size: 3rem;
        }
    </style>
</head>

<body>
    <div class="flex">
        @auth
        <?php
        $currentUser = auth()->user();
        $currentUserType = $currentUser->user_type;
        $profilePic = $currentUser->profile_picture ?? null;
        $hasPic = $profilePic && file_exists(public_path($profilePic));
        ?>
        <div class="fixed left-0 top-0 h-full w-64 bg-[#0f172a] border-r border-orange-500/20 z-30 overflow-y-auto">
            <div class="flex flex-col h-full">

                <!-- Logo Section -->
                <div class="p-6 border-b border-orange-500/20">
                    <div class="flex items-center space-x-3">
                        <?php if (file_exists(public_path('images/logo.png'))): ?>
                            <img src="<?php echo asset('images/logo.png'); ?>" alt="FOCUS Kenya" class="h-10 w-auto object-contain">
                        <?php elseif (file_exists(public_path('uploads/settings/logo.png'))): ?>
                            <img src="<?php echo asset('uploads/settings/logo.png'); ?>" alt="FOCUS Kenya" class="h-10 w-auto object-contain">
                        <?php else: ?>
                            <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-cross text-white text-xl"></i>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h2 class="text-white font-bold text-lg">FOCUS Kenya</h2>
                            <p class="text-xs text-gray-400 capitalize"><?php echo str_replace('_', ' ', $currentUserType); ?></p>
                        </div>
                    </div>
                </div>

                <!-- User Info -->
                <div class="p-4 border-b border-orange-500/20">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-700 flex items-center justify-center">
                            <?php if ($hasPic): ?>
                                <img src="<?php echo asset($profilePic); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center">
                                    <span class="text-white text-sm font-bold"><?php echo strtoupper(substr($currentUser->first_name, 0, 1)); ?><?php echo strtoupper(substr($currentUser->last_name, 0, 1)); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="text-white text-sm font-semibold"><?php echo $currentUser->first_name; ?> <?php echo $currentUser->last_name; ?></p>
                            <p class="text-xs text-gray-400"><?php echo $currentUser->email; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                    <?php if ($currentUserType == 'student'): ?>
                        <a href="<?php echo route('student.dashboard'); ?>" class="nav-item">📊 Dashboard</a>
                        <a href="<?php echo route('products.index'); ?>" class="nav-item">🛍️ Products</a>
                        <a href="<?php echo route('student.cart'); ?>" class="nav-item">🛒 Cart <span id="cartBadge" class="ml-auto bg-orange-500 text-white text-xs rounded-full px-2 py-0.5">0</span></a>
                        <a href="<?php echo route('student.orders'); ?>" class="nav-item">📦 My Orders</a>
                        <a href="<?php echo route('student.profile'); ?>" class="nav-item">👤 Profile</a>

                    <?php elseif ($currentUserType == 'associate'): ?>
                        <a href="<?php echo route('associate.dashboard'); ?>" class="nav-item">📊 Dashboard</a>
                        <a href="<?php echo route('associate.products'); ?>" class="nav-item">🛍️ Products</a>
                        <a href="<?php echo route('associate.cart'); ?>" class="nav-item">🛒 Cart</a>
                        <a href="<?php echo route('associate.orders'); ?>" class="nav-item">📦 My Orders</a>
                        <a href="<?php echo route('associate.profile'); ?>" class="nav-item">👤 Profile</a>

                    <?php elseif ($currentUserType == 'tatua_staff'): ?>
                        <a href="<?php echo route('tatua.dashboard'); ?>" class="nav-item">📊 Dashboard</a>
                        <a href="<?php echo route('tatua.products.index'); ?>" class="nav-item">👕 Products</a>
                        <a href="<?php echo route('tatua.stock.management'); ?>" class="nav-item">📦 Stock</a>
                        <a href="<?php echo route('tatua.pickups'); ?>" class="nav-item">🚚 Pickups</a>
                        <a href="<?php echo route('tatua.profile'); ?>" class="nav-item">👤 Profile</a>

                    <?php elseif ($currentUserType == 'bookstalls_staff'): ?>
                        <a href="<?php echo route('bookstalls.dashboard'); ?>" class="nav-item">📊 Dashboard</a>
                        <a href="<?php echo route('bookstalls.products.index'); ?>" class="nav-item">📚 Products</a>
                        <a href="<?php echo route('bookstalls.stock.management'); ?>" class="nav-item">📦 Stock</a>
                        <a href="<?php echo route('bookstalls.pickups'); ?>" class="nav-item">🚚 Pickups</a>
                        <a href="<?php echo route('bookstalls.profile'); ?>" class="nav-item">👤 Profile</a>

                    <?php elseif ($currentUserType == 'stem'): ?>
                        <a href="<?php echo route('stem.dashboard'); ?>" class="nav-item">📊 Dashboard</a>
                        <a href="<?php echo route('stem.pending-approvals'); ?>" class="nav-item">⏳ Pending</a>
                        <a href="<?php echo route('stem.pickup-list'); ?>" class="nav-item">📦 Pickups</a>
                        <a href="<?php echo route('stem.profile'); ?>" class="nav-item">👤 Profile</a>

                    <?php elseif ($currentUserType == 'cmf'): ?>
                        <a href="<?php echo route('cmf.dashboard'); ?>" class="nav-item">📊 Dashboard</a>
                        <a href="<?php echo route('cmf.pending-approvals'); ?>" class="nav-item">⏳ Pending</a>
                        <a href="<?php echo route('cmf.pickup-list'); ?>" class="nav-item">📦 Pickups</a>
                        <a href="<?php echo route('cmf.profile'); ?>" class="nav-item">👤 Profile</a>

                    <?php elseif ($currentUserType == 'admin' || $currentUserType == 'super_admin'): ?>
                        <a href="<?php echo route('admin.dashboard'); ?>" class="nav-item">📊 Dashboard</a>
                        <a href="<?php echo route('admin.orders.index'); ?>" class="nav-item">🛒 Orders</a>
                        <a href="<?php echo route('admin.users.index'); ?>" class="nav-item">👥 Users</a>
                        <a href="<?php echo route('admin.logo.index'); ?>" class="nav-item">🖼️ Logo Settings</a>
                        <a href="<?php echo route('admin.profile'); ?>" class="nav-item">👤 Profile</a>
                    <?php endif; ?>
                </nav>

                <!-- Logout -->
                <div class="p-4 border-t border-orange-500/20">
                    <form method="POST" action="<?php echo route('logout'); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="nav-item w-full text-left text-red-400 hover:bg-red-500/10">
                            <i class="fas fa-sign-out-alt w-5"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endauth

        <main class="flex-1 min-h-screen" style="margin-left: <?php echo auth()->check() ? '256px' : '0'; ?>">
            <div class="p-6 md:p-8">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function updateCartCount(count) {
            var badge = document.getElementById('cartBadge');
            if (badge) badge.textContent = count;
        }

        <?php if (auth()->check() && auth()->user()->user_type == 'student'): ?>
            fetch('<?php echo route("student.cart.count"); ?>')
                .then(function(r) {
                    return r.json();
                })
                .then(function(d) {
                    if (d.count) updateCartCount(d.count);
                })
                .catch(function(e) {
                    console.log(e);
                });
        <?php endif; ?>
    </script>

    <!-- Real-time Stock Update Script (moved to bottom for better performance) -->
    <script>
        // Real-time Stock Manager
        (function() {
            let productElements = {};
            let pollingInterval = null;
            let isPolling = false;

            function scanProducts() {
                const elements = document.querySelectorAll('[data-product-id]');
                for (let i = 0; i < elements.length; i++) {
                    const element = elements[i];
                    const id = element.getAttribute('data-product-id');
                    if (!productElements[id]) {
                        productElements[id] = [];
                    }
                    if (productElements[id].indexOf(element) === -1) {
                        productElements[id].push(element);
                    }
                }
            }

            function updateProductDisplay(productId, data) {
                const elements = productElements[productId];
                if (!elements) return;

                for (let i = 0; i < elements.length; i++) {
                    const element = elements[i];

                    // Update stock quantity
                    const qtySpan = element.querySelector('.stock-quantity');
                    if (qtySpan) {
                        qtySpan.textContent = data.available_stock;
                    }

                    // Update stock badge
                    const badge = element.querySelector('.stock-badge');
                    if (badge) {
                        const newClass = data.available_stock <= 0 ? 'bg-red-500' : (data.available_stock <= 5 ? 'bg-yellow-500' : 'bg-green-500');
                        const newIcon = data.available_stock <= 0 ? 'fa-times-circle' : (data.available_stock <= 5 ? 'fa-exclamation-triangle' : 'fa-check-circle');
                        const newText = data.available_stock <= 0 ? 'Out of Stock' : (data.available_stock <= 5 ? 'Low Stock' : 'In Stock');

                        badge.className = `stock-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${newClass} bg-opacity-20`;
                        badge.innerHTML = `<i class="fas ${newIcon} mr-1"></i><span class="stock-text">${newText}</span>`;
                    }

                    // Update add to cart button
                    const addBtn = element.querySelector('.add-to-cart-btn');
                    if (addBtn) {
                        const btnSpan = addBtn.querySelector('.btn-text');
                        if (data.available_stock <= 0) {
                            addBtn.disabled = true;
                            if (btnSpan) btnSpan.textContent = 'Out of Stock';
                        } else if (addBtn.disabled) {
                            addBtn.disabled = false;
                            if (btnSpan) btnSpan.textContent = 'Add to Cart';
                        }
                    }
                }
            }

            function fetchAllStocks() {
                if (isPolling) return;
                isPolling = true;

                const ids = Object.keys(productElements);
                if (ids.length === 0) {
                    isPolling = false;
                    return;
                }

                fetch('/api/stock/batch', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            product_ids: ids
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.stocks) {
                            for (const id in data.stocks) {
                                updateProductDisplay(id, data.stocks[id]);
                            }
                        }
                    })
                    .catch(error => console.error('Stock fetch error:', error))
                    .finally(() => {
                        isPolling = false;
                    });
            }

            function startPolling() {
                if (pollingInterval) clearInterval(pollingInterval);
                pollingInterval = setInterval(fetchAllStocks, 3000);
                fetchAllStocks();
            }

            // Initialize when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    scanProducts();
                    startPolling();

                    const observer = new MutationObserver(function() {
                        setTimeout(scanProducts, 100);
                    });
                    observer.observe(document.body, {
                        childList: true,
                        subtree: true
                    });
                });
            } else {
                scanProducts();
                startPolling();

                const observer = new MutationObserver(function() {
                    setTimeout(scanProducts, 100);
                });
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
            }
        })();
    </script>
</body>

</html>