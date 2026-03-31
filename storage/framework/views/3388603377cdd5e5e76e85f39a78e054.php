<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login - FOCUS Kenya</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
            background: #0b1a2b;
            overflow-x: hidden;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) translateX(0px);
            }

            50% {
                transform: translateY(-20px) translateX(10px);
            }
        }

        .float-animation {
            animation: float 8s ease-in-out infinite;
        }

        @keyframes glowPulse {

            0%,
            100% {
                opacity: 0.3;
                transform: scale(1);
            }

            50% {
                opacity: 0.6;
                transform: scale(1.05);
            }
        }

        .glow-pulse {
            animation: glowPulse 4s ease-in-out infinite;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-up {
            animation: slideUp 0.6s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .stagger-item {
            animation: fadeIn 0.5s ease-out forwards;
            opacity: 0;
        }

        .stagger-1 {
            animation-delay: 0.1s;
        }

        .stagger-2 {
            animation-delay: 0.2s;
        }

        .stagger-3 {
            animation-delay: 0.3s;
        }

        .stagger-4 {
            animation-delay: 0.4s;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-group input {
            width: 100%;
            padding: 1.25rem 1rem 0.5rem 1rem;
            background: rgba(11, 26, 43, 0.8);
            border: 1px solid rgba(75, 85, 99, 0.5);
            border-radius: 0.75rem;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }

        .input-group input.is-invalid {
            border-color: #ef4444;
        }

        .input-group label {
            position: absolute;
            left: 1rem;
            top: 1rem;
            color: #9ca3af;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .input-group input:focus~label,
        .input-group input:not(:placeholder-shown)~label {
            top: 0.5rem;
            font-size: 0.7rem;
            color: #f97316;
        }

        .btn-glow {
            transition: all 0.3s ease;
        }

        .btn-glow:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(249, 115, 22, 0.6);
        }

        .btn-glow:active {
            transform: scale(0.98);
        }

        .error-message {
            font-size: 0.75rem;
            margin-top: 0.25rem;
            color: #ef4444;
        }

        .success-message {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #4ade80;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            animation: slideUp 0.3s ease-out;
        }

        @media (max-width: 768px) {
            .flex {
                flex-direction: column;
            }

            .w-1\/2 {
                width: 100%;
            }

            .p-12 {
                padding: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <!-- Background Glow Elements -->
        <div class="absolute w-[600px] h-[600px] bg-orange-500 opacity-20 blur-3xl rounded-full top-1/4 left-1/4 glow-pulse"></div>
        <div class="absolute w-[500px] h-[500px] bg-blue-500 opacity-10 blur-3xl rounded-full bottom-1/4 right-1/4 float-animation"></div>

        <!-- Main Card -->
        <div class="relative w-[950px] h-[580px] bg-[#0f243d]/90 backdrop-blur-xl rounded-2xl shadow-2xl border border-blue-500/20 flex overflow-hidden slide-up">

            <!-- LEFT SIDE - FORM -->
            <div class="w-1/2 p-12 flex flex-col justify-center">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-white mb-2 stagger-item stagger-1">Welcome Back</h2>
                    <p class="text-gray-400 text-sm stagger-item stagger-2">Login to continue your journey</p>
                </div>

                <?php if(session('success')): ?>
                <div class="success-message stagger-item stagger-3">
                    <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

                </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-3 rounded-lg mb-4 stagger-item stagger-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p class="text-sm"><i class="fas fa-exclamation-circle mr-2"></i> <?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login')); ?>" class="mt-4">
                    <?php echo csrf_field(); ?>

                    <!-- Email Input -->
                    <div class="input-group stagger-item stagger-3">
                        <input type="email"
                            name="email"
                            id="email"
                            placeholder=" "
                            value="<?php echo e(old('email')); ?>"
                            class="<?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>"
                            required
                            autofocus>
                        <label for="email">Email Address</label>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Password Input -->
                    <div class="input-group stagger-item stagger-4">
                        <input type="password"
                            name="password"
                            id="password"
                            placeholder=" "
                            class="<?php echo e($errors->has('password') ? 'is-invalid' : ''); ?>"
                            required>
                        <label for="password">Password</label>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="error-message"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Remember Me Checkbox - FIXED -->
                    <div class="flex items-center justify-between mb-6 stagger-item stagger-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox"
                                name="remember"
                                id="remember"
                                value="1"
                                class="w-4 h-4 rounded border-gray-600 bg-transparent text-orange-500 focus:ring-orange-500">
                            <span class="ml-2 text-sm text-gray-400">Remember me</span>
                        </label>
                        <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-orange-500 hover:text-orange-400 transition">Forgot Password?</a>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn-glow w-full py-3 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold text-lg stagger-item stagger-4">
                        <i class="fas fa-arrow-right-to-bracket mr-2"></i> Login
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-6 stagger-item stagger-4">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-700"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-[#0f243d] text-gray-500">New here?</span>
                    </div>
                </div>

                <!-- Register Links -->
                <div class="space-y-3 stagger-item stagger-4">
                    <a href="<?php echo e(route('register.student')); ?>" class="block w-full text-center py-2.5 rounded-lg border border-orange-500 text-orange-500 hover:bg-orange-500 hover:text-white transition-all duration-300">
                        <i class="fas fa-graduation-cap mr-2"></i> Register as Student
                    </a>
                    <a href="<?php echo e(route('register.associate')); ?>" class="block w-full text-center py-2.5 rounded-lg border border-gray-600 text-gray-400 hover:border-orange-500 hover:text-orange-500 transition-all duration-300">
                        <i class="fas fa-briefcase mr-2"></i> Register as Associate
                    </a>
                </div>
            </div>

            <!-- RIGHT SIDE - PANEL -->
            <div class="w-1/2 bg-gradient-to-br from-orange-500 to-orange-700 flex flex-col justify-center items-center text-white p-10 relative overflow-hidden">
                <div class="absolute inset-0 bg-black/20 animate-pulse"></div>

                <div class="relative z-10 text-center">
                    <div class="w-24 h-24 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-6 animate-bounce">
                        <i class="fas fa-church text-5xl"></i>
                    </div>

                    <h2 class="text-4xl font-bold mb-4">FOCUS Kenya</h2>

                    <p class="text-white/80 text-sm mb-8 max-w-xs mx-auto">
                        Join thousands of students transforming their campuses through faith and leadership.
                    </p>

                    <div class="space-y-3">
                        <div class="flex items-center justify-center space-x-2 text-sm">
                            <i class="fas fa-check-circle"></i>
                            <span>150+ Campuses</span>
                        </div>
                        <div class="flex items-center justify-center space-x-2 text-sm">
                            <i class="fas fa-check-circle"></i>
                            <span>50+ Products</span>
                        </div>
                        <div class="flex items-center justify-center space-x-2 text-sm">
                            <i class="fas fa-check-circle"></i>
                            <span>5,000+ Students</span>
                        </div>
                    </div>

                    <div class="mt-8">
                        <div class="flex justify-center space-x-1">
                            <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                            <div class="w-2 h-2 bg-white/60 rounded-full"></div>
                            <div class="w-2 h-2 bg-white/30 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Floating label fix for inputs with values
        document.querySelectorAll('input').forEach(input => {
            if (input.value && input.value !== '') {
                input.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
            }
        });
    </script>
</body>

</html><?php /**PATH C:\Users\MERCY\focus_ke\resources\views/auth/login.blade.php ENDPATH**/ ?>