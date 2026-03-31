<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password - FOCUS Kenya</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #0b1a2b;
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
            cursor: pointer;
        }

        .btn-glow:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(249, 115, 22, 0.6);
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        .success-message {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #4ade80;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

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
    </style>
</head>

<body>
    <div class="min-h-screen flex items-center justify-center">
        <div class="relative w-[550px] bg-[#0f243d]/90 backdrop-blur-xl rounded-2xl shadow-2xl border border-blue-500/20 p-12">

            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lock-open text-orange-500 text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-2">Reset Password</h2>
                <p class="text-gray-400 text-sm">Enter your new password below</p>
            </div>

            @if(session('success'))
            <div class="success-message">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="error-message">
                @foreach($errors->all() as $error)
                <p class="text-sm"><i class="fas fa-exclamation-circle mr-2"></i> {{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" id="resetForm">
                @csrf
                <input type="hidden" name="token" value="{{ $token ?? '' }}">
                <input type="hidden" name="email" value="{{ $email ?? '' }}">

                <div class="input-group">
                    <input type="password" name="password" id="password" placeholder=" " required>
                    <label for="password">New Password</label>
                    <div id="password-strength" class="password-strength"></div>
                </div>

                <div class="input-group">
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder=" " required>
                    <label for="password_confirmation">Confirm Password</label>
                    <div id="password-match" class="password-strength"></div>
                </div>

                <button type="submit" class="btn-glow w-full py-3 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold text-lg">
                    <i class="fas fa-key mr-2"></i> Reset Password
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-orange-500 hover:text-orange-400 transition">Back to Login</a>
            </div>
        </div>
    </div>

    <script>
        // Floating label fix
        document.querySelectorAll('input').forEach(input => {
            if (input.value) {
                input.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
            }
        });

        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const strengthDiv = document.getElementById('password-strength');
        const matchDiv = document.getElementById('password-match');

        if (passwordInput && strengthDiv) {
            passwordInput.addEventListener('input', function() {
                const value = this.value;
                let strength = 0;
                let strengthText = '';
                let strengthClass = '';

                if (value.length > 0) {
                    if (value.length >= 8) strength++;
                    if (value.length >= 12) strength++;
                    if (/\d/.test(value)) strength++;
                    if (/[a-z]/.test(value)) strength++;
                    if (/[A-Z]/.test(value)) strength++;
                    if (/[^a-zA-Z0-9]/.test(value)) strength++;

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
                }

                if (confirmInput.value) checkMatch();
            });
        }

        function checkMatch() {
            if (confirmInput.value.length > 0) {
                if (passwordInput.value === confirmInput.value) {
                    matchDiv.textContent = '✓ Passwords match';
                    matchDiv.className = 'password-strength strength-strong';
                } else {
                    matchDiv.textContent = '✗ Passwords do not match';
                    matchDiv.className = 'password-strength strength-weak';
                }
            } else {
                matchDiv.textContent = '';
            }
        }

        if (confirmInput && matchDiv) {
            confirmInput.addEventListener('input', checkMatch);
        }

        // Form validation
        const resetForm = document.getElementById('resetForm');
        if (resetForm) {
            resetForm.addEventListener('submit', function(e) {
                const password = passwordInput.value;
                const confirm = confirmInput.value;

                if (password !== confirm) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return false;
                }

                if (password.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters long!');
                    return false;
                }

                return true;
            });
        }
    </script>
</body>

</html>