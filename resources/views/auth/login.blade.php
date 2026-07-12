<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#d0e1fb",
                        "on-secondary": "#ffffff",
                        "secondary-fixed-dim": "#b7c8e1",
                        "tertiary-fixed": "#dbe4ea",
                        "primary": "#006193",
                        "inverse-surface": "#283044",
                        "on-tertiary-fixed": "#141d21",
                        "on-primary-fixed-variant": "#004b73",
                        "on-secondary-container": "#54647a",
                        "inverse-on-surface": "#eef0ff",
                        "on-error-container": "#93000a",
                        "primary-fixed": "#cce5ff",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#6f7881",
                        "on-primary-container": "#fdfcff",
                        "on-secondary-fixed": "#0b1c30",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "surface-container-low": "#f2f3ff",
                        "on-tertiary-fixed-variant": "#3f484d",
                        "primary-container": "#007bb9",
                        "secondary-fixed": "#d3e4fe",
                        "surface-dim": "#d2d9f4",
                        "on-primary": "#ffffff",
                        "surface-container-highest": "#dae2fd",
                        "on-tertiary": "#ffffff",
                        "secondary": "#505f76",
                        "surface-container": "#eaedff",
                        "on-secondary-fixed-variant": "#38485d",
                        "tertiary": "#545d62",
                        "on-background": "#131b2e",
                        "on-surface": "#131b2e",
                        "on-primary-fixed": "#001d31",
                        "background": "#faf8ff",
                        "on-surface-variant": "#3f4850",
                        "surface": "#faf8ff",
                        "on-tertiary-container": "#fbfdff",
                        "tertiary-fixed-dim": "#bfc8ce",
                        "outline-variant": "#bfc7d2",
                        "surface-container-high": "#e2e7ff",
                        "surface-tint": "#006497",
                        "tertiary-container": "#6d767b",
                        "error-container": "#ffdad6",
                        "primary-fixed-dim": "#92ccff",
                        "inverse-primary": "#92ccff",
                        "surface-bright": "#faf8ff",
                        "surface-variant": "#dae2fd"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-page": "32px",
                        "stack-md": "16px",
                        "container-max": "1440px",
                        "gutter": "24px",
                        "stack-sm": "8px",
                        "sidebar-width": "260px",
                        "stack-lg": "24px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-xl": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-md": ["Inter"]
                    },
                    "fontSize": {
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-sm": ["11px", { "lineHeight": "14px", "fontWeight": "500" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "headline-xl": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .gradient-mesh {
            background-color: #faf8ff;
            background-image:
                radial-gradient(at 0% 0%, hsla(202, 100%, 90%, 1) 0, transparent 50%),
                radial-gradient(at 100% 0%, hsla(220, 100%, 95%, 1) 0, transparent 50%);
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md overflow-x-hidden">
    <main class="min-h-screen flex flex-col md:flex-row">
        <!-- Left Side: Branding and Value Prop -->
        <section
            class="relative w-full md:w-1/2 flex flex-col justify-between p-margin-page overflow-hidden bg-primary overflow-hidden">
            <!-- Animated Background Placeholder -->

            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-on-primary-container rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary font-bold">psychology</span>
                    </div>
                    <span class="font-headline-md text-headline-md font-bold text-on-primary-container">RecruitAI</span>
                </div>
            </div>
            <div class="relative z-10 max-w-lg mb-12">
                <h1 class="font-headline-xl text-headline-xl text-on-primary-container leading-tight mb-stack-lg">
                    Accelerate Your Career with AI Precision.
                </h1>
                <p class="font-body-lg text-body-lg text-primary-fixed opacity-90 mb-stack-lg">
                    Join thousands of professionals using RecruitAI to navigate the complex job market with real-time
                    insights and automated matching.
                </p>
                <!-- Bento Style Features -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                    <div class="glass-panel p-stack-md rounded-xl">
                        <span class="material-symbols-outlined text-primary mb-2"
                            style="font-variation-settings: 'FILL' 1;">bolt</span>
                        <h3 class="font-label-md text-label-md text-primary uppercase">Instant Matching</h3>
                        <p class="text-body-md text-on-surface-variant">Matches jobs to your skills in milliseconds.</p>
                    </div>
                    <div class="glass-panel p-stack-md rounded-xl">
                        <span class="material-symbols-outlined text-primary mb-2"
                            style="font-variation-settings: 'FILL' 1;">insights</span>
                        <h3 class="font-label-md text-label-md text-primary uppercase">Market Analytics</h3>
                        <p class="text-body-md text-on-surface-variant">Real-time salary and demand data.</p>
                    </div>
                </div>
            </div>
            <div class="relative z-10">
                <div class="flex -space-x-4">
                    <img class="w-10 h-10 rounded-full border-2 border-primary object-cover"
                        data-alt="Close-up portrait of a diverse professional woman smiling in a bright modern office environment, high-quality corporate photography style, soft natural lighting."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBkJKZpuhEQS95SWWm9xIWqVutEE_Zl240L69LiTqjuXptv-WfOJPuoeEIu1vax24BthDvsbuKatnCOq6h_NGTGmok-PD7zER2TzPvZfLQ58niscL-heLJBQU26LVBJqNXaN82Tf3uqASqqr_g2ElnKC6DPiOGGM5WsaC5XAmRhc4ccrgiTfSuvP4tnMCvIehPwcaUQhVYIXbo-zpMayTF9iYrglY2x4JvYTE3yHNsrSExOEYgpFpOpy8DVW9JNdjL4wI0WQuXVQAo0">
                    <img class="w-10 h-10 rounded-full border-2 border-primary object-cover"
                        data-alt="Close-up portrait of a young male software engineer with glasses in a minimalist tech office, high-quality corporate photography style, cool blue tones."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBpjXz2g_HBXrQFVa3Qc-sZ3OkEu3lMXERWsw4ZQDOYMwb0Hg-dB3CDU_xGP32HyzS5WeWZdQ_9zG8eeGS8m5xhVpHUnSM2xTeGuYk5ZbcVttR1iGwoJumDdgn589zvSqYxSUr6DURo1B7f_N4zraz4y8ru5JQQOFEvpmqQnwB-vCNhbkRcwewjjxe9iNodC8opUk6WjPnyfNEJSuRsqA5XiDK3Os-7SJWoFkizj6Z0JT4kePdXReNyV7187-TBza14j_wAFDPp00D0">
                    <img class="w-10 h-10 rounded-full border-2 border-primary object-cover"
                        data-alt="Portrait of an experienced hiring manager in a professional suit, warm studio lighting, clean minimalist background, high-end commercial aesthetic."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCpidV8lBEngu1ZvcQKE_yvrtDkPlzGxGc048iSzG2Np5L_2qMqQ0U1mXSNhKRbkQHAm9Fw_wRcns3wqZ2LbuchmaI78T_iPmx0yvnLlhw24aVmzhBLRehxJ_hupVauRvKc9E-C636h0sqVthaENHvdUhXvMfW5YL-wJLD-bsVH-c864QExdBUZarCqFnj7UeoMu8FRrXJltqQwLLVGU1sJldtYG1nqgkjp1OAP3_N0bc8caLpzWQgfOWiQgLujvs7Yp6_UyuGZxXXz">
                    <div
                        class="w-10 h-10 rounded-full border-2 border-primary bg-primary-container flex items-center justify-center text-on-primary-container text-xs font-bold">
                        +2k
                    </div>
                </div>
                <p class="text-on-primary-container mt-stack-sm text-label-md">Trusted by top talent globally.</p>
            </div>
        </section>
        <!-- Right Side: Login Form -->
        <section class="w-full md:w-1/2 flex items-center justify-center p-margin-page bg-surface-container-lowest">
            <div class="w-full max-w-md">
                
                @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-3 shadow-sm">
                    <span class="material-symbols-outlined">check_circle</span>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
                @endif
                
                @if($errors->any())
                <div class="mb-6 bg-error/10 border border-error/20 text-error px-4 py-3 rounded-lg flex items-start gap-3 shadow-sm">
                    <span class="material-symbols-outlined mt-0.5">error</span>
                    <ul class="text-sm font-medium list-none space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                <div class="mb-stack-lg text-center md:text-left">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Welcome Back</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Log in to manage your talent pipeline
                        and updates.</p>
                </div>
                <!-- Social Action -->
                <div class="mb-stack-lg space-y-4">
                    <div id="tg-auth-container">
                        <a href="https://t.me/{{ env('TELEGRAM_BOT_USERNAME', '') }}?start=login_{{ $loginSessionId ?? '' }}" target="_blank" onclick="startPolling()"
                            class="w-full h-12 flex items-center justify-center gap-3 bg-[#0088CC] hover:bg-[#007bb9] text-white rounded-lg transition-transform active:scale-95 shadow-sm" style="text-decoration: none;">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 00-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.13-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .38z">
                                </path>
                            </svg>
                            <span class="font-label-md uppercase tracking-wide">Continue with Telegram</span>
                        </a>
                        <p id="polling-status" class="text-secondary text-sm mt-3 text-center hidden font-medium">Waiting for Telegram authentication...</p>
                    </div>

                    <a href="{{ route('auth.google') }}" class="w-full h-12 flex items-center justify-center gap-3 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-transform active:scale-95 shadow-sm" style="text-decoration: none;">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        <span class="font-label-md uppercase tracking-wide">Continue with Google</span>
                    </a>
                    <div
                        class="mt-4 p-3 bg-secondary-container/30 border border-secondary-container rounded-lg flex gap-3">
                        <span class="material-symbols-outlined text-primary shrink-0"
                            style="font-variation-settings: 'FILL' 1;">info</span>
                        <p class="text-xs text-on-secondary-container leading-relaxed">
                            Sync your professional profile and get real-time application updates via Telegram.
                        </p>
                    </div>
                </div>
                <!-- No email login anymore -->
                <!-- Footer Links -->
                <footer class="mt-16 flex flex-wrap justify-center gap-x-6 gap-y-2">
                    <a class="text-label-sm text-outline hover:text-primary transition-colors" href="#">Privacy
                        Policy</a>
                    <a class="text-label-sm text-outline hover:text-primary transition-colors" href="#">Terms of
                        Service</a>
                    <a class="text-label-sm text-outline hover:text-primary transition-colors" href="#">Contact
                        Support</a>
                </footer>
            </div>
        </section>
    </main>
    <script>
        let pollingInterval = null;

        function startPolling() {
            document.getElementById('polling-status').classList.remove('hidden');
            
            if (pollingInterval) clearInterval(pollingInterval);
            
            pollingInterval = setInterval(async () => {
                try {
                    const response = await fetch('/api/telegram/status/{{ $loginSessionId ?? '' }}');
                    const data = await response.json();
                    
                    if (data.status === 'success') {
                        clearInterval(pollingInterval);
                        document.getElementById('polling-status').innerText = 'Login successful! Redirecting...';
                        document.getElementById('polling-status').classList.add('text-green-600');
                        window.location.href = "{{ route('telegram.success') }}";
                    }
                } catch (error) {
                    console.error('Polling error:', error);
                }
            }, 2000);
        }
    </script>
    <script>
        // Simple input focus interaction
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('scale-[1.01]');
            });
            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('scale-[1.01]');
            });
        });

        // Simple button click ripple effect (Visual only)
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('mousedown', function (e) {
                this.style.transform = 'scale(0.98)';
            });
            button.addEventListener('mouseup', function (e) {
                this.style.transform = 'scale(1)';
            });
            button.addEventListener('mouseleave', function (e) {
                this.style.transform = 'scale(1)';
            });
        });
    </script>
</body>

</html>