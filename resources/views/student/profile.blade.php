<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FOCUS Kenya | My Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(249, 115, 22, 0.2);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-2px);
            border-color: rgba(249, 115, 22, 0.5);
        }

        .btn-primary {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.4);
        }

        .gradient-text {
            background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .profile-avatar {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(249, 115, 22, 0.3);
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
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-slate-900/80 backdrop-blur-md border-b border-orange-500/20">
        <div class="max-w-7xl mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center transform rotate-45">
                        <i class="fas fa-cross text-white text-xl transform -rotate-45"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold text-white">FOCUS <span class="text-orange-500">Kenya</span></span>
                        <span class="text-[10px] text-gray-400 block -mt-1">Student Portal</span>
                    </div>
                </div>
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('student.dashboard') }}" class="text-gray-300 hover:text-white transition">Dashboard</a>
                    <a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white transition">Shop</a>
                    <a href="{{ route('student.orders') }}" class="text-gray-300 hover:text-white transition">Orders</a>
                    <a href="{{ route('student.profile') }}" class="text-orange-500 font-semibold">Profile</a>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-gray-300 hover:text-white">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="pt-20 pb-12">
        <div class="max-w-4xl mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">My <span class="gradient-text">Profile</span></h1>
                <p class="text-gray-400">Manage your personal information</p>
            </div>

            <!-- Profile Card -->
            <div class="glass-card rounded-2xl overflow-hidden">
                <!-- Avatar Section -->
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-8 pt-8 pb-16 text-center">
                    <div class="relative inline-block">
                        <div class="profile-avatar w-28 h-28 rounded-full bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center mx-auto shadow-xl border-4 border-white overflow-hidden">
                            @if($user->profile_picture)
                            <img src="{{ Storage::url($user->profile_picture) }}" class="w-full h-full object-cover">
                            @else
                            <span class="text-white text-4xl font-bold">{{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}</span>
                            @endif
                        </div>

                        <form action="{{ route('student.profile.upload-picture') }}" method="POST" enctype="multipart/form-data" class="mt-3">
                            @csrf
                            <label class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-orange-500 text-orange-500 hover:bg-orange-500/10 cursor-pointer text-sm font-semibold transition">
                                <i class="fas fa-camera"></i> Change Photo
                                <input type="file" name="profile_picture" accept="image/*" class="hidden" onchange="this.form.submit()">
                            </label>
                        </form>
                    </div>
                </div>

                <!-- Form -->
                <form action="{{ route('student.profile.update') }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">First Name</label>
                            <input type="text" name="first_name" value="{{ $user->first_name }}" class="w-full px-4 py-3 rounded-xl bg-slate-800/50 border border-gray-700 text-white focus:border-orange-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Last Name</label>
                            <input type="text" name="last_name" value="{{ $user->last_name }}" class="w-full px-4 py-3 rounded-xl bg-slate-800/50 border border-gray-700 text-white focus:border-orange-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Email</label>
                            <input type="email" value="{{ $user->email }}" disabled class="w-full px-4 py-3 rounded-xl bg-slate-800/30 border border-gray-700 text-gray-400">
                        </div>
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Phone Number</label>
                            <input type="tel" name="phone_number" value="{{ $user->phone_number }}" class="w-full px-4 py-3 rounded-xl bg-slate-800/50 border border-gray-700 text-white focus:border-orange-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Registration Number</label>
                            <input type="text" value="{{ $user->registration_number }}" disabled class="w-full px-4 py-3 rounded-xl bg-slate-800/30 border border-gray-700 text-gray-400">
                        </div>
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Campus</label>
                            <input type="text" value="{{ $user->campus ? $user->campus->name : 'Not assigned' }}" disabled class="w-full px-4 py-3 rounded-xl bg-slate-800/30 border border-gray-700 text-gray-400">
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="btn-primary text-white px-8 py-3 rounded-xl font-semibold">
                            <i class="fas fa-save mr-2"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>

            <!-- Stats Cards -->
            <div class="mt-8 grid grid-cols-3 gap-4">
                <div class="glass-card rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-orange-500">{{ $totalOrders ?? 0 }}</p>
                    <p class="text-gray-400 text-sm">Total Orders</p>
                </div>
                <div class="glass-card rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-orange-500">KES {{ number_format($totalSpent ?? 0, 2) }}</p>
                    <p class="text-gray-400 text-sm">Total Spent</p>
                </div>
                <div class="glass-card rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-orange-500">{{ $readyForPickup ?? 0 }}</p>
                    <p class="text-gray-400 text-sm">Ready for Pickup</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        @if(session('success'))
        var toast = document.createElement('div');
        toast.className = 'toast-success';
        toast.innerHTML = '<i class="fas fa-check-circle mr-2"></i> {{ session('
        success ') }}';
        document.body.appendChild(toast);
        setTimeout(function() {
            toast.remove();
        }, 3000);
        @endif
    </script>
</body>

</html>