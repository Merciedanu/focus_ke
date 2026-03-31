<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Student Registration - FOCUS Kenya</title>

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

        .stagger-5 {
            animation-delay: 0.5s;
        }

        .stagger-6 {
            animation-delay: 0.6s;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 1.25rem 1rem 0.5rem 1rem;
            background: rgba(11, 26, 43, 0.8);
            border: 1px solid rgba(75, 85, 99, 0.5);
            border-radius: 0.75rem;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .input-group input:focus,
        .input-group select:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }

        .input-group input.is-invalid,
        .input-group select.is-invalid {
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
        .input-group input:not(:placeholder-shown)~label,
        .input-group select:focus~label,
        .input-group select:not([value=""])~label {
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

        select option {
            background: #0f243d;
            color: white;
            padding: 0.5rem;
        }

        /* Custom scrollbar for select dropdown */
        select {
            cursor: pointer;
        }

        select option:hover {
            background: #f97316;
        }

        /* Password strength indicator */
        .password-strength {
            font-size: 0.7rem;
            margin-top: 0.25rem;
        }

        .strength-weak {
            color: #ef4444;
        }

        .strength-medium {
            color: #fbbf24;
        }

        .strength-strong {
            color: #4ade80;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .flex {
                flex-direction: column;
            }

            .w-3\/5,
            .w-2\/5 {
                width: 100%;
            }

            .p-12 {
                padding: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden py-12">
        <!-- Background Glow Elements -->
        <div class="absolute w-[600px] h-[600px] bg-orange-500 opacity-20 blur-3xl rounded-full top-1/4 left-1/4 glow-pulse"></div>
        <div class="absolute w-[500px] h-[500px] bg-blue-500 opacity-10 blur-3xl rounded-full bottom-1/4 right-1/4 float-animation"></div>

        <!-- Main Card -->
        <div class="relative w-[1000px] bg-[#0f243d]/90 backdrop-blur-xl rounded-2xl shadow-2xl border border-blue-500/20 overflow-hidden slide-up">

            <div class="flex flex-col md:flex-row">
                <!-- LEFT SIDE - FORM -->
                <div class="w-full md:w-3/5 p-8 md:p-12">
                    <div class="mb-6">
                        <h2 class="text-3xl font-bold text-white mb-2 stagger-item stagger-1">Student Registration</h2>
                        <p class="text-gray-400 text-sm stagger-item stagger-2">Create your student account to start shopping</p>
                    </div>

                    <?php if($errors->any()): ?>
                    <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-3 rounded-lg mb-4 stagger-item stagger-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p class="text-sm"><i class="fas fa-exclamation-circle mr-2"></i> <?php echo e($error); ?></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('register.student')); ?>" id="registrationForm">
                        <?php echo csrf_field(); ?>

                        <!-- First Name & Last Name Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="input-group stagger-item stagger-3">
                                <input type="text" name="first_name" id="first_name" placeholder=" " value="<?php echo e(old('first_name')); ?>" required>
                                <label for="first_name">First Name</label>
                                <?php $__errorArgs = ['first_name'];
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

                            <div class="input-group stagger-item stagger-3">
                                <input type="text" name="last_name" id="last_name" placeholder=" " value="<?php echo e(old('last_name')); ?>" required>
                                <label for="last_name">Last Name</label>
                                <?php $__errorArgs = ['last_name'];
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
                        </div>

                        <!-- Email -->
                        <div class="input-group stagger-item stagger-4">
                            <input type="email" name="email" id="email" placeholder=" " value="<?php echo e(old('email')); ?>" required>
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

                        <!-- Phone Number -->
                        <div class="input-group stagger-item stagger-4">
                            <input type="tel" name="phone_number" id="phone_number" placeholder=" " value="<?php echo e(old('phone_number')); ?>" required>
                            <label for="phone_number">Phone Number</label>
                            <?php $__errorArgs = ['phone_number'];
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

                        <!-- Campus Selection - SIMPLIFIED VERSION -->
                        <div class="input-group stagger-item stagger-5">
                            <select name="campus_id" id="campus_id" required>
                                <option value="">Select your campus</option>
                                <?php $__currentLoopData = $campuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($campus->id); ?>" <?php echo e(old('campus_id') == $campus->id ? 'selected' : ''); ?>>
                                    <?php echo e($campus->name); ?> (<?php echo e($campus->region->name); ?>)
                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <label for="campus_id">Select Your Campus</label>
                            <?php $__errorArgs = ['campus_id'];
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

                        <!-- Campus Count Display -->
                        <div class="text-xs text-gray-500 mb-3 text-center stagger-item stagger-5">
                            <i class="fas fa-university mr-1"></i>
                            <?php echo e($campuses->count()); ?> campuses available across Kenya
                        </div>

                        <!-- Password & Confirm Password Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="input-group stagger-item stagger-5">
                                <input type="password" name="password" id="password" placeholder=" " required>
                                <label for="password">Password</label>
                                <div id="password-strength" class="password-strength"></div>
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

                            <div class="input-group stagger-item stagger-5">
                                <input type="password" name="password_confirmation" id="password_confirmation" placeholder=" " required>
                                <label for="password_confirmation">Confirm Password</label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-glow w-full py-3 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold text-lg stagger-item stagger-6">
                            <i class="fas fa-user-plus mr-2"></i> Create Account
                        </button>
                    </form>

                    <!-- Login Link -->
                    <div class="mt-6 text-center stagger-item stagger-6">
                        <p class="text-gray-400 text-sm">Already have an account?
                            <a href="<?php echo e(route('login')); ?>" class="text-orange-500 hover:text-orange-400 transition">Login here</a>
                        </p>
                    </div>
                </div>

                <!-- RIGHT SIDE - INFO PANEL -->
                <div class="w-full md:w-2/5 bg-gradient-to-br from-orange-500 to-orange-700 flex flex-col justify-center items-center text-white p-8 md:p-10 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black/20 animate-pulse"></div>

                    <div class="relative z-10 text-center">
                        <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-6 animate-bounce">
                            <i class="fas fa-graduation-cap text-4xl"></i>
                        </div>

                        <h3 class="text-2xl font-bold mb-3">Student Benefits</h3>

                        <div class="space-y-4 text-left mt-6">
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-percent text-lg mt-1"></i>
                                <div>
                                    <p class="font-semibold">Student Discounts</p>
                                    <p class="text-sm text-white/80">Special prices for students</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-credit-card text-lg mt-1"></i>
                                <div>
                                    <p class="font-semibold">Lipa Mdogo Mdogo</p>
                                    <p class="text-sm text-white/80">Pay in installments, 50% rule</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-truck text-lg mt-1"></i>
                                <div>
                                    <p class="font-semibold">Campus Delivery</p>
                                    <p class="text-sm text-white/80">Free delivery to your campus</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-map-marker-alt text-lg mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo e($campuses->count()); ?>+ Campuses</p>
                                    <p class="text-sm text-white/80">Serving students nationwide</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-church text-lg mt-1"></i>
                                <div>
                                    <p class="font-semibold">Faith Community</p>
                                    <p class="text-sm text-white/80">Connect with Christian unions</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-4 border-t border-white/20">
                            <div class="flex justify-center space-x-1">
                                <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                <div class="w-2 h-2 bg-white/60 rounded-full"></div>
                                <div class="w-2 h-2 bg-white/30 rounded-full"></div>
                            </div>
                            <p class="text-xs text-white/60 mt-3">Join 5,000+ active students</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Floating label fix for inputs with values
        document.querySelectorAll('input, select').forEach(input => {
            if (input.value && input.value !== '') {
                input.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
            }
        });

        // Handle select change to trigger label animation
        const selectElement = document.getElementById('campus_id');
        if (selectElement) {
            selectElement.addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('has-value');
                    // Trigger label animation
                    const label = this.parentElement.querySelector('label');
                    if (label) {
                        label.style.top = '0.5rem';
                        label.style.fontSize = '0.7rem';
                        label.style.color = '#f97316';
                    }
                } else {
                    this.classList.remove('has-value');
                    const label = this.parentElement.querySelector('label');
                    if (label) {
                        label.style.top = '1rem';
                        label.style.fontSize = '0.875rem';
                        label.style.color = '#9ca3af';
                    }
                }
            });

            // Initial check
            if (selectElement.value) {
                selectElement.dispatchEvent(new Event('change'));
            }
        }

        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthDiv = document.getElementById('password-strength');

        if (passwordInput && strengthDiv) {
            passwordInput.addEventListener('input', function() {
                const value = this.value;
                let strength = 0;
                let strengthText = '';
                let strengthClass = '';

                if (value.length > 0) {
                    // Length check
                    if (value.length >= 8) strength++;
                    if (value.length >= 12) strength++;

                    // Contains numbers
                    if (/\d/.test(value)) strength++;

                    // Contains lowercase
                    if (/[a-z]/.test(value)) strength++;

                    // Contains uppercase
                    if (/[A-Z]/.test(value)) strength++;

                    // Contains special characters
                    if (/[^a-zA-Z0-9]/.test(value)) strength++;

                    // Determine strength
                    if (strength <= 2) {
                        strengthText = 'Weak';
                        strengthClass = 'strength-weak';
                    } else if (strength <= 4) {
                        strengthText = 'Medium';
                        strengthClass = 'strength-medium';
                    } else {
                        strengthText = 'Strong';
                        strengthClass = 'strength-strong';
                    }

                    strengthDiv.textContent = 'Password strength: ' + strengthText;
                    strengthDiv.className = 'password-strength ' + strengthClass;
                } else {
                    strengthDiv.textContent = '';
                    strengthDiv.className = 'password-strength';
                }
            });
        }

        // Form validation before submit
        const form = document.getElementById('registrationForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('password_confirmation').value;

                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return false;
                }

                if (password.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters long!');
                    return false;
                }

                const campus = document.getElementById('campus_id').value;
                if (!campus) {
                    e.preventDefault();
                    alert('Please select your campus!');
                    return false;
                }

                return true;
            });
        }
    </script>
</body>

</html><?php /**PATH C:\Users\MERCY\focus_ke\resources\views/auth/register-student.blade.php ENDPATH**/ ?>