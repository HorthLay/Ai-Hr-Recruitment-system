<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Login Successful</title>
    <!-- Auto redirect after 5 seconds -->
    <meta http-equiv="refresh" content="5;url={{ route('dashboard') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: "#006193",
                        "primary-container": "#007bb9",
                    }
                }
            }
        }
    </script>

    <style>
        .checkmark-circle {
            animation: scale-up 0.5s ease-out forwards;
            opacity: 0;
            transform: scale(0.5);
        }
        
        .progress-bar {
            animation: progress 5s linear forwards;
            width: 100%;
            transform-origin: left;
        }

        @keyframes scale-up {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes progress {
            to {
                transform: scaleX(0);
            }
        }
        
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 48;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4 font-sans text-gray-800">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden relative">
        <!-- Progress bar at top -->
        <div class="h-1.5 w-full bg-gray-100 absolute top-0 left-0">
            <div class="h-full bg-green-500 progress-bar"></div>
        </div>

        <div class="p-8 md:p-10 text-center">
            
            <!-- Animated Icon -->
            <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6 checkmark-circle">
                <span class="material-symbols-outlined text-green-500 text-5xl">check_circle</span>
            </div>

            <!-- Greeting -->
            <h1 class="text-3xl font-bold text-gray-900 mb-2 tracking-tight">
                Welcome back, <br>
                <span class="text-primary">{{ auth()->user()->name ?? 'User' }}</span>!
            </h1>
            
            <p class="text-gray-500 text-base mb-8">
                {{ session('success') ?? 'You have successfully logged in.' }}
            </p>

            <!-- Countdown Text -->
            <div class="bg-gray-50 rounded-xl p-4 mb-8 flex items-center justify-center gap-3">
                <span class="material-symbols-outlined text-gray-400 text-xl" style="font-variation-settings: 'FILL' 0">schedule</span>
                <p class="text-sm font-medium text-gray-600">
                    Redirecting to dashboard in <span id="countdown" class="font-bold text-primary">5</span> seconds...
                </p>
            </div>

            <!-- Action -->
            <a href="{{ route('dashboard') }}" class="w-full flex justify-center items-center gap-2 bg-primary hover:bg-primary-container text-white py-3.5 px-4 rounded-xl font-semibold transition-all active:scale-[0.98] shadow-md">
                <span>Go to Dashboard Now</span>
                <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 0">arrow_forward</span>
            </a>
        </div>
    </div>

    <script>
        // Simple countdown logic for the text
        let count = 5;
        const countdownEl = document.getElementById('countdown');
        
        const timer = setInterval(() => {
            count--;
            countdownEl.innerText = count;
            
            if (count <= 0) {
                clearInterval(timer);
            }
        }, 1000);
    </script>
</body>
</html>
