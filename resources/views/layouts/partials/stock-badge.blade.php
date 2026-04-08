@php
$user = Auth::user();
$userType = $user->user_type;
@endphp

<div class="fixed left-0 top-0 h-full w-64 bg-[#0f172a] border-r border-orange-500/20 z-30 overflow-y-auto">
    <div class="flex flex-col h-full">
        <!-- Logo Section -->
        <div class="p-6 border-b border-orange-500/20">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-cross text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-white font-bold text-lg">FOCUS Kenya</h2>
                    <p class="text-xs text-gray-400 capitalize">{{ str_replace('_', ' ', $userType) }}</p>
                </div>
            </div>
        </div>

        <!-- User Info -->
        <div class="p-4 border-b border-orange-500/20">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center">
                    @if($user->profile_picture)
                    <img src="{{ asset($user->profile_picture) }}" class="w-full h-full rounded-full object-cover">
                    @else
                    <i class="fas fa-user text-gray-400 text-lg"></i>
                    @endif
                </div>
                <div>
                    <p class="text-white text-sm font-semibold">{{ $user->first_name }} {{ $user->last_name }}</p>
                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            @switch($userType)
            @case('student')
            <a href="{{ route('student.dashboard') }}" class="nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fas fa-store w-5"></i>
                <span>Products</span>
            </a>
            <a href="{{ route('student.cart') }}" class="nav-item {{ request()->routeIs('student.cart') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart w-5"></i>
                <span>Cart</span>
                <span id="cartBadge" class="ml-auto bg-orange-500 text-white text-xs rounded-full px-2 py-0.5">0</span>
            </a>
            <a href="{{ route('student.orders') }}" class="nav-item {{ request()->routeIs('student.orders*') ? 'active' : '' }}">
                <i class="fas fa-shopping-bag w-5"></i>
                <span>My Orders</span>
            </a>
            <a href="{{ route('student.profile') }}" class="nav-item {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                <i class="fas fa-user w-5"></i>
                <span>Profile</span>
            </a>
            @break

            @case('associate')
            <a href="{{ route('associate.dashboard') }}" class="nav-item {{ request()->routeIs('associate.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('associate.products') }}" class="nav-item {{ request()->routeIs('associate.products') ? 'active' : '' }}">
                <i class="fas fa-store w-5"></i>
                <span>Products</span>
            </a>
            <a href="{{ route('associate.cart') }}" class="nav-item {{ request()->routeIs('associate.cart') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart w-5"></i>
                <span>Cart</span>
            </a>
            <a href="{{ route('associate.orders') }}" class="nav-item {{ request()->routeIs('associate.orders*') ? 'active' : '' }}">
                <i class="fas fa-shopping-bag w-5"></i>
                <span>My Orders</span>
            </a>
            <a href="{{ route('associate.profile') }}" class="nav-item {{ request()->routeIs('associate.profile') ? 'active' : '' }}">
                <i class="fas fa-user w-5"></i>
                <span>Profile</span>
            </a>
            @break

            @case('stem')
            <a href="{{ route('stem.dashboard') }}" class="nav-item {{ request()->routeIs('stem.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-user w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('stem.pending-approvals') }}" class="nav-item">
                <i class="fas fa-clock w-5"></i>
                <span>Pending Approvals</span>
            </a>
            <a href="{{ route('stem.pickup-list') }}" class="nav-item">
                <i class="fas fa-box-open w-5"></i>
                <span>Pickup List</span>
            </a>
            @break

            @case('cmf')
            <a href="{{ route('cmf.dashboard') }}" class="nav-item {{ request()->routeIs('cmf.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-user w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('cmf.pending-approvals') }}" class="nav-item">
                <i class="fas fa-clock w-5"></i>
                <span>Pending Approvals</span>
            </a>
            <a href="{{ route('cmf.pickup-list') }}" class="nav-item">
                <i class="fas fa-box-open w-5"></i>
                <span>Pickup List</span>
            </a>
            @break

            @case('tatua_staff')
            <a href="{{ route('tatua.dashboard') }}" class="nav-item {{ request()->routeIs('tatua.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tshirt w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('tatua.stock') }}" class="nav-item">
                <i class="fas fa-boxes w-5"></i>
                <span>Stock Management</span>
            </a>
            <a href="{{ route('tatua.pickup-requests') }}" class="nav-item">
                <i class="fas fa-truck w-5"></i>
                <span>Pickup Requests</span>
            </a>
            @break

            @case('bookstalls_staff')
            <a href="{{ route('bookstalls.dashboard') }}" class="nav-item {{ request()->routeIs('bookstalls.dashboard') ? 'active' : '' }}">
                <i class="fas fa-book w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('bookstalls.stock') }}" class="nav-item">
                <i class="fas fa-boxes w-5"></i>
                <span>Stock Management</span>
            </a>
            <a href="{{ route('bookstalls.pickup-requests') }}" class="nav-item">
                <i class="fas fa-truck w-5"></i>
                <span>Pickup Requests</span>
            </a>
            @break

            @case('admin')
            @case('super_admin')
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line w-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fas fa-boxes w-5"></i>
                <span>Products</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="nav-item">
                <i class="fas fa-shopping-cart w-5"></i>
                <span>Orders</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-item">
                <i class="fas fa-users w-5"></i>
                <span>Users</span>
            </a>
            @break
            @endswitch
        </nav>

        <!-- Footer / Logout -->
        <div class="p-4 border-t border-orange-500/20">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item w-full text-left text-red-400 hover:bg-red-500/10">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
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

    .nav-item i {
        width: 20px;
        font-size: 1rem;
    }
</style>