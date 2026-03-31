<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Email - FOCUS Kenya</title>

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

        @keyframes pulseRing {
            0% {
                transform: scale(0.8);
                opacity: 0.5;
            }

            100% {
                transform: scale(1.4);
                opacity: 0;
            }
        }

        .pulse-ring {
            position: relative;
        }

        .pulse-ring::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            background: rgba(249, 115, 22, 0.4);
            border-radius: 50%;
            transform: translate(-50%, -50%) scale(0.8);
            animation: pulseRing 1.5s ease-out infinite;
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

        .success-message {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #4ade80;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            animation: slideUp 0.3s ease-out;
        }

        .warning-message {
            background: rgba(249, 115, 22, 0.1);
            border: 1px solid rgba(249, 115, 22, 0.3);
            color: #f97316;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            animation: slideUp 0.3s ease-out;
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

        .countdown-timer {
            font-family: monospace;
            font-size: 1.5rem;
            font-weight: bold;
            color: #f97316;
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
                <div class="relative w-24 h-24 mx-auto mb-6">
                    <div class="absolute inset-0 pulse-ring"></div>
                    <div class="relative w-24 h-24 bg-orange-500/20 rounded-full flex items-center justify-center animate-bounce">
                        <i class="fas fa-envelope-open-text text-orange-500 text-4xl"></i>
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-white mb-2 stagger-item stagger-1">Verify Your Email</h2>
                <p class="text-gray-400 text-sm stagger-item stagger-2">We've sent a verification link to your email address</p>
            </div>

            @if(session('success'))
            <div class="success-message stagger-item stagger-3">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="warning-message stagger-item stagger-3">
                <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
            </div>
            @endif

            <div class="bg-blue-500/10 border border-blue-500/20 rounded-xl p-4 mb-6 stagger-item stagger-3">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-400 text-sm">Sent to:</span>
                    <span class="text-white font-medium">{{ auth()->user()->email ?? 'your email' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-400 text-sm">Resend available in:</span>
                    <span class="countdown-timer" id="countdown">60</span>
                    <span class="text-gray-400 text-sm">seconds</span>
                </div>
            </div>

            <div class="space-y-3 stagger-item stagger-4">
                <p class="text-gray-400 text-sm text-center mb-4">
                    Please check your inbox and click the verification link to activate your account.
                    <br>If you didn't receive the email, you can request a new one.
                </p>

                <form method="POST" action="{{ route('verification.resend') }}" id="resendForm">
                    @csrf
                    <button type="submit" id="resendButton" class="btn-glow w-full py-3 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold text-lg disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-paper-plane mr-2"></i> Resend Verification Email
                    </button>
                </form>

                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="block w-full text-center py-2.5 rounded-lg border border-gray-600 text-gray-400 hover:border-orange-500 hover:text-orange-500 transition-all duration-300">
                    <i class="fas fa-sign-out-alt mr-2"></i> Back to Login
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>

            <div class="mt-6 text-center stagger-item stagger-5">
                <div class="flex justify-center space-x-2 text-xs text-gray-500">
                    <i class="fas fa-shield-alt"></i>
                    <span>We respect your privacy. Your email is safe with us.</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Countdown timer for resend button
        let timeLeft = 60;
        const countdownElement = document.getElementById('countdown');
        const resendButton = document.getElementById('resendButton');

        function startCountdown() {
            const timer = setInterval(() => {
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    if (resendButton) {
                        resendButton.disabled = false;
                        resendButton.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                    if (countdownElement) {
                        countdownElement.textContent = '0';
                    }
                } else {
                    timeLeft--;
                    if (countdownElement) {
                        countdownElement.textContent = timeLeft;
                    }
                }
            }, 1000);
        }

        // Check if resend button was clicked recently
        const lastResend = localStorage.getItem('lastResend');
        if (lastResend) {
            const elapsed = Math.floor((Date.now() - parseInt(lastResend)) / 1000);
            if (elapsed < 60) {
                timeLeft = 60 - elapsed;
                if (resendButton) {
                    resendButton.disabled = true;
                    resendButton.classList.add('opacity-50', 'cursor-not-allowed');
                }
                startCountdown();
            }
        }

        // Handle resend form submission
        const resendForm = document.getElementById('resendForm');
        if (resendForm) {
            resendForm.addEventListener('submit', function() {
                localStorage.setItem('lastResend', Date.now().toString());
                if (resendButton) {
                    resendButton.disabled = true;
                    resendButton.classList.add('opacity-50', 'cursor-not-allowed');
                }
                timeLeft = 60;
                startCountdown();
            });
        }

        // Floating label fix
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