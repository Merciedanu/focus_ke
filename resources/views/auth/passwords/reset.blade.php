<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password - FOCUS Kenya</title>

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
    </style>
</head>

<body>
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <!-- Background Glow Elements -->
        <div class="absolute w-[600px] h-[600px] bg-orange-500 opacity-20 blur-3xl rounded-full top-1/4 left-1/4 glow-pulse"></div>
        <div class="absolute w-[500px] h-[500px] bg-blue-500 opacity-10 blur-3xl rounded-full bottom-1/4 right-1/4 float-animation"></div>

        <!-- Main Card -->
        <div class="relative w-[550px] bg-[#0f243d]/90 backdrop-blur-xl rounded-2xl shadow-2xl border border-blue-500/20 p-12 slide-up">

            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce">
                    <i class="fas fa-lock-open text-orange-500 text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-2 stagger-item stagger-1">Reset Password</h2>
                <p class="text-gray-400 text-sm stagger-item stagger-2">Create a new password for your account</p>
            </div>

            @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-3 rounded-lg mb-4 stagger-item stagger-3">
                @foreach($errors->all() as $error)
                <p class="text-sm"><i class="fas fa-exclamation-circle mr-2"></i> {{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="input-group stagger-item stagger-3">
                    <input type="password" name="password" id="password" placeholder=" " required>
                    <label for="password">New Password</label>
                    @error('password')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group stagger-item stagger-4">
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder=" " required>
                    <label for="password_confirmation">Confirm New Password</label>
                </div>

                <button type="submit" class="btn-glow w-full py-3 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold text-lg stagger-item stagger-4">
                    <i class="fas fa-key mr-2"></i> Reset Password
                </button>
            </form>

            <div class="mt-6 text-center stagger-item stagger-4">
                <p class="text-gray-400 text-sm">Remember your password?
                    <a href="{{ route('login') }}" class="text-orange-500 hover:text-orange-400 transition">Back to Login</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('input').forEach(input => {
            if (input.value) {
                input.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
            }
        });
    </script>
</body>

</html>